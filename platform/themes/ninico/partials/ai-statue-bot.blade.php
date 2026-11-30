@if(!request()->is('ai-preview*') && !request()->is('ai-statue-preview*'))
<div id="tse-ai-statue-bot" class="tse-ai-bot-root">
    <!-- Floating Trigger Pill / AI Statue Preview Launcher -->
    <div id="tse-ai-bot-trigger" class="tse-ai-trigger" title="AI Statue Preview">
        <div class="tse-ai-trigger-pulse"></div>
        <div class="tse-ai-trigger-avatar">
            <img src="{{ asset('themes/ninico/img/ai-statue-pill-avatar.png') }}?v=3" alt="AI Statue Preview" class="tse-ai-trigger-thumb">
            <span class="tse-ai-avatar-online" aria-hidden="true"></span>
        </div>
        <div class="tse-ai-trigger-text">
            <div class="tse-ai-trigger-title-row">
                <span class="tse-ai-trigger-title">AI Statue Preview</span>
                <span class="tse-ai-free-tag">FREE</span>
            </div>
            <span class="tse-ai-trigger-subtitle">Turn your photo into 3D statue <i class="fas fa-arrow-right ms-1"></i></span>
        </div>
    </div>

    <!-- AI Statue Preview Modal Window -->
    <div id="tse-ai-bot-window" class="tse-ai-window" style="display: none;">
        <!-- Header -->
        <div class="tse-ai-window-header">
            <div class="tse-ai-header-content">
                <div class="tse-ai-header-title-wrap">
                    <span class="tse-ai-header-sparkle">✨</span>
                    <h3 class="tse-ai-header-title">AI Statue Preview</h3>
                </div>
                <p class="tse-ai-header-subtitle">See how you will look as a 3D statue before you order!</p>
            </div>
            <button type="button" id="tse-ai-btn-close" class="tse-ai-btn-close-circle" title="Close" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Window Body -->
        <div class="tse-ai-window-body" id="tse-ai-chat-body">
            <!-- Hidden file input for uploading -->
            <input type="file" id="tse-ai-file-input" accept="image/jpeg,image/png,image/webp,image/jpg" style="display: none;">

            <!-- Welcome / Showcase Card (Matches Mockup) -->
            <div class="tse-ai-welcome-card" id="tse-ai-input-card">
                <!-- Visual Transformation Showcase Graphic -->
                <div class="tse-ai-showcase-box" id="tse-ai-showcase-trigger" title="Click or drop photo to preview">
                    <img src="{{ asset('themes/ninico/img/ai-popup-showcase.png') }}?v=3" alt="Turn Photo into 3D Statue" class="tse-ai-showcase-img">
                </div>

                <div id="tse-ai-error-notice" class="tse-ai-error-box mt-8" style="display: none;"></div>

                <!-- 3 Feature Badges in a Row -->
                <div class="tse-ai-features-row">
                    <div class="tse-ai-feature-col">
                        <div class="tse-ai-feature-icon-wrap">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="tse-ai-feature-texts">
                            <span class="tse-ai-feature-title">AI 3D Preview</span>
                            <span class="tse-ai-feature-sub">in Seconds</span>
                        </div>
                    </div>
                    <div class="tse-ai-feature-divider"></div>
                    <div class="tse-ai-feature-col">
                        <div class="tse-ai-feature-icon-wrap">
                            <i class="fas fa-cube"></i>
                        </div>
                        <div class="tse-ai-feature-texts">
                            <span class="tse-ai-feature-title">Realistic</span>
                            <span class="tse-ai-feature-sub">Miniature Look</span>
                        </div>
                    </div>
                    <div class="tse-ai-feature-divider"></div>
                    <div class="tse-ai-feature-col">
                        <div class="tse-ai-feature-icon-wrap">
                            <i class="fas fa-gift"></i>
                        </div>
                        <div class="tse-ai-feature-texts">
                            <span class="tse-ai-feature-title">100% Free</span>
                            <span class="tse-ai-feature-sub">Preview</span>
                        </div>
                    </div>
                </div>

                <!-- Glowing Action CTA Button -->
                <button type="button" id="tse-ai-btn-upload-cta" class="tse-ai-glowing-cta">
                    <i class="fas fa-arrow-up-from-bracket"></i>
                    <span>Upload Your Photo – Try Now FREE</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>

            <!-- Sculpting State (Hidden initially) -->
            <div id="tse-ai-sculpting-state" class="tse-ai-sculpting-card" style="display: none;">
                <div class="tse-ai-chisel-anim">
                    <div class="tse-ai-chisel-ring"></div>
                    <img src="{{ asset('themes/ninico/img/ai-sculptor-avatar.png') }}?v=2" alt="Sculpting" class="tse-ai-sculptor-img">
                    <span class="tse-ai-chisel-sparkle">✨</span>
                </div>
                <h5 class="tse-ai-sculpting-title" id="tse-ai-sculpting-status">Sculpting your 3D statue...</h5>
                <p class="tse-ai-sculpting-sub" id="tse-ai-sculpting-sub">Analyzing facial features and silhouettes</p>
                <div class="tse-ai-progress-track">
                    <div class="tse-ai-progress-bar" id="tse-ai-progress-bar"></div>
                </div>
            </div>

            <!-- Result Card (Hidden initially) -->
            <div id="tse-ai-result-card" class="tse-ai-result-card" style="display: none;">
                <div class="tse-ai-result-header-badge">
                    <span>✨ Your 3D Statue Preview is Ready!</span>
                </div>

                <!-- Image Comparison View -->
                <div class="tse-ai-result-display">
                    <div class="tse-ai-img-frame">
                        <img id="tse-ai-statue-result-img" src="" alt="AI Statue Preview" class="tse-ai-img active">
                        <img id="tse-ai-orig-result-img" src="" alt="Original Photo" class="tse-ai-img" style="display: none;">
                        <span class="tse-ai-img-tag" id="tse-ai-img-tag">3D Statue Preview</span>
                    </div>

                    <!-- Toggle Comparison Tabs -->
                    <div class="tse-ai-toggle-tabs mt-10">
                        <button type="button" class="tse-ai-tab-btn active" id="tse-ai-tab-statue">
                            <i class="fas fa-cube"></i> 3D Statue
                        </button>
                        <button type="button" class="tse-ai-tab-btn" id="tse-ai-tab-orig">
                            <i class="fas fa-image"></i> Original Photo
                        </button>
                    </div>
                </div>

                <!-- Result Actions -->
                <div class="tse-ai-result-actions mt-12">
                    <a id="tse-ai-btn-download" href="#" download="rainbow_statue_preview.png" class="tse-ai-btn-action tse-ai-btn-dl" target="_blank">
                        <i class="fas fa-download"></i> Download Preview
                    </a>
                    <a id="tse-ai-btn-whatsapp" href="#" target="_blank" class="tse-ai-btn-action tse-ai-btn-wa">
                        <i class="fab fa-whatsapp"></i> Order Real Statue on WhatsApp
                    </a>
                    <button type="button" id="tse-ai-btn-apply-order" class="tse-ai-btn-action tse-ai-btn-order" style="display: none;">
                        <i class="fas fa-gem"></i> Use This Photo For Consultation
                    </button>
                    <button type="button" id="tse-ai-btn-reset" class="tse-ai-btn-action tse-ai-btn-reset mt-5">
                        <i class="fas fa-redo-alt"></i> Try Another Photo
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        var botRoot = document.getElementById('tse-ai-statue-bot');
        if (!botRoot) return;

        var trigger = document.getElementById('tse-ai-bot-trigger');
        var win = document.getElementById('tse-ai-bot-window');
        var btnClose = document.getElementById('tse-ai-btn-close');
        var btnUploadCta = document.getElementById('tse-ai-btn-upload-cta');
        var showcaseTrigger = document.getElementById('tse-ai-showcase-trigger');
        var fileInput = document.getElementById('tse-ai-file-input');
        var inputCard = document.getElementById('tse-ai-input-card');
        var sculptingState = document.getElementById('tse-ai-sculpting-state');
        var sculptingStatus = document.getElementById('tse-ai-sculpting-status');
        var sculptingSub = document.getElementById('tse-ai-sculpting-sub');
        var resultCard = document.getElementById('tse-ai-result-card');
        var statueResultImg = document.getElementById('tse-ai-statue-result-img');
        var origResultImg = document.getElementById('tse-ai-orig-result-img');
        var imgTag = document.getElementById('tse-ai-img-tag');
        var tabStatue = document.getElementById('tse-ai-tab-statue');
        var tabOrig = document.getElementById('tse-ai-tab-orig');
        var btnDownload = document.getElementById('tse-ai-btn-download');
        var btnWhatsApp = document.getElementById('tse-ai-btn-whatsapp');
        var btnApplyOrder = document.getElementById('tse-ai-btn-apply-order');
        var btnReset = document.getElementById('tse-ai-btn-reset');
        var chatBody = document.getElementById('tse-ai-chat-body');

        var selectedFile = null;
        var lastStatueUrl = '';
        var lastOriginalUrl = '';

        // Check if on product consultation page
        var pageOrderForm = document.getElementById('tse-custom-order-form');
        if (pageOrderForm && btnApplyOrder) {
            btnApplyOrder.style.display = 'inline-flex';
        }

        // Toggle window
        function toggleWindow(open) {
            if (open === undefined) {
                open = win.style.display === 'none';
            }
            if (open) {
                win.style.display = 'flex';
                trigger.classList.add('active');
                scrollToBottom();
            } else {
                win.style.display = 'none';
                trigger.classList.remove('active');
            }
        }

        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleWindow();
        });

        if (btnClose) btnClose.addEventListener('click', function() { toggleWindow(false); });

        // Trigger file input from CTA button or clicking the showcase
        if (btnUploadCta) {
            btnUploadCta.addEventListener('click', function(e) {
                e.preventDefault();
                fileInput.click();
            });
        }
        if (showcaseTrigger) {
            showcaseTrigger.addEventListener('click', function(e) {
                e.preventDefault();
                fileInput.click();
            });

            // Drag & drop support on showcase
            ['dragenter', 'dragover'].forEach(function(eventName) {
                showcaseTrigger.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    showcaseTrigger.classList.add('tse-ai-dragover');
                });
            });

            ['dragleave', 'drop'].forEach(function(eventName) {
                showcaseTrigger.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    showcaseTrigger.classList.remove('tse-ai-dragover');
                });
            });

            showcaseTrigger.addEventListener('drop', function(e) {
                if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                    handleFile(e.dataTransfer.files[0]);
                }
            });
        }

        fileInput.addEventListener('change', function() {
            if (fileInput.files && fileInput.files[0]) {
                handleFile(fileInput.files[0]);
            }
        });

        function handleFile(file) {
            if (!file.type.match(/^image\//)) {
                alert('Please select an image file (JPG, PNG, or WEBP).');
                return;
            }
            selectedFile = file;
            startSculpting();
        }

        // Sculpt action
        function startSculpting() {
            if (!selectedFile) return;

            // Show sculpting state
            inputCard.style.display = 'none';
            sculptingState.style.display = 'block';
            resultCard.style.display = 'none';
            var errNotice = document.getElementById('tse-ai-error-notice');
            if (errNotice) errNotice.style.display = 'none';
            scrollToBottom();

            // Rotate progress messages
            var messages = [
                { title: 'Sculpting your 3D statue...', sub: 'Analyzing facial features, proportions and silhouette' },
                { title: 'Chiseling 3D sculpture...', sub: 'Crafting lifelike polyresin miniature details' },
                { title: 'Hand-finishing details...', sub: 'Preserving exact dress colors, skin tone & hair' },
                { title: 'Mounting on pedestal base...', sub: 'Adding polished dark mahogany display pedestal' }
            ];
            var msgIdx = 0;
            var timer = setInterval(function() {
                msgIdx = (msgIdx + 1) % messages.length;
                sculptingStatus.textContent = messages[msgIdx].title;
                sculptingSub.textContent = messages[msgIdx].sub;
            }, 2600);

            // Compress image client-side if needed to optimize upload
            compressImageIfNeeded(selectedFile, function(preparedFile) {
                var formData = new FormData();
                formData.append('image', preparedFile);
                formData.append('style', 'clay');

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
                            var cleanMsg = text.replace(/<[^>]*>?/gm, ' ').replace(/\s+/g, ' ').trim();
                            if (cleanMsg.indexOf('exceeds the limit') !== -1 || cleanMsg.indexOf('too large') !== -1) {
                                throw new Error('Uploaded photo is too large. Please select a photo under 10MB.');
                            }
                            throw new Error('Server returned an unexpected response. Please select another photo.');
                        }
                        return { ok: res.ok, status: res.status, data: parsedData };
                    });
                })
                .then(function(result) {
                    if (!result.ok || (result.data && result.data.error)) {
                        var errMsg = (result.data && result.data.message) ? result.data.message : 'AI sculptor service is temporarily unavailable. Please try again.';
                        throw new Error(errMsg);
                    }

                    var payload = result.data.data || {};
                    lastStatueUrl = payload.statue_url;
                    lastOriginalUrl = payload.original_url;

                    // Display results
                    statueResultImg.src = lastStatueUrl;
                    origResultImg.src = lastOriginalUrl;
                    btnDownload.href = lastStatueUrl;

                    // WhatsApp link
                    var waText = encodeURI('Hi Rainbow Statue Gallery! I uploaded my photo to your AI Sculptor and love this 3D statue preview! I would like to order the handcrafted real statue: ' + window.location.origin + lastStatueUrl);
                    btnWhatsApp.href = 'https://wa.me/919047772299?text=' + waText;

                    sculptingState.style.display = 'none';
                    resultCard.style.display = 'block';
                    showStatueTab(true);
                    scrollToBottom();
                })
                .catch(function(err) {
                    clearInterval(timer);
                    sculptingState.style.display = 'none';
                    inputCard.style.display = 'block';
                    var errNotice = document.getElementById('tse-ai-error-notice');
                    if (errNotice) {
                        errNotice.innerHTML = '<div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 12px; border-radius: 10px; font-size: 12px; line-height: 1.4;"><i class="fas fa-info-circle"></i> ' + (err.message || 'Please check your connection or choose another photo.') + '</div>';
                        errNotice.style.display = 'block';
                    }
                    scrollToBottom();
                });
            });
        }

        // Tab toggle
        function showStatueTab(isStatue) {
            if (isStatue) {
                tabStatue.classList.add('active');
                tabOrig.classList.remove('active');
                statueResultImg.style.display = 'block';
                origResultImg.style.display = 'none';
                imgTag.textContent = '3D Statue Preview';
            } else {
                tabOrig.classList.add('active');
                tabStatue.classList.remove('active');
                statueResultImg.style.display = 'none';
                origResultImg.style.display = 'block';
                imgTag.textContent = 'Original Photo';
            }
        }

        tabStatue.addEventListener('click', function() { showStatueTab(true); });
        tabOrig.addEventListener('click', function() { showStatueTab(false); });

        // Apply photo to page consultation form
        if (btnApplyOrder && pageOrderForm) {
            btnApplyOrder.addEventListener('click', function() {
                toggleWindow(false);

                // Transfer file to page order form if possible
                var pageFileInput = document.getElementById('tse_custom_photo');
                if (pageFileInput && selectedFile) {
                    try {
                        var dataTransfer = new DataTransfer();
                        dataTransfer.items.add(selectedFile);
                        pageFileInput.files = dataTransfer.files;
                        pageFileInput.dispatchEvent(new Event('change', { bubbles: true }));
                    } catch (e) {
                        console.log('Direct DataTransfer not supported, triggering click');
                    }
                }

                // Scroll to custom order section
                var formSection = document.getElementById('tse-artisan-order-section');
                if (formSection) {
                    formSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }

        // Reset
        btnReset.addEventListener('click', function() {
            resultCard.style.display = 'none';
            inputCard.style.display = 'block';
            fileInput.value = '';
            selectedFile = null;
            var errNotice = document.getElementById('tse-ai-error-notice');
            if (errNotice) errNotice.style.display = 'none';
            scrollToBottom();
        });

        function scrollToBottom() {
            setTimeout(function() {
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 100);
        }

        function compressImageIfNeeded(file, callback) {
            if (file.size <= 2 * 1024 * 1024) {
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
    });
})();
</script>
@endif