@php
    Theme::set('pageTitle', __('Free AI 3D Statue Preview | Rainbow Statue Gallery'));
@endphp

<div class="tse-ai-page-wrap">
    <!-- Breadcrumb section -->
    <div class="tse-ai-breadcrumb-bar">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 py-2">
                    <li class="breadcrumb-item"><a href="{{ route('public.index') }}"><i class="fas fa-home"></i> {{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('Free AI 3D Statue Preview') }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main Hero & Studio Section -->
    <section class="tse-ai-hero-studio-section">
        <div class="container">
            <!-- Hero Header Row -->
            <div class="row align-items-center mb-35">
                <div class="col-lg-7 col-md-12">
                    <div class="tse-ai-hero-intro">
                        <div class="tse-ai-hero-pill-badge">
                            <span class="tse-ai-pill-sparkle">✨</span>
                            <span class="tse-ai-pill-txt">100% FREE AI PREVIEW</span>
                        </div>
                        <h1 class="tse-ai-hero-heading">
                            See Your Photo as a <span class="tse-highlight-primary">3D Statue</span>
                        </h1>
                        <p class="tse-ai-hero-subheading">
                            Upload one photo and get realistic 3D statue previews instantly. No cost, no commitment.
                        </p>

                        <!-- 3 Feature Bullets -->
                        <div class="tse-ai-hero-features-list">
                            <div class="tse-ai-hf-item">
                                <div class="tse-ai-hf-icon"><i class="fas fa-bolt"></i></div>
                                <div class="tse-ai-hf-info">
                                    <strong>Instant Preview</strong>
                                    <span>Get your 3D statue look in seconds</span>
                                </div>
                            </div>
                            <div class="tse-ai-hf-item">
                                <div class="tse-ai-hf-icon"><i class="fas fa-palette"></i></div>
                                <div class="tse-ai-hf-info">
                                    <strong>2 Unique Styles</strong>
                                    <span>Classic Polyresin &amp; Premium Bronze</span>
                                </div>
                            </div>
                            <div class="tse-ai-hf-item">
                                <div class="tse-ai-hf-icon"><i class="fas fa-gift"></i></div>
                                <div class="tse-ai-hf-info">
                                    <strong>100% Free</strong>
                                    <span>Try before you order</span>
                                </div>
                            </div>
                        </div>

                        <!-- Happy Customers Counter -->
                        <div class="tse-ai-hero-trust mt-20">
                            <div class="tse-ai-trust-avatars">
                                <span class="tse-avatar-dot"><i class="fas fa-star"></i></span>
                            </div>
                            <div class="tse-ai-trust-txt">
                                <strong>10,000+ Happy Customers</strong> across India
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block">
                    <!-- Subtle hero illustration banner / sample couple -->
                    <div class="tse-ai-hero-sample-teaser">
                        <img src="{{ asset('themes/ninico/img/ai-popup-showcase.png') }}" alt="AI Statue Transformation Example" class="img-fluid rounded-4 shadow-sm">
                        <div class="tse-ai-teaser-caption">
                            <span><i class="fas fa-magic"></i> Instant AI Preview • Exact Likeness Preserved</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two-Column Studio Interactive Card -->
            <div class="tse-ai-studio-container" id="tse-ai-main-studio">
                <div class="row g-4 align-items-stretch">
                    <!-- LEFT COLUMN: Upload Photo Card -->
                    <div class="col-lg-6 col-md-12">
                        <div class="tse-ai-card tse-ai-upload-card h-100">
                            <div class="tse-ai-card-header">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <h3 class="tse-ai-card-title mb-0">
                                        <i class="fas fa-cloud-upload-alt text-primary me-2"></i> Upload Your Photo
                                    </h3>
                                    <span class="tse-ai-badge-format">JPG, PNG • Max 10 MB • 1 Person / Couple</span>
                                </div>
                            </div>

                            <div class="tse-ai-card-body">
                                <!-- Hidden File Input -->
                                <input type="file" id="tse-page-file-input" accept="image/jpeg,image/png,image/webp,image/jpg" style="display: none;">

                                <!-- Upload Dropzone -->
                                <div class="tse-ai-page-dropzone" id="tse-page-dropzone">
                                    <div id="tse-page-dz-empty" class="tse-page-dz-inner">
                                        <div class="tse-page-dz-icon">
                                            <i class="fas fa-cloud-arrow-up"></i>
                                        </div>
                                        <button type="button" id="tse-page-btn-choose" class="btn tse-btn-primary-gradient tse-btn-choose-action">
                                            <i class="fas fa-camera me-1"></i> Choose Photo
                                        </button>
                                        <p class="tse-page-dz-prompt">or Drag &amp; Drop here</p>
                                    </div>

                                    <!-- Selected Image Preview -->
                                    <div id="tse-page-dz-preview" class="tse-page-preview-box" style="display: none;">
                                        <img id="tse-page-selected-img" src="" alt="Selected Photo">
                                        <button type="button" id="tse-page-btn-remove" class="tse-page-remove-btn" title="Remove photo">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <div class="tse-page-preview-chip">
                                            <i class="fas fa-check-circle me-1"></i> Photo Ready
                                        </div>
                                    </div>
                                </div>

                                <!-- Style Selector Pills -->
                                <div class="tse-ai-style-selector mt-20">
                                    <label class="tse-ai-label-muted">Select Statue Style:</label>
                                    <div class="tse-ai-style-pills">
                                        <button type="button" class="tse-style-pill active" data-style="classic">
                                            <i class="fas fa-circle-check me-1"></i> Style 1 - Classic Polyresin
                                        </button>
                                        <button type="button" class="tse-style-pill" data-style="bronze">
                                            <i class="fas fa-circle me-1"></i> Style 2 - Premium Bronze
                                        </button>
                                    </div>
                                </div>

                                <!-- Helper Pro Tip -->
                                <div class="tse-ai-pro-tip mt-15">
                                    <i class="fas fa-lightbulb text-warning me-2"></i>
                                    <span><strong>Best Results:</strong> Clear face, good front lighting, high resolution</span>
                                </div>

                                <!-- Error Alert Box -->
                                <div id="tse-page-error-notice" class="alert alert-danger mt-15 py-2 px-3" style="display: none; font-size: 13px;"></div>

                                <!-- Start Sculpt Action Button -->
                                <div class="mt-20">
                                    <button type="button" id="tse-page-btn-generate" class="btn tse-btn-primary-gradient w-100 py-3 font-weight-bold tse-btn-lg-sculpt">
                                        <i class="fas fa-wand-magic-sparkles me-2"></i> Generate 3D Statue Preview FREE
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: AI Statue Previews Card -->
                    <div class="col-lg-6 col-md-12">
                        <div class="tse-ai-card tse-ai-preview-card h-100">
                            <div class="tse-ai-card-header">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <h3 class="tse-ai-card-title mb-0">
                                        <i class="fas fa-cube text-primary me-2"></i> Your AI Statue Previews
                                    </h3>
                                    <span class="tse-ai-badge-live" id="tse-page-status-badge">
                                        <span class="tse-dot-pulse"></span> Instant 3D View
                                    </span>
                                </div>
                            </div>

                            <div class="tse-ai-card-body d-flex flex-column justify-content-between">
                                <!-- State 1: Default Inspiration Showcase (Before Upload) -->
                                <div id="tse-page-preview-placeholder" class="tse-page-placeholder-view">
                                    <div class="tse-page-showcase-frame">
                                        <img src="{{ asset('themes/ninico/img/ai-popup-showcase.png') }}" alt="AI Statue Transformation Example" class="img-fluid rounded-3">
                                        <div class="tse-placeholder-overlay-hint">
                                            <div class="tse-hint-badge">
                                                <i class="fas fa-sparkles text-warning me-1"></i> Interactive 3D Preview
                                            </div>
                                            <p class="mb-0 mt-1">Upload your photo on the left to see your handcrafted 3D statue here in seconds!</p>
                                        </div>
                                    </div>
                                    <div class="tse-sample-styles-badges mt-15">
                                        <span class="badge bg-light text-dark border px-3 py-2 me-2">
                                            <i class="fas fa-check text-success me-1"></i> Exact facial likeness preserved
                                        </span>
                                        <span class="badge bg-light text-dark border px-3 py-2">
                                            <i class="fas fa-check text-success me-1"></i> Polished display pedestal
                                        </span>
                                    </div>
                                </div>

                                <!-- State 2: Live Sculpting Animation (In Progress) -->
                                <div id="tse-page-sculpting-box" class="tse-page-sculpting-view text-center" style="display: none;">
                                    <div class="tse-page-chisel-anim my-3">
                                        <div class="tse-page-spin-ring"></div>
                                        <img src="{{ asset('themes/ninico/img/ai-sculptor-avatar.png') }}?v=2" alt="Sculpting" class="tse-page-sculptor-avatar">
                                        <span class="tse-page-sparkle-float">✨</span>
                                    </div>
                                    <h4 class="tse-sculpt-title" id="tse-page-sculpting-status">Sculpting your 3D statue...</h4>
                                    <p class="tse-sculpt-sub" id="tse-page-sculpting-sub">Analyzing facial features, proportions and silhouette</p>
                                    <div class="tse-page-progress-track mx-auto">
                                        <div class="tse-page-progress-bar"></div>
                                    </div>
                                </div>

                                <!-- State 3: Live Output Result (Completed) -->
                                <div id="tse-page-result-box" class="tse-page-result-view" style="display: none;">
                                    <div class="tse-page-result-frame position-relative">
                                        <img id="tse-page-result-statue-img" src="" alt="3D Statue Preview" class="tse-page-result-img active">
                                        <img id="tse-page-result-orig-img" src="" alt="Original Photo" class="tse-page-result-img" style="display: none;">
                                        <span class="tse-page-frame-chip" id="tse-page-result-chip">3D Statue Preview</span>
                                    </div>

                                    <!-- Switchable Tabs -->
                                    <div class="tse-page-toggle-tabs mt-15">
                                        <button type="button" class="tse-page-tab-btn active" id="tse-page-tab-statue">
                                            <i class="fas fa-cube me-1"></i> 3D Statue Look
                                        </button>
                                        <button type="button" class="tse-page-tab-btn" id="tse-page-tab-orig">
                                            <i class="fas fa-image me-1"></i> Original Photo
                                        </button>
                                    </div>

                                    <!-- Call To Action & Order Buttons -->
                                    <div class="tse-page-result-actions mt-20">
                                        <a id="tse-page-btn-order-whatsapp" href="#" target="_blank" class="btn tse-btn-primary-gradient w-100 py-3 font-weight-bold tse-btn-cta-order">
                                            <i class="fab fa-whatsapp me-2"></i> Continue to Order Custom Statue <i class="fas fa-arrow-right ms-1"></i>
                                        </a>

                                        <div class="d-flex gap-2 mt-2">
                                            <a id="tse-page-btn-download" href="#" download="rainbow_3d_statue_preview.png" class="btn btn-outline-secondary flex-grow-1 py-2" target="_blank">
                                                <i class="fas fa-download me-1"></i> Download Preview
                                            </a>
                                            <button type="button" id="tse-page-btn-reset" class="btn btn-light border py-2 px-3">
                                                <i class="fas fa-redo-alt me-1"></i> Try Another
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- "How It Works?" 3-Step Section -->
            <div class="tse-ai-how-it-works-block mt-60" id="tse-how-it-works">
                <div class="text-center mb-40">
                    <span class="tse-ai-sub-tag" style="background: #EBF3FB; color: #2073BF;">SIMPLE 3-STEP PROCESS</span>
                    <h2 class="tse-ai-section-title">How It Works?</h2>
                    <p class="tse-ai-section-subtitle">From a single 2D photo to an enduring handcrafted 3D statue keepsake</p>
                </div>

                <div class="row g-4 align-items-center justify-content-center">
                    <!-- Step 1 -->
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="tse-step-card text-center h-100">
                            <div class="tse-step-number-bubble" style="background: #2073BF; box-shadow: 0 4px 10px rgba(32, 115, 191, 0.4);">1</div>
                            <div class="tse-step-icon-wrap" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                            <h4 class="tse-step-title">Upload Photo</h4>
                            <p class="tse-step-desc">Add a clear photo (single portrait, couple, or family) with good front lighting.</p>
                        </div>
                    </div>

                    <!-- Arrow 1 -->
                    <div class="col-lg-1 d-none d-lg-flex justify-content-center text-muted fs-4">
                        <i class="fas fa-arrow-right" style="color: #2073BF; opacity: 0.5;"></i>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="tse-step-card text-center h-100">
                            <div class="tse-step-number-bubble" style="background: #2073BF; box-shadow: 0 4px 10px rgba(32, 115, 191, 0.4);">2</div>
                            <div class="tse-step-icon-wrap" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                </svg>
                            </div>
                            <h4 class="tse-step-title">AI Generates</h4>
                            <p class="tse-step-desc">Get realistic 3D statue previews in seconds mounted on display pedestals—100% free.</p>
                        </div>
                    </div>

                    <!-- Arrow 2 -->
                    <div class="col-lg-1 d-none d-lg-flex justify-content-center text-muted fs-4">
                        <i class="fas fa-arrow-right" style="color: #2073BF; opacity: 0.5;"></i>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="tse-step-card text-center h-100 tse-step-card-highlight" style="border-color: #2073BF; box-shadow: 0 8px 25px rgba(32, 115, 191, 0.12);">
                            <div class="tse-step-number-bubble" style="background: #2073BF; box-shadow: 0 4px 10px rgba(32, 115, 191, 0.4);">3</div>
                            <div class="tse-step-icon-wrap" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="9" cy="21" r="1"></circle>
                                    <circle cx="20" cy="21" r="1"></circle>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                </svg>
                            </div>
                            <h4 class="tse-step-title">Place an Order</h4>
                            <p class="tse-step-desc">Like the preview? Order your custom handcrafted real statue from ₹999 / ₹2,000.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust, Material & Artisan Guarantee Section -->
            <div class="tse-ai-guarantee-banner mt-50 mb-40" style="border-color: #D8E6F5;">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-6 text-center text-md-start mb-3 mb-lg-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="tse-guarantee-icon" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-0 font-weight-bold">Master Sculpted</h5>
                                <small class="text-muted">Hand-finished by artisans</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 text-center text-md-start mb-3 mb-lg-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="tse-guarantee-icon" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-0 font-weight-bold">Durable Polyresin</h5>
                                <small class="text-muted">Lifetime memory keepsake</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 text-center text-md-start mb-3 mb-lg-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="tse-guarantee-icon" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13"></rect>
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-0 font-weight-bold">Safe Pan-India Delivery</h5>
                                <small class="text-muted">Break-free padded box</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 text-center text-md-start">
                        <div class="d-flex align-items-center gap-3">
                            <div class="tse-guarantee-icon" style="background: #EBF3FB; color: #2073BF;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2073BF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-0 font-weight-bold">100% Satisfaction</h5>
                                <small class="text-muted">Photos approved before ship</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                                <small class="text-muted">Photos approved before ship</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Standalone Page Javascript Interaction -->
<script>
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        var fileInput = document.getElementById('tse-page-file-input');
        var dropzone = document.getElementById('tse-page-dropzone');
        var btnChoose = document.getElementById('tse-page-btn-choose');
        var dzEmpty = document.getElementById('tse-page-dz-empty');
        var dzPreview = document.getElementById('tse-page-dz-preview');
        var selectedImg = document.getElementById('tse-page-selected-img');
        var btnRemove = document.getElementById('tse-page-btn-remove');
        var btnGenerate = document.getElementById('tse-page-btn-generate');
        var errorNotice = document.getElementById('tse-page-error-notice');

        var previewPlaceholder = document.getElementById('tse-page-preview-placeholder');
        var sculptingBox = document.getElementById('tse-page-sculpting-box');
        var resultBox = document.getElementById('tse-page-result-box');
        var sculptingStatus = document.getElementById('tse-page-sculpting-status');
        var sculptingSub = document.getElementById('tse-page-sculpting-sub');
        var statusBadge = document.getElementById('tse-page-status-badge');

        var resultStatueImg = document.getElementById('tse-page-result-statue-img');
        var resultOrigImg = document.getElementById('tse-page-result-orig-img');
        var resultChip = document.getElementById('tse-page-result-chip');
        var tabStatue = document.getElementById('tse-page-tab-statue');
        var tabOrig = document.getElementById('tse-page-tab-orig');
        var btnOrderWa = document.getElementById('tse-page-btn-order-whatsapp');
        var btnDownload = document.getElementById('tse-page-btn-download');
        var btnReset = document.getElementById('tse-page-btn-reset');

        var stylePills = document.querySelectorAll('.tse-style-pill');
        var selectedStyle = 'classic';
        var selectedFile = null;
        var lastStatueUrl = '';
        var lastOriginalUrl = '';

        // Style Pills toggle
        stylePills.forEach(function(pill) {
            pill.addEventListener('click', function() {
                stylePills.forEach(function(p) {
                    p.classList.remove('active');
                    var icon = p.querySelector('i');
                    if (icon) { icon.className = 'fas fa-circle me-1'; }
                });
                pill.classList.add('active');
                var activeIcon = pill.querySelector('i');
                if (activeIcon) { activeIcon.className = 'fas fa-circle-check me-1'; }
                selectedStyle = pill.getAttribute('data-style') || 'classic';
            });
        });

        // Trigger file input
        btnChoose.addEventListener('click', function(e) {
            e.preventDefault();
            fileInput.click();
        });

        dropzone.addEventListener('click', function(e) {
            if (e.target.closest('#tse-page-btn-remove')) return;
            if (!selectedFile) {
                fileInput.click();
            }
        });

        // Drag & drop
        ['dragenter', 'dragover'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('tse-drag-active');
            });
        });

        ['dragleave', 'drop'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('tse-drag-active');
            });
        });

        dropzone.addEventListener('drop', function(e) {
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                handleSelectedFile(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', function() {
            if (fileInput.files && fileInput.files[0]) {
                handleSelectedFile(fileInput.files[0]);
            }
        });

        function handleSelectedFile(file) {
            if (!file.type.match(/^image\//)) {
                showError('Please upload an image file (JPG, PNG, or WEBP).');
                return;
            }
            if (file.size > 20 * 1024 * 1024) {
                showError('Image size should be less than 20 MB.');
                return;
            }
            hideError();
            selectedFile = file;

            var reader = new FileReader();
            reader.onload = function(e) {
                selectedImg.src = e.target.result;
                dzEmpty.style.display = 'none';
                dzPreview.style.display = 'block';
                btnGenerate.removeAttribute('disabled');
                btnGenerate.innerHTML = '<i class="fas fa-wand-magic-sparkles me-2"></i> Generate 3D Statue Preview FREE';
            };
            reader.readAsDataURL(file);
        }

        btnRemove.addEventListener('click', function(e) {
            e.stopPropagation();
            resetUpload();
        });

        function resetUpload() {
            selectedFile = null;
            fileInput.value = '';
            selectedImg.src = '';
            dzEmpty.style.display = 'block';
            dzPreview.style.display = 'none';
            btnGenerate.setAttribute('disabled', 'disabled');
            hideError();
        }

        function showError(msg) {
            errorNotice.textContent = msg;
            errorNotice.style.display = 'block';
        }

        function hideError() {
            errorNotice.style.display = 'none';
            errorNotice.textContent = '';
        }

        // Start Sculpting
        btnGenerate.addEventListener('click', function() {
            if (!selectedFile) {
                fileInput.click();
                return;
            }

            hideError();
            btnGenerate.setAttribute('disabled', 'disabled');
            btnGenerate.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sculpting in progress...';

            previewPlaceholder.style.display = 'none';
            resultBox.style.display = 'none';
            sculptingBox.style.display = 'block';
            statusBadge.innerHTML = '<span class="tse-dot-pulse-warning"></span> Sculpting 3D Figurines...';

            // Rotate Artisan Status messages
            var messages = [
                { title: 'Sculpting your 3D statue...', sub: 'Analyzing facial features, proportions and silhouettes' },
                { title: 'Chiseling 3D sculpture...', sub: 'Crafting lifelike polyresin miniature details' },
                { title: 'Hand-finishing details...', sub: 'Preserving exact facial likeness, skin tone & outfit' },
                { title: 'Mounting on pedestal base...', sub: 'Adding polished dark mahogany display pedestal' }
            ];
            var msgIdx = 0;
            var timer = setInterval(function() {
                msgIdx = (msgIdx + 1) % messages.length;
                sculptingStatus.textContent = messages[msgIdx].title;
                sculptingSub.textContent = messages[msgIdx].sub;
            }, 2600);

            compressImageIfNeeded(selectedFile, function(preparedFile) {
                var formData = new FormData();
                formData.append('image', preparedFile);
                formData.append('style', selectedStyle);

                var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

                var targetUrl = '{{ route("public.ajax.ai-statue-preview", [], false) }}';

                fetch(targetUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(function(res) {
                    clearInterval(timer);
                    return res.text().then(function(text) {
                        var parsedData = null;
                        try {
                            parsedData = JSON.parse(text);
                        } catch (e) {
                            throw new Error('Server returned an unexpected response. Please select a smaller photo or try another image.');
                        }
                        return { ok: res.ok, status: res.status, data: parsedData };
                    });
                })
                .then(function(result) {
                    btnGenerate.removeAttribute('disabled');
                    btnGenerate.innerHTML = '<i class="fas fa-wand-magic-sparkles me-2"></i> Generate 3D Statue Preview FREE';

                    if (!result.ok || (result.data && result.data.error)) {
                        var errMsg = (result.data && result.data.message) ? result.data.message : 'AI sculptor service is temporarily unavailable. Please try again.';
                        throw new Error(errMsg);
                    }

                    var payload = result.data.data || {};
                    lastStatueUrl = payload.statue_url;
                    lastOriginalUrl = payload.original_url;

                    // Update results view
                    resultStatueImg.src = lastStatueUrl;
                    resultOrigImg.src = lastOriginalUrl;
                    btnDownload.href = lastStatueUrl;

                    var waText = encodeURI('Hi Rainbow Statue Gallery! I previewed my photo on your AI Sculptor page and love this 3D statue preview! I would like to order the handcrafted real statue: ' + window.location.origin + lastStatueUrl);
                    btnOrderWa.href = 'https://wa.me/919047772299?text=' + waText;

                    sculptingBox.style.display = 'none';
                    resultBox.style.display = 'block';
                    statusBadge.innerHTML = '<span class="tse-dot-pulse-success"></span> Preview Ready';
                    showStatueTab(true);

                    // Smooth scroll to results
                    resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                })
                .catch(function(err) {
                    clearInterval(timer);
                    sculptingBox.style.display = 'none';
                    previewPlaceholder.style.display = 'block';
                    btnGenerate.removeAttribute('disabled');
                    btnGenerate.innerHTML = '<i class="fas fa-wand-magic-sparkles me-2"></i> Generate 3D Statue Preview FREE';
                    statusBadge.innerHTML = '<span class="tse-dot-pulse"></span> Instant 3D View';
                    showError(err.message || 'Please check your connection or choose another photo.');
                });
            });
        });

        function compressImageIfNeeded(file, callback) {
            if (file.size <= 1.5 * 1024 * 1024) {
                return callback(file);
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = new Image();
                img.onload = function() {
                    var maxDim = 1200;
                    var w = img.width;
                    var h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w > h) {
                            h = Math.round((h * maxDim) / w);
                            w = maxDim;
                        } else {
                            w = Math.round((w * maxDim) / h);
                            h = maxDim;
                        }
                    }
                    var canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    var ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    canvas.toBlob(function(blob) {
                        if (blob) {
                            var newFile = new File([blob], file.name.replace(/\.[^.]+$/, '.jpg'), { type: 'image/jpeg' });
                            callback(newFile);
                        } else {
                            callback(file);
                        }
                    }, 'image/jpeg', 0.88);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        // Tabs Toggle
        function showStatueTab(isStatue) {
            if (isStatue) {
                tabStatue.classList.add('active');
                tabOrig.classList.remove('active');
                resultStatueImg.style.display = 'block';
                resultOrigImg.style.display = 'none';
                resultChip.textContent = '3D Statue Preview';
            } else {
                tabOrig.classList.add('active');
                tabStatue.classList.remove('active');
                resultStatueImg.style.display = 'none';
                resultOrigImg.style.display = 'block';
                resultChip.textContent = 'Original Photo';
            }
        }

        tabStatue.addEventListener('click', function() { showStatueTab(true); });
        tabOrig.addEventListener('click', function() { showStatueTab(false); });

        // Reset
        btnReset.addEventListener('click', function() {
            resultBox.style.display = 'none';
            previewPlaceholder.style.display = 'block';
            statusBadge.innerHTML = '<span class="tse-dot-pulse"></span> Instant 3D View';
            resetUpload();
        });
    });
})();
</script>
