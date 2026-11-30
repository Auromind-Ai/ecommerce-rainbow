#!/usr/bin/env python3
"""
Rainbow Statue Gallery - High-Precision Studio Statue Composite Generator
Transforms uploaded 2D photographs into lifelike 3D polyresin miniature statue previews
mounted on a polished dark mahogany display pedestal, preserving 100% facial likeness,
clothing colors, and fine details with zero API credit costs.
"""

import sys
import os
import subprocess
import tempfile
import numpy as np
import cv2
from PIL import Image, ImageDraw, ImageFilter, ImageOps


def remove_background_local(input_path: str, cutout_path: str, vision_bin: str) -> bool:
    """Remove background locally using Apple Vision framework or OpenCV GrabCut fallback."""
    pil_in = ImageOps.exif_transpose(Image.open(input_path)).convert("RGB")
    max_dim = 1440
    if max(pil_in.size) > max_dim:
        pil_in.thumbnail((max_dim, max_dim), Image.Resampling.LANCZOS)

    with tempfile.NamedTemporaryFile(suffix=".png", delete=False) as tmp_in:
        tmp_in_path = tmp_in.name
    pil_in.save(tmp_in_path)

    try:
        if os.path.isfile(vision_bin) and os.access(vision_bin, os.X_OK):
            res = subprocess.run(
                [vision_bin, tmp_in_path, cutout_path],
                capture_output=True,
                text=True,
                timeout=20,
            )
            if res.returncode == 0 and os.path.isfile(cutout_path):
                return True

        # GrabCut fallback
        bgr = cv2.imread(tmp_in_path)
        if bgr is None:
            return False
        h, w = bgr.shape[:2]
        mask = np.zeros((h, w), np.uint8)
        rect = (int(w * 0.05), int(h * 0.03), int(w * 0.90), int(h * 0.95))
        bgd_model = np.zeros((1, 65), np.float64)
        fgd_model = np.zeros((1, 65), np.float64)
        cv2.grabCut(bgr, mask, rect, bgd_model, fgd_model, 5, cv2.GC_INIT_WITH_RECT)
        alpha = np.where((mask == 2) | (mask == 0), 0, 255).astype(np.uint8)
        alpha = cv2.GaussianBlur(alpha, (5, 5), 0)
        rgb = cv2.cvtColor(bgr, cv2.COLOR_BGR2RGB)
        Image.fromarray(np.dstack([rgb, alpha]), "RGBA").save(cutout_path)
        return True
    finally:
        if os.path.exists(tmp_in_path):
            os.remove(tmp_in_path)


def trim_alpha_bbox(sub: Image.Image) -> Image.Image:
    """Crop RGBA image tightly to meaningful visible foreground pixels."""
    arr = np.array(sub)
    alpha = arr[:, :, 3]
    ys, xs = np.where(alpha > 20)
    if len(xs) == 0 or len(ys) == 0:
        return sub
    x0 = max(0, int(xs.min()) - 3)
    y0 = max(0, int(ys.min()) - 3)
    x1 = min(sub.width, int(xs.max()) + 4)
    y1 = min(sub.height, int(ys.max()) + 4)
    return sub.crop((x0, y0, x1, y1))


