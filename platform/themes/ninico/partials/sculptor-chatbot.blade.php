<!-- Rainbow AI Chatbot (Left-Down Corner - Primary Blue Theme) -->
<div id="tse-rainbow-ai-root" class="tse-rainbow-ai-root">
    <!-- Floating Launcher (Bottom-Left Corner) -->
    <div id="tse-rainbow-ai-launcher" class="tse-rainbow-launcher" role="button" aria-label="Open Rainbow AI Chatbot" tabindex="0">
        <!-- Floating Rays Effect -->
        <span class="tse-launcher-rays" aria-hidden="true">
            <span class="tse-ray tse-ray-1"></span>
            <span class="tse-ray tse-ray-2"></span>
            <span class="tse-ray tse-ray-3"></span>
        </span>

        <!-- Circular Robot Avatar with Cyan Neon Glow -->
        <div class="tse-launcher-avatar-box">
            <img src="{{ asset('themes/ninico/img/rainbow-ai-avatar.png') }}?v=1" alt="Rainbow AI" class="tse-launcher-avatar-img">
            <span class="tse-launcher-live-ring" aria-hidden="true"></span>
        </div>

        <!-- Pill Label (Rainbow AI Chatbot) -->
        <div class="tse-launcher-pill-content">
            <span class="tse-launcher-title">Rainbow AI</span>
            <span class="tse-launcher-sub">
                <span>Chatbot</span>
                <i class="fas fa-comment-dots tse-launcher-chat-icon ms-1"></i>
            </span>
        </div>
    </div>

    <!-- Floating Chat Window (Exact Mockup in Brand Blue Theme) -->
    <div id="tse-rainbow-ai-window" class="tse-rainbow-window" style="display: none;" aria-hidden="true">
        <!-- Window Header -->
        <div class="tse-window-header">
            <div class="tse-header-left">
                <div class="tse-header-avatar-wrap">
                    <img src="{{ asset('themes/ninico/img/rainbow-ai-avatar.png') }}?v=1" alt="Rainbow AI" class="tse-header-avatar">
                    <span class="tse-header-status-dot"></span>
                </div>
                <div class="tse-header-meta">
                    <h4 class="tse-header-bot-name">Rainbow AI Chatbot</h4>
                    <span class="tse-header-bot-role">Your Statue Order Assistant</span>
                    <span class="tse-header-online-status">
                        <span class="tse-live-green-dot"></span> Online
                    </span>
                </div>
            </div>
            <div class="tse-header-controls">
                <button type="button" id="tse-rainbow-btn-minimize" class="tse-header-icon-btn" title="Minimize" aria-label="Minimize">
                    <i class="fas fa-minus"></i>
                </button>
                <button type="button" id="tse-rainbow-btn-close" class="tse-header-icon-btn" title="Close" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Window Body (Scrollable Chat Area) -->
        <div class="tse-window-body" id="tse-rainbow-body">
            <!-- Greeting Showcase Row (Waving Robot + Speech Bubble) -->
            <div class="tse-greeting-hero" id="tse-greeting-card">
                <div class="tse-waving-robot-wrap">
                    <span class="tse-waving-sparkles">✨</span>
                    <img src="{{ asset('themes/ninico/img/rainbow-ai-waving.png') }}?v=1" alt="Rainbow AI Waving" class="tse-waving-robot-img">
                </div>
                <div class="tse-greeting-bubble">
                    <h5 class="tse-greeting-title">Hi! 👋 I'm <strong>Rainbow AI</strong></h5>
                    <p class="tse-greeting-text">I can help you with your custom 3D statue order, pricing, design, delivery and more.</p>
                    <span class="tse-greeting-prompt">What would you like to do today?</span>
                </div>
            </div>

            <!-- 2x2 Primary Action Grid (Matches Mockup) -->
            <div class="tse-actions-grid" id="tse-initial-actions">
                <button type="button" class="tse-action-card tse-action-featured" data-query="How do I create a custom 3D statue?">
                    <span class="tse-action-icon"><i class="fas fa-cube"></i></span>
                    <span class="tse-action-label">Create Custom Statue</span>
                </button>
                <button type="button" class="tse-action-card" data-query="What is the pricing for custom 3D statues?">
                    <span class="tse-action-icon"><i class="fas fa-tag"></i></span>
                    <span class="tse-action-label">Get Pricing</span>
                </button>
                <button type="button" class="tse-action-card" data-query="How can I track my order?">
                    <span class="tse-action-icon"><i class="fas fa-truck"></i></span>
                    <span class="tse-action-label">Track My Order</span>
                </button>
                <button type="button" class="tse-action-card" data-query="Frequently asked questions about 3D statues">
                    <span class="tse-action-icon"><i class="fas fa-question-circle"></i></span>
                    <span class="tse-action-label">FAQs</span>
                </button>
            </div>

            <!-- Secondary Quick Question Chips -->
            <div class="tse-chips-row" id="tse-quick-chips">
                <button type="button" class="tse-chip" data-query="What are your photo upload guidelines?">
                    📸 Photo Guidelines
                </button>
                <button type="button" class="tse-chip" data-query="What materials and wooden bases do you use?">
                    🪵 Materials & Wood Plinth
                </button>
                <button type="button" class="tse-chip" data-query="How long is crafting and delivery?">
                    ⏱️ Delivery Time (Pan-India)
                </button>
                <button type="button" class="tse-chip" data-query="Can I connect with human artisan on WhatsApp?">
                    💬 WhatsApp Artisan
                </button>
            </div>

            <!-- Dynamic Messages will append here -->

            <!-- Typing Indicator (Hidden by default) -->
            <div class="tse-msg-item tse-msg-bot tse-typing-item" id="tse-rainbow-typing" style="display: none;">
                <div class="tse-msg-mini-avatar">
                    <img src="{{ asset('themes/ninico/img/rainbow-ai-avatar.png') }}?v=1" alt="Rainbow AI">
                </div>
                <div class="tse-msg-bubble tse-typing-bubble">
                    <span class="tse-dot"></span>
                    <span class="tse-dot"></span>
                    <span class="tse-dot"></span>
                </div>
            </div>
        </div>

        <!-- Window Footer (Input + Attach + Send) -->
        <div class="tse-window-footer">
            <form id="tse-rainbow-form" class="tse-footer-form">
                <button type="button" id="tse-rainbow-btn-attach" class="tse-attach-btn" title="Upload Photo for Free AI Preview" aria-label="Upload Photo">
                    <i class="fas fa-paperclip"></i>
                </button>
                <input type="text" id="tse-rainbow-input" class="tse-footer-input" placeholder="Type your question..." autocomplete="off" maxlength="300">
                <button type="submit" id="tse-rainbow-btn-send" class="tse-send-btn" title="Send" aria-label="Send">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
/* ===================================================
   RAINBOW AI CHATBOT - PRIMARY BLUE THEME
   =================================================== */
.tse-rainbow-ai-root {
    position: fixed;
    bottom: 24px;
    left: 24px;
    z-index: 9998;
    font-family: var(--primary-font, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif);
}

/* ----------------- Launcher Pill ----------------- */
.tse-rainbow-launcher {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #10243C 0%, #175492 45%, #2073BF 100%);
    border: 2px solid rgba(56, 189, 248, 0.6);
    border-radius: 9999px;
    padding: 6px 20px 6px 8px;
    box-shadow: 0 10px 30px rgba(16, 36, 60, 0.3), 0 0 20px rgba(56, 189, 248, 0.35);
    cursor: pointer;
    user-select: none;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.tse-rainbow-launcher:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 14px 38px rgba(32, 115, 191, 0.45), 0 0 26px rgba(56, 189, 248, 0.55);
    border-color: #38BDF8;
}

/* Rays on top left */
.tse-launcher-rays {
    position: absolute;
    top: -12px;
    left: 6px;
    pointer-events: none;
    display: flex;
    gap: 3px;
    transform: rotate(-15deg);
}

.tse-ray {
    display: block;
    width: 3px;
    border-radius: 3px;
    background: #FBBF24;
    animation: tseRayPulse 2s infinite ease-in-out;
}
.tse-ray-1 { height: 7px; animation-delay: 0s; }
.tse-ray-2 { height: 11px; animation-delay: 0.2s; }
.tse-ray-3 { height: 8px; animation-delay: 0.4s; }

@keyframes tseRayPulse {
    0%, 100% { opacity: 0.7; transform: scaleY(1); }
    50% { opacity: 1; transform: scaleY(1.3); }
}

/* Avatar Box */
.tse-launcher-avatar-box {
    position: relative;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    flex-shrink: 0;
}

.tse-launcher-avatar-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #38BDF8;
    background: #0D1D30;
    box-shadow: 0 0 14px rgba(56, 189, 248, 0.7);
    display: block;
}

.tse-launcher-live-ring {
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    border: 1.5px solid rgba(56, 189, 248, 0.5);
    animation: tseRingGlow 2.5s infinite;
}

@keyframes tseRingGlow {
    0%, 100% { transform: scale(1); opacity: 0.6; }
    50% { transform: scale(1.12); opacity: 0.1; }
}

/* Launcher Pill Typography */
.tse-launcher-pill-content {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
    text-align: left;
}