def composite_on_pedestal(cutout_path: str, backdrop_path: str, out_path: str, style: str = "classic") -> None:
    """Mount extracted portrait/full-body cleanly onto studio pedestal with resin surface prep and black plinth base."""
    W, H = 1024, 1024
    backdrop = Image.open(backdrop_path).convert("RGBA").resize((W, H), Image.Resampling.LANCZOS)
    sub = trim_alpha_bbox(Image.open(cutout_path).convert("RGBA"))

    sw, sh = sub.size
    sub_arr_orig = np.array(sub)
    alpha_orig = sub_arr_orig[:, :, 3]

    # Detect cropped torso/bust portrait vs full standing feet/outfit
    mid_row = alpha_orig[int(sh * 0.55), :] > 128
    bot_row = alpha_orig[int(sh * 0.96), :] > 128
    mid_span = int(np.ptp(np.where(mid_row)[0])) if np.any(mid_row) else sw
    bot_span = int(np.ptp(np.where(bot_row)[0])) if np.any(bot_row) else 0
    is_cropped_bust = (bot_span > mid_span * 0.55) or (sh / max(1, sw) < 1.35)

    max_h = 630 if is_cropped_bust else 720
    max_w = 560 if is_cropped_bust else 500
    scale = min(max_w / max(1, sw), max_h / max(1, sh))
    nw = max(10, int(round(sw * scale)))
    nh = max(10, int(round(sh * scale)))

    sub_resized = sub.resize((nw, nh), Image.Resampling.LANCZOS)
    arr = np.array(sub_resized)
    rgb = arr[:, :, :3]
    alpha = arr[:, :, 3]

    bgr = cv2.cvtColor(rgb, cv2.COLOR_RGB2BGR)

    # Style transformations
    style_lower = style.lower()
    if "bronze" in style_lower:
        # Antique bronze patina finish
        gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY)
        bronze_base = np.zeros_like(bgr)
        bronze_base[:, :, 0] = (gray * 0.35).astype(np.uint8)  # B
        bronze_base[:, :, 1] = (gray * 0.58).astype(np.uint8)  # G
        bronze_base[:, :, 2] = (gray * 0.85).astype(np.uint8)  # R
        bgr = cv2.addWeighted(bronze_base, 0.85, bgr, 0.15, 0)
    elif "marble" in style_lower:
        # Italian white marble finish
        gray = cv2.cvtColor(bgr, cv2.COLOR_BGR2GRAY)
        marble_base = cv2.merge([gray, gray, gray])
        marble_base = np.clip(marble_base.astype(np.float32) * 1.15 + 15, 0, 255).astype(np.uint8)
        bgr = cv2.addWeighted(marble_base, 0.90, bgr, 0.10, 0)
    else:
        # Classic Polyresin: Preserve 100% exact facial likeness, skin tone, hair, eyes, and clothing colors
        smooth_bgr = cv2.edgePreservingFilter(bgr, flags=1, sigma_s=25, sigma_r=0.18)
        bgr = cv2.addWeighted(smooth_bgr, 0.38, bgr, 0.62, 0)

    # Sculptural lighting: soft directional studio rim highlights
    lx = np.linspace(-1.0, 1.0, nw)[None, :]
    ly = np.linspace(-1.0, 1.0, nh)[:, None]
    light_mod = 1.02 - 0.06 * np.clip(lx * 0.5 + ly * 0.3, -1.0, 1.0)
    bgr = np.clip(bgr.astype(np.float32) * light_mod[:, :, None], 0, 255).astype(np.uint8)

    y_grid, x_grid = np.mgrid[:nh, :nw].astype(np.float32)
    dist_x = np.abs(x_grid - nw / 2.0)

    if is_cropped_bust:
        bottom_start = nh * 0.76
        t_bot = np.clip((y_grid - bottom_start) / max(1.0, (nh - bottom_start)), 0.0, 1.0)
        max_base_half_w = min(nw * 0.44, 215.0)
        cur_half_w = (nw * 0.50) * (1.0 - t_bot ** 1.6) + max_base_half_w * (t_bot ** 1.6)
        side_taper = np.clip((cur_half_w - dist_x) / 5.0, 0.0, 1.0)
        norm_x = np.clip(dist_x / (max_base_half_w + 1e-6), 0.0, 1.2)
        bottom_arch = nh - 12.0 * (norm_x ** 2)
        bot_taper = np.clip((bottom_arch - y_grid) / 4.0, 0.0, 1.0)
        final_mask = (alpha.astype(np.float32) * side_taper * bot_taper).astype(np.uint8)
        plinth_w = int(max_base_half_w * 2.15)
    else:
        final_mask = alpha
        plinth_w = int(min(max(bot_span * scale, 170), 440) * 1.15)

    polished_rgba = Image.fromarray(np.dstack([cv2.cvtColor(bgr, cv2.COLOR_BGR2RGB), final_mask]), "RGBA")

    # Turntable surface is around y=860
    plinth_h = 16
    plinth_y = 862 - plinth_h
    pos_x = (W - nw) // 2
    pos_y = plinth_y - nh + 6

    canvas = backdrop.copy()
    cx = W // 2

    # 1. Soft contact shadow under plinth on polished wooden turntable
    shadow = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    sd = ImageDraw.Draw(shadow)
    sd.ellipse(
        [cx - plinth_w // 2 - 15, plinth_y + plinth_h - 6, cx + plinth_w // 2 + 15, plinth_y + plinth_h + 16],
        fill=(15, 8, 4, 180)
    )
    shadow = shadow.filter(ImageFilter.GaussianBlur(8))
    canvas.alpha_composite(shadow)

    # 2. Sleek black mounting plinth (matching official statue reference)
    plinth = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    pd = ImageDraw.Draw(plinth)
    px0 = cx - plinth_w // 2
    px1 = cx + plinth_w // 2
    py0 = plinth_y
    py1 = plinth_y + plinth_h
    # Dark graphite plinth with beveled top highlight
    pd.rounded_rectangle([px0, py0, px1, py1], radius=3, fill=(28, 28, 30, 255))
    pd.line([(px0 + 2, py0), (px1 - 2, py0)], fill=(90, 90, 95, 230), width=1)
    canvas.alpha_composite(plinth)

    # 3. Mount bust on top of plinth
    canvas.alpha_composite(polished_rgba, (pos_x, pos_y))
    canvas.convert("RGB").save(out_path, quality=95)


if __name__ == "__main__":
    if len(sys.argv) < 5:
        print("Usage: prepare_statue_composite.py <input> <backdrop> <vision_bin> <output> [style]", file=sys.stderr)
        sys.exit(1)

    in_img, backdrop_img, vision_exec, out_img = sys.argv[1:5]
    style_arg = sys.argv[5] if len(sys.argv) > 5 else "classic"

    with tempfile.NamedTemporaryFile(suffix=".png", delete=False) as tmp_cut:
        cut_path = tmp_cut.name

    try:
        ok = remove_background_local(in_img, cut_path, vision_exec)
        if not ok:
            sys.exit(2)
        composite_on_pedestal(cut_path, backdrop_img, out_img, style=style_arg)
        print("OK")
    finally:
        if os.path.exists(cut_path):
            os.remove(cut_path)