.tse-launcher-title {
    font-size: 16px;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: -0.3px;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
}

.tse-launcher-sub {
    font-size: 13.5px;
    font-weight: 500;
    color: #BAE6FD;
    display: flex;
    align-items: center;
    margin-top: 1px;
}

.tse-launcher-chat-icon {
    font-size: 12px;
    color: #38BDF8;
}

/* ----------------- Floating Window ----------------- */
.tse-rainbow-window {
    position: fixed;
    bottom: 86px;
    left: 24px;
    width: 395px;
    max-width: calc(100vw - 32px);
    height: 550px;
    max-height: calc(100vh - 110px);
    background: linear-gradient(180deg, #F0F6FC 0%, #E8F2FC 60%, #FFFFFF 100%);
    border-radius: 28px;
    box-shadow: 0 20px 50px rgba(16, 36, 60, 0.28), 0 0 20px rgba(56, 189, 248, 0.18);
    border: 1.5px solid rgba(56, 189, 248, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 9999;
    animation: tseWindowPop 0.32s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes tseWindowPop {
    from { opacity: 0; transform: scale(0.92) translateY(18px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

/* Window Header */
.tse-window-header {
    background: linear-gradient(135deg, #0D1D30 0%, #154578 50%, #2073BF 100%);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #FFFFFF;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.18);
    border-bottom: 1px solid rgba(56, 189, 248, 0.25);
}

.tse-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.tse-header-avatar-wrap {
    position: relative;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    flex-shrink: 0;
}

.tse-header-avatar {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #38BDF8;
    background: #0B192C;
    box-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
    display: block;
}

.tse-header-status-dot {
    position: absolute;
    bottom: 0px;
    right: 0px;
    width: 11px;
    height: 11px;
    background: #22C55E;
    border: 2px solid #0D1D30;
    border-radius: 50%;
    box-shadow: 0 0 5px rgba(34, 197, 94, 0.8);
}

.tse-header-meta {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
}

.tse-header-bot-name {
    margin: 0;
    font-size: 15.5px;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: -0.2px;
}

.tse-header-bot-role {
    font-size: 11.5px;
    color: #BAE6FD;
    font-weight: 500;
}

.tse-header-online-status {
    font-size: 11px;
    color: #86EFAC;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 1px;
}

.tse-live-green-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22C55E;
    box-shadow: 0 0 6px #22C55E;
}

/* Header Controls */
.tse-header-controls {
    display: flex;
    align-items: center;
    gap: 8px;
}

.tse-header-icon-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.2s ease;
}

.tse-header-icon-btn:hover {
    background: rgba(255, 255, 255, 0.28);
    transform: scale(1.08);
}

/* ----------------- Window Body ----------------- */
.tse-window-body {
    flex: 1 1 auto;
    padding: 16px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
    scroll-behavior: smooth;
}

/* Greeting Hero Row (Robot + Speech Bubble) */
.tse-greeting-hero {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 2px;
}

.tse-waving-robot-wrap {
    position: relative;
    width: 82px;
    flex-shrink: 0;
    text-align: center;
}

.tse-waving-sparkles {
    position: absolute;
    top: -6px;
    right: 4px;
    font-size: 14px;
    animation: tseSparkleTwinkle 1.8s infinite;
}

@keyframes tseSparkleTwinkle {
    0%, 100% { opacity: 0.5; transform: scale(0.9); }
    50% { opacity: 1; transform: scale(1.2); }
}

.tse-waving-robot-img {
    width: 100%;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 6px 12px rgba(32, 115, 191, 0.2));
}

.tse-greeting-bubble {
    flex: 1 1 auto;
    background: #FFFFFF;
    border-radius: 20px;
    padding: 14px 16px;
    box-shadow: 0 4px 16px rgba(16, 36, 60, 0.08);
    border: 1.5px solid rgba(220, 235, 252, 0.95);
    line-height: 1.45;
}

.tse-greeting-title {
    margin: 0 0 4px;
    font-size: 14px;
    color: #10243C;
    font-weight: 600;
}

.tse-greeting-title strong {
    color: #2073BF;
    font-weight: 800;
}

.tse-greeting-text {
    margin: 0 0 6px;
    font-size: 12.5px;
    color: #475569;
}

.tse-greeting-prompt {
    font-size: 12.5px;
    font-weight: 700;
    color: #10243C;
    display: block;
}

/* 2x2 Action Cards Grid (Exact Mockup Layout) */
.tse-actions-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 2px;
}

.tse-action-card {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    border: 1px solid #DCE6F2;
    border-radius: 14px;
    padding: 10px 12px;
    color: #10243C;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    transition: all 0.22s ease;
    text-align: left;
}

.tse-action-card:hover {
    background: #F0F6FC;
    border-color: #2073BF;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(32, 115, 191, 0.16);
}

.tse-action-featured {
    background: rgba(32, 115, 191, 0.07);
    border: 1.5px solid #2073BF;
    color: #165096;
}

.tse-action-icon {
    font-size: 14px;
    color: #2073BF;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    flex-shrink: 0;
}

.tse-action-label {
    line-height: 1.25;
}

/* Secondary Quick Question Chips */
.tse-chips-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.tse-chip {
    background: #FFFFFF;
    border: 1px solid rgba(32, 115, 191, 0.2);
    border-radius: 9999px;
    padding: 5px 12px;
    font-size: 11.5px;
    font-weight: 600;
    color: #10243C;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
}

.tse-chip:hover {
    background: #2073BF;
    color: #FFFFFF;
    border-color: #2073BF;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(32, 115, 191, 0.2);
}

/* Chat Message Items */
.tse-msg-item {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    max-width: 90%;
    animation: tseMsgFade 0.22s ease forwards;
}

@keyframes tseMsgFade {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}

.tse-msg-bot {
    align-self: flex-start;
}

.tse-msg-user {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.tse-msg-mini-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    flex-shrink: 0;
}

.tse-msg-mini-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 1.5px solid #38BDF8;
}

.tse-msg-bubble {
    background: #FFFFFF;
    color: #1E293B;
    font-size: 13.5px;
    line-height: 1.55;
    padding: 12px 15px;
    border-radius: 18px 18px 18px 4px;
    box-shadow: 0 2px 10px rgba(16, 36, 60, 0.06);
    border: 1px solid rgba(220, 235, 252, 0.95);
}

.tse-msg-user .tse-msg-bubble {
    background: linear-gradient(135deg, #175492 0%, #2073BF 100%);
    color: #FFFFFF;
    border-radius: 18px 18px 4px 18px;
    border: none;
    box-shadow: 0 4px 14px rgba(32, 115, 191, 0.28);
}

.tse-msg-bubble p {
    font-size: 13px !important;
    line-height: 1.5 !important;
    color: inherit !important;
    margin: 0 !important;
}

.tse-msg-user .tse-msg-bubble p {
    color: #FFFFFF !important;
}

.tse-msg-timestamp {
    display: block;
    font-size: 10px;
    color: #94A3B8;
    margin-top: 5px;
    text-align: right;
}

.tse-msg-user .tse-msg-timestamp {
    color: rgba(255, 255, 255, 0.7);
}

/* Bot Embedded Action Buttons */
.tse-bubble-ctas {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 10px;
}

.tse-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.2s ease;
}

.tse-cta-primary {
    background: #2073BF;
    color: #FFFFFF !important;
}
.tse-cta-primary:hover {
    background: #165096;
    color: #FFFFFF !important;
    transform: translateY(-1px);
}

.tse-cta-gold {
    background: linear-gradient(135deg, #FFB800 0%, #EE8D1A 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(238, 141, 26, 0.3);
}
.tse-cta-gold:hover {
    filter: brightness(1.06);
    color: #FFFFFF !important;
    transform: translateY(-1px);
}

.tse-cta-whatsapp {
    background: #25D366;
    color: #FFFFFF !important;
}
.tse-cta-whatsapp:hover {
    background: #1EBE5D;
    color: #FFFFFF !important;
    transform: translateY(-1px);
}

/* Typing Indicator Animation */
.tse-typing-bubble {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 10px 16px;
}

.tse-dot {
    width: 7px;
    height: 7px;
    background: #38BDF8;
    border-radius: 50%;
    animation: tseDotJump 1.2s infinite ease-in-out;
}

.tse-dot:nth-child(2) { animation-delay: 0.2s; }
.tse-dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes tseDotJump {
    0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
    30% { transform: translateY(-5px); opacity: 1; }
}

/* ----------------- Window Footer ----------------- */
.tse-window-footer {
    padding: 12px 16px 14px;
    background: #FFFFFF;
    border-top: 1px solid rgba(220, 235, 252, 0.9);
}

.tse-footer-form {
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
}

.tse-attach-btn {
    background: transparent;
    border: none;
    color: #64748B;
    font-size: 18px;
    cursor: pointer;
    padding: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s ease, transform 0.2s ease;
    flex-shrink: 0;
}

.tse-attach-btn:hover {
    color: #2073BF;
    transform: scale(1.1);
}

.tse-footer-input {
    flex: 1 1 auto;
    height: 44px;
    background: #F0F6FC;
    border: 1.5px solid #DCE6F2;
    border-radius: 9999px;
    padding: 0 16px;
    font-size: 13.5px;
    color: #10243C;
    outline: none;
    transition: all 0.2s ease;
}

.tse-footer-input:focus {
    background: #FFFFFF;
    border-color: #2073BF;
    box-shadow: 0 0 0 3px rgba(32, 115, 191, 0.15);
}

.tse-send-btn {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2073BF 0%, #165096 100%);
    color: #FFFFFF;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 15px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(32, 115, 191, 0.35);
    transition: all 0.2s ease;
}

.tse-send-btn:hover {
    background: linear-gradient(135deg, #165096 0%, #0F3868 100%);
    transform: scale(1.06);
}

/* ----------------- Mobile Adjustments ----------------- */
@media (max-width: 767px) {
    .tse-rainbow-ai-root {
        bottom: 80px !important;
        left: 14px !important;
        z-index: 998 !important;
    }

    .tse-rainbow-window {
        position: fixed !important;
        top: var(--tse-mob-header-top, 62px) !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        max-height: none !important;
        border-radius: 0 !important;
        border: none !important;
        z-index: 998 !important;
        padding-bottom: calc(76px + env(safe-area-inset-bottom, 0px)) !important;
        background: #F4F8FC !important;
        box-shadow: none !important;
    }

    body.tse-rainbow-open #scrollUp,
    body.tse-rainbow-open .scroll-top {
        opacity: 0 !important;
        pointer-events: none !important;
    }

    .tse-msg-bubble {
        font-size: 12.5px;
        padding: 10px 13px;
    }

    .tse-msg-bubble p {
        font-size: 12.5px !important;
        line-height: 1.45 !important;
    }

    .tse-rainbow-launcher {
        padding: 4px 11px 4px 5px;
        gap: 7px;
    }

    .tse-launcher-avatar-box {
        width: 34px;
        height: 34px;
    }

    .tse-launcher-title {
        font-size: 12.5px;
    }

    .tse-launcher-sub {
        font-size: 10.5px;
    }

    .tse-launcher-sub svg {
        width: 12px;
        height: 12px;
    }

    .tse-waving-robot-wrap {
        width: 65px;
    }
}
</style>

<script>
(function() {
    'use strict';

    // Knowledge Base Engine in Brand Blue Theme
    const knowledgeBase = [
        {
            keywords: ['custom', 'create', 'statue', 'make', 'order', 'process', 'how to', 'steps', 'design'],
            answer: `<strong>📦 How to Order Your Custom 3D Statue:</strong><br><br>
1. <strong>Upload Photo:</strong> Pick a clear portrait, couple, or family picture.<br>
2. <strong>AI 3D First Look:</strong> Preview your statue mounted on a pedestal completely free.<br>
3. <strong>Master Sculpting:</strong> Our artisans hand-sculpt your figurine from high-density polyresin with custom base engraving.<br>
4. <strong>Safe Delivery:</strong> Delivered in a break-free padded box right to your doorstep across India!`,
            actions: [
                { text: '✨ Try Free AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' },
                { text: '🛍️ Browse Statues Catalog', url: '{{ route("public.products", [], false) }}', cls: 'tse-cta-primary' }
            ]
        },
        {
            keywords: ['price', 'pricing', 'cost', 'rate', 'how much', 'amount', 'charge', 'rs', 'inr', 'rupee', 'quote', 'cheap', 'expensive'],
            answer: `<strong>💰 Custom 3D Statue Pricing & Sizes:</strong><br><br>
• <strong>4-Inch Miniature:</strong> From ₹999<br>
• <strong>6-Inch Classic Plinth:</strong> ₹1,999 – ₹2,499 <em>(Best Seller)</em><br>
• <strong>8-Inch Premium Figurine:</strong> ₹3,499 – ₹3,999<br>
• <strong>10–12 Inch Grand Sculptures:</strong> ₹4,999 – ₹6,499<br><br>
<em>Includes solid hand-turned mahogany wooden pedestal & free custom brass plinth engraving!</em>`,
            actions: [
                { text: '✨ Launch Free AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' },
                { text: '🛍️ View Collection', url: '{{ route("public.products", [], false) }}', cls: 'tse-cta-primary' }
            ]
        },
        {
            keywords: ['track', 'order', 'status', 'where is', 'dispatch', 'courier', 'tracking'],
            answer: `<strong>🚚 Live Order Tracking:</strong><br><br>
You can track your statue's production and shipping progress anytime using your Order ID or registered phone number.<br><br>
Our team also sends live photo previews for your approval before shipping!`,
            actions: [
                { text: '📦 Track Your Order', url: '{{ route("public.orders.tracking", [], false) }}', cls: 'tse-cta-primary' },
                { text: '💬 Inquire on WhatsApp', url: 'https://wa.me/919047772299?text=' + encodeURIComponent('Hi Rainbow AI! I want to check my order status.'), cls: 'tse-cta-whatsapp' }
            ]
        },
        {
            keywords: ['faq', 'faqs', 'question', 'help', 'details', 'queries'],
            answer: `<strong>❓ Frequently Asked Questions:</strong><br><br>
• <strong>Material:</strong> Architectural polyresin & solid mahogany wooden display pedestals.<br>
• <strong>Delivery:</strong> 7 to 10 days doorstep turnaround pan-India.<br>
• <strong>Break-Free Guarantee:</strong> 100% free replacement if damaged in transit.<br>
• <strong>Preview:</strong> 100% Free AI preview before ordering!`,
            actions: [
                { text: '📖 View Full FAQ Page', url: '{{ route("public.faq", [], false) }}', cls: 'tse-cta-primary' },
                { text: '✨ Free AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' }
            ]
        },
        {
            keywords: ['photo', 'picture', 'image', 'upload', 'selfie', 'quality', 'clarity', 'angle', 'format'],
            answer: `<strong>📸 Photo Guidelines for 3D Sculpting:</strong><br><br>
1. <strong>Front Lighting:</strong> Natural lighting showing facial features clearly.<br>
2. <strong>Angle:</strong> Eye-level straight or gentle 3/4 turn angle.<br>
3. <strong>Subjects:</strong> Single, couple, or family photos all work beautifully.<br>
4. <strong>Vintage/Old Photos:</strong> Our master artisans can reconstruct and sculpt even from older memories!`,
            actions: [
                { text: '✨ Test Photo on AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' },
                { text: '📖 Custom Guidelines', url: '{{ route("public.custom-order-guidelines", [], false) }}', cls: 'tse-cta-primary' }
            ]
        },
        {
            keywords: ['delivery', 'deliver', 'shipping', 'ship', 'time', 'how long', 'days', 'speed', 'express'],
            answer: `<strong>⏱️ Crafting & Shipping Timeline:</strong><br><br>
• <strong>Artisanal Sculpting & Hand-Painting:</strong> 3 to 5 business days.<br>
• <strong>Express Courier Dispatch:</strong> 3 to 5 business days across India.<br>
• <strong>Total Turnaround:</strong> 7 to 10 working days.<br><br>
<em>Need it for an upcoming birthday or wedding? Message us on WhatsApp for priority express dispatch!</em>`,
            actions: [
                { text: '💬 Request Urgent Dispatch', url: 'https://wa.me/919047772299?text=' + encodeURIComponent('Hi Rainbow AI! I need urgent delivery for a custom 3D statue.'), cls: 'tse-cta-whatsapp' }
            ]
        },
        {
            keywords: ['material', 'polyresin', 'wood', 'pedestal', 'base', 'plinth', 'plastic', 'resin', 'durable', 'fragile'],
            answer: `<strong>🪵 Premium Materials & Display Bases:</strong><br><br>
• <strong>Statue Figurine:</strong> High-density, shatter-resistant architectural polyresin.<br>
• <strong>Base Mount:</strong> Real hand-turned dark mahogany wooden pedestal plinth.<br>
• <strong>Personalization:</strong> Free custom golden engraved name/quote on the wooden base.<br>
• <strong>Finish:</strong> UV-protective sealant preventing color fading for life.`,
            actions: [
                { text: '🛍️ Explore 3D Statues', url: '{{ route("public.products", [], false) }}', cls: 'tse-cta-primary' }
            ]
        },
        {
            keywords: ['whatsapp', 'phone', 'contact', 'call', 'number', 'mobile', 'human', 'support', 'talk'],
            answer: `<strong>📱 Direct Artisan WhatsApp & Call:</strong><br><br>
• <strong>WhatsApp:</strong> <a href="https://wa.me/919047772299" target="_blank" style="color: #2073BF; font-weight: 700;">+91 9047772299</a><br>
• <strong>Email:</strong> <a href="mailto:info@rainbowstatuegallery.com" style="color: #2073BF;">info@rainbowstatuegallery.com</a><br>
• <strong>Workshop Hours:</strong> 8:00 AM – 10:00 PM (Monday to Sunday)`,
            actions: [
                { text: '💬 Open WhatsApp Chat (+91 9047772299)', url: 'https://wa.me/919047772299?text=' + encodeURIComponent('Hi Rainbow Statue Gallery! I would like to order a custom 3D statue.'), cls: 'tse-cta-whatsapp' }
            ]
        },
        {
            keywords: ['hi', 'hello', 'hey', 'namaste', 'morning', 'evening', 'rainbow', 'yo', 'sup'],
            answer: `<strong>Hi there! 👋 Welcome to Rainbow Statue Gallery!</strong><br><br>
I'm Rainbow AI, your statue assistant. You can ask me anything about turning your photos into 3D statues, prices, wooden plinths, or pan-India delivery!`,
            actions: [
                { text: '💰 Get Pricing', query: 'What is the pricing for custom 3D statues?' },
                { text: '✨ Free AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' }
            ]
        },
        {
            keywords: ['thank', 'thanks', 'awesome', 'great', 'super', 'nice', 'good', 'bye', 'ok'],
            answer: `<strong>You are always welcome! 😊</strong><br><br>
Whenever you're ready to create your timeless 3D memory, our team is excited to craft it for you!`,
            actions: [
                { text: '✨ Try AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' },
                { text: '💬 WhatsApp Chat', url: 'https://wa.me/919047772299', cls: 'tse-cta-whatsapp' }
            ]
        }
    ];

    const fallbackResponse = {
        answer: `<strong>Thank you for your question! 💡</strong><br><br>
Every custom statue is handcrafted with individualized care. For unique custom designs, bulk orders, or specific requests, our master artisan is available live right now on WhatsApp!`,
        actions: [
            { text: '💬 Ask Artisan on WhatsApp', url: 'https://wa.me/919047772299?text=', cls: 'tse-cta-whatsapp' },
            { text: '💰 View Pricing', query: 'What is the pricing for custom 3D statues?' },
            { text: '✨ Try Free AI Preview', url: '{{ route("public.ai-preview", [], false) }}', cls: 'tse-cta-gold' }
        ]
    };

    function initRainbowChatbot() {
        const launcher = document.getElementById('tse-rainbow-ai-launcher');
        const windowEl = document.getElementById('tse-rainbow-ai-window');
        const btnClose = document.getElementById('tse-rainbow-btn-close');
        const btnMinimize = document.getElementById('tse-rainbow-btn-minimize');
        const btnAttach = document.getElementById('tse-rainbow-btn-attach');
        const form = document.getElementById('tse-rainbow-form');
        const input = document.getElementById('tse-rainbow-input');
        const bodyEl = document.getElementById('tse-rainbow-body');
        const typingEl = document.getElementById('tse-rainbow-typing');
        const actionGrid = document.getElementById('tse-initial-actions');
        const chipsRow = document.getElementById('tse-quick-chips');

        if (!launcher || !windowEl) return;

        function syncMobileLayout(isOpen) {
            document.body.classList.toggle('tse-rainbow-open', isOpen);
            const navLi = document.querySelector('.tse-nav-chatbot-item')?.closest('li');
            if (navLi) {
                navLi.classList.toggle('is-active', isOpen);
            }
            if (isOpen && window.innerWidth <= 767) {
                const mobHeader = document.querySelector('#header-mob-sticky, .tp-md-lg-header');
                const topOffset = mobHeader ? Math.max(0, Math.round(mobHeader.getBoundingClientRect().bottom)) : 62;
                windowEl.style.setProperty('--tse-mob-header-top', topOffset + 'px');
            }
        }

        window.addEventListener('scroll', function() {
            if (windowEl.style.display !== 'none' && window.innerWidth <= 767) {
                syncMobileLayout(true);
            }
        }, { passive: true });

        // Toggle Launcher
        launcher.addEventListener('click', function(e) {
            e.preventDefault();
            if (windowEl.style.display === 'none') {
                windowEl.style.display = 'flex';
                windowEl.setAttribute('aria-hidden', 'false');
                syncMobileLayout(true);
                input.focus();
                scrollToBottom();
            } else {
                windowEl.style.display = 'none';
                windowEl.setAttribute('aria-hidden', 'true');
                syncMobileLayout(false);
            }
        });

        // Close & Minimize
        [btnClose, btnMinimize].forEach(btn => {
            if (btn) {
                btn.addEventListener('click', function() {
                    windowEl.style.display = 'none';
                    windowEl.setAttribute('aria-hidden', 'true');
                    syncMobileLayout(false);
                });
            }
        });

        // Paperclip attachment button -> opens AI Preview
        if (btnAttach) {
            btnAttach.addEventListener('click', function() {
                if (typeof window.tseOpenAiBot === 'function') {
                    window.tseOpenAiBot();
                } else {
                    window.location.href = '{{ route("public.ai-preview", [], false) }}';
                }
            });
        }

        // Form submit
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const q = input.value.trim();
                if (!q) return;
                handleUserQuery(q);
                input.value = '';
            });
        }

        // 2x2 Action cards click
        if (actionGrid) {
            actionGrid.addEventListener('click', function(e) {
                const card = e.target.closest('.tse-action-card');
                if (!card) return;
                const query = card.getAttribute('data-query');
                if (query) handleUserQuery(query);
            });
        }

        // Chips click
        if (chipsRow) {
            chipsRow.addEventListener('click', function(e) {
                const chip = e.target.closest('.tse-chip');
                if (!chip) return;
                const query = chip.getAttribute('data-query');
                if (query) handleUserQuery(query);
            });
        }

        function handleUserQuery(queryText) {
            appendUserMessage(queryText);
            showTyping();

            const matched = findAnswer(queryText);
            const delay = Math.min(850, Math.max(450, queryText.length * 18));

            setTimeout(function() {
                hideTyping();
                appendBotMessage(matched.answer, matched.actions, queryText);
            }, delay);
        }

        function findAnswer(query) {
            const clean = query.toLowerCase().replace(/[^\w\s₹]/gi, '');
            const tokens = clean.split(/\s+/).filter(Boolean);

            let bestMatch = null;
            let highestScore = 0;

            for (const item of knowledgeBase) {
                let score = 0;
                for (const kw of item.keywords) {
                    if (clean.includes(kw)) score += 3;
                    for (const tok of tokens) {
                        if (tok === kw) score += 2;
                        else if (kw.includes(tok) && tok.length > 3) score += 1;
                    }
                }
                if (score > highestScore) {
                    highestScore = score;
                    bestMatch = item;
                }
            }

            if (highestScore > 0 && bestMatch) {
                return bestMatch;
            }

            return {
                answer: fallbackResponse.answer,
                actions: fallbackResponse.actions.map(a => {
                    if (a.url && a.url.includes('wa.me')) {
                        return { ...a, url: a.url + encodeURIComponent('Hi Rainbow AI! I have a question: ' + query) };
                    }
                    return a;
                })
            };
        }

        function appendUserMessage(text) {
            const item = document.createElement('div');
            item.className = 'tse-msg-item tse-msg-user';
            item.innerHTML = `
                <div class="tse-msg-bubble">
                    <p class="mb-0">${escapeHtml(text)}</p>
                    <span class="tse-msg-timestamp">${getCurrentTime()}</span>
                </div>
            `;
            bodyEl.insertBefore(item, typingEl);
            scrollToBottom();
        }

        function appendBotMessage(htmlAnswer, actions, userQuery) {
            const item = document.createElement('div');
            item.className = 'tse-msg-item tse-msg-bot';

            let actionsHtml = '';
            if (actions && actions.length > 0) {
                actionsHtml += '<div class="tse-bubble-ctas">';
                actions.forEach(act => {
                    if (act.url) {
                        actionsHtml += `<a href="${act.url}" ${act.url.startsWith('http') ? 'target="_blank" rel="noopener noreferrer"' : ''} class="tse-cta-btn ${act.cls || 'tse-cta-primary'}">${act.text}</a>`;
                    } else if (act.query) {
                        actionsHtml += `<button type="button" class="tse-chip" data-query="${escapeHtml(act.query)}">${act.text}</button>`;
                    }
                });
                actionsHtml += '</div>';
            }

            item.innerHTML = `
                <div class="tse-msg-mini-avatar">
                    <img src="{{ asset('themes/ninico/img/rainbow-ai-avatar.png') }}?v=1" alt="Rainbow AI">
                </div>
                <div class="tse-msg-bubble">
                    <div>${htmlAnswer}</div>
                    ${actionsHtml}
                    <span class="tse-msg-timestamp">${getCurrentTime()}</span>
                </div>
            `;

            item.querySelectorAll('.tse-chip').forEach(b => {
                b.addEventListener('click', function() {
                    const q = this.getAttribute('data-query');
                    if (q) handleUserQuery(q);
                });
            });

            bodyEl.insertBefore(item, typingEl);
            scrollToBottom();
        }

        function showTyping() {
            typingEl.style.display = 'flex';
            scrollToBottom();
        }

        function hideTyping() {
            typingEl.style.display = 'none';
        }

        function scrollToBottom() {
            setTimeout(function() {
                bodyEl.scrollTop = bodyEl.scrollHeight;
            }, 50);
        }

        function getCurrentTime() {
            const now = new Date();
            let hours = now.getHours();
            let minutes = now.getMinutes();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            return hours + ':' + minutes + ' ' + ampm;
        }

        function escapeHtml(str) {
            return str
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRainbowChatbot);
    } else {
        initRainbowChatbot();
    }
})();
</script>
