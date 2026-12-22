@php
    $footerColor = Theme::get('footerColor');
@endphp

<footer>
    <div class="footer-area pt-65" style="
            background: linear-gradient(180deg, #F4F8FC 0%, #EBF3FB 100%);
            --footer-text-color: #10243C;
            --footer-text-muted-color: #506680;
            --footer-border-color: #D8E6F5;
        ">
        <div class="container">
            <!-- 5-Column Primary Navigation Row -->
            <div class="main-footer pb-25 mb-30 border-bottom"
                style="border-color: rgba(32, 115, 191, 0.12) !important;">
                <div class="row g-4">
                    <!-- Column 1: Brand Information -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="footer-widget footer-col-1 mb-30">
                            <div class="footer-logo mb-20">
                                <a href="{{ BaseHelper::getHomepageUrl() }}">
                                    @if($logo = (Theme::get('footerLogo') ?: theme_option('logo')))
                                        <img src="{{ RvMedia::getImageUrl($logo) }}" style="max-height: 42px; width: auto;"
                                            alt="Rainbow Statue Gallery">
                                    @else
                                        <img src="{{ asset('storage/general/logo.png') }}"
                                            style="max-height: 42px; width: auto;" alt="Rainbow Statue Gallery">
                                    @endif
                                </a>
                            </div>
                            <div class="footer-content">
                                <p style="font-size: 13.5px; line-height: 1.65; color: #4B5563; margin-bottom: 16px;">
                                    Rainbow Statue Gallery is your premier destination for personalized 3D statues,
                                    handcrafted miniatures, divine sculptures and memorable custom creations. Transform
                                    your precious photographs into beautiful keepsakes, crafted with creativity,
                                    precision and care.
                                </p>
                                <div class="tse-footer-brand-badge"
                                    style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; background: rgba(32, 115, 191, 0.08); border: 1px solid rgba(32, 115, 191, 0.2); border-radius: 8px; font-size: 11.5px; color: #165096; font-weight: 600;">
                                    <i class="fas fa-certificate text-warning"></i>
                                    <span>GSTIN: 33AYPPP2982H5ZU</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Information -->
                    <div class="col-lg-2 col-md-6 col-sm-6 col-6">
                        <div class="footer-widget footer-col-2 ml-lg-20 mb-30">
                            <h4 class="footer-widget__title mb-25"
                                style="font-size: 16px; font-weight: 700; color: #10243C; letter-spacing: -0.2px; text-decoration: none !important;">
                                Information</h4>
                            <div class="footer-widget__links">
                                <ul class="list-unstyled mb-0 tse-footer-nav-list">
                                    <li><a href="{{ route('public.about-us', [], false) }}">About Us</a></li>
                                    <li><a href="{{ route('public.custom-order-guidelines', [], false) }}">Custom
                                            Services</a></li>
                                    <li><a href="{{ route('public.products', [], false) }}">3D Statues</a></li>
                                    <li><a href="{{ route('public.ai-preview', [], false) }}">AI Statue Preview <span
                                                class="badge"
                                                style="background: #2073BF; color: #fff; font-size: 9px; padding: 2px 5px; border-radius: 4px; vertical-align: middle;">FREE</span></a>
                                    </li>
                                    <li><a href="{{ route('public.ai-preview', [], false) }}#tse-how-it-works">How It
                                            Works</a></li>
                                    <li><a href="{{ route('public.faq', [], false) }}">FAQs</a></li>
                                    <li><a href="{{ route('public.track-order', [], false) }}">Order Tracking</a></li>
                                    <li><a href="{{ route('public.contact-us', [], false) }}">Contact Us</a></li>
                                    <li><a
                                            href="{{ route('public.custom-order-guidelines', [], false) }}#events">Events</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Column 3: My Account & Legal Policies -->
                    <div class="col-lg-2 col-md-6 col-sm-6 col-6">
                        <div class="footer-widget footer-col-2 mb-30">
                            <h4 class="footer-widget__title mb-25"
                                style="font-size: 16px; font-weight: 700; color: #10243C; letter-spacing: -0.2px; text-decoration: none !important;">
                                My Account</h4>
                            <div class="footer-widget__links">
                                <ul class="list-unstyled mb-0 tse-footer-nav-list">
                                    <li><a href="{{ route('customer.overview', [], false) }}">My Account</a></li>
                                    <li><a href="{{ route('public.delivery-information', [], false) }}">Delivery
                                            Information</a></li>
                                    <li><a href="{{ route('public.privacy-policy', [], false) }}">Privacy Policy</a>
                                    </li>
                                    <li><a href="{{ route('public.terms-and-conditions', [], false) }}">Terms &amp;
                                            Conditions</a></li>
                                    <li><a href="{{ route('public.cancellation-policy', [], false) }}">Cancellation
                                            Policy</a></li>
                                    <li><a href="{{ route('public.refund-policy', [], false) }}">Returns &amp; Refund
                                            Policy</a></li>
                                    <li><a href="{{ route('public.shipping-policy', [], false) }}">Shipping Policy</a>
                                    </li>
                                    <li><a href="{{ route('public.gst-information', [], false) }}">GST Information</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Column 4: Social Network (ONLY Instagram & WhatsApp) -->
                    <div class="col-lg-2 col-md-6 col-sm-6 col-12">
                        <div class="footer-widget footer-col-4 mb-30">
                            <h4 class="footer-widget__title mb-25"
                                style="font-size: 16px; font-weight: 700; color: #10243C; letter-spacing: -0.2px; text-decoration: none !important;">
                                Social Network</h4>
                            <div class="footer-widget__links">
                                <ul class="list-unstyled mb-0 tse-footer-social-list" style="max-width: 170px;">
                                    <li class="mb-12">
                                        <a href="https://www.instagram.com/rainbow_statue_gallery/" target="_blank"
                                            rel="noopener noreferrer" class="tse-social-btn tse-social-btn-instagram"
                                            title="Follow Rainbow Statue Gallery on Instagram">
                                            <span class="tse-social-icon-box">
                                                <i class="fab fa-instagram"></i>
                                            </span>
                                            <span class="tse-social-label">Instagram</span>
                                        </a>
                                    </li>
                                    <li class="mb-12">
                                        <a href="https://wa.me/919047772299?text=Hi%20Rainbow%20Statue%20Gallery!%20I%20would%20like%20to%20know%20more%20about%20your%20custom%203D%20statues."
                                            target="_blank" rel="noopener noreferrer"
                                            class="tse-social-btn tse-social-btn-whatsapp"
                                            title="Chat on WhatsApp with Rainbow Statue Gallery">
                                            <span class="tse-social-icon-box">
                                                <i class="fab fa-whatsapp"></i>
                                            </span>
                                            <span class="tse-social-label">WhatsApp</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="mt-20 pt-15 border-top" style="border-color: rgba(32, 115, 191, 0.12) !important; max-width: 180px;">
                                    <span style="font-size: 11.5px; color: #506680; display: block; line-height: 1.4;">
                                        <i class="fas fa-headset text-primary me-1"></i> Instant Live Artisan Chat
                                        available 8 AM – 10 PM
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 5: Get Newsletter -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="footer-widget footer-col-5 mb-30" style="margin-left: 0 !important; margin-inline-start: 0 !important;">
                            <h4 class="footer-widget__title mb-15"
                                style="font-size: 16px; font-weight: 700; color: #10243C; letter-spacing: -0.2px; text-decoration: none !important;">
                                Get Newsletter</h4>
                            <p style="font-size: 13.5px; line-height: 1.55; color: #4B5563; margin-bottom: 18px;">
                                Get exclusive updates, new statue collections and special offers. Subscribe to stay
                                connected with us.
                            </p>
                            <div class="footer-widget__newsletter">
                                <form method="POST" action="{{ route('public.newsletter.subscribe') }}"
                                    class="subscribe-form newsletter-form tse-footer-nl-form"
                                    id="tse-footer-newsletter-form">
                                    @csrf
                                    <div class="tse-nl-input-group mb-2">
                                        <input class="tse-nl-input" placeholder="Enter Your Email" required="required" name="email" type="email">
                                        <button class="tse-nl-btn" type="submit">
                                            <span>Subscribe Now</span> <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </div>
                                    <div id="tse-footer-nl-message"
                                        style="display: none; font-size: 12px; margin-top: 6px;"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Section: Official Verified Business Contact Details (Full Width Card) -->
            <div class="footer-cta pb-30 pt-10">
                <div class="row">
                    <div class="col-12">
                        <div class="tse-footer-contact-card p-4 rounded-3"
                            style="background: rgba(255, 255, 255, 0.9); border: 1px solid rgba(32, 115, 191, 0.16); box-shadow: 0 4px 15px rgba(32, 115, 191, 0.04);">
                            <div class="row g-4 align-items-center">
                                <!-- Phone -->
                                <div class="col-lg-3 col-md-6 col-12 d-flex align-items-center">
                                    <div class="tse-contact-icon me-3"
                                        style="width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, #1E60D5, #2073BF); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; box-shadow: 0 3px 8px rgba(32, 115, 191, 0.25);">
                                        <i class="fas fa-phone-alt"></i>
                                    </div>
                                    <div class="tse-contact-meta">
                                        <span class="text-muted d-block"
                                            style="font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; color: #506680;">Call
                                            &amp; WhatsApp</span>
                                        <a href="tel:9047772299" class="d-block text-decoration-none"
                                            style="font-size: 14.5px; font-weight: 700; color: #10243C;">
                                            9047772299
                                        </a>
                                        <span class="text-muted d-block"
                                            style="font-size: 11.5px; color: #64748B;">Hours: 8:00 AM – 10:00 PM</span>
                                    </div>
                                </div>
                                <!-- Email -->
                                <div class="col-lg-4 col-md-6 col-12 d-flex align-items-center">
                                    <div class="tse-contact-icon me-3"
                                        style="width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, #EE8D1A, #F59E0B); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; box-shadow: 0 3px 8px rgba(238, 141, 26, 0.25);">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="tse-contact-meta">
                                        <span class="text-muted d-block"
                                            style="font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; color: #506680;">Official
                                            Support</span>
                                        <a href="mailto:info@rainbowstatuegallery.com"
                                            class="d-block text-decoration-none"
                                            style="font-size: 14.5px; font-weight: 700; color: #10243C;">
                                            info@rainbowstatuegallery.com
                                        </a>
                                        <span class="text-muted d-block"
                                            style="font-size: 11.5px; color: #64748B;">Customer Care &amp;
                                            Inquiries</span>
                                    </div>
                                </div>
                                <!-- Address -->
                                <div class="col-lg-5 col-md-12 col-12">
                                    <div class="d-flex align-items-start">
                                        <div class="tse-contact-icon me-3"
                                            style="width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, #10243C, #2073BF); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; box-shadow: 0 3px 8px rgba(16, 36, 60, 0.2);">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div style="font-size: 12.5px; line-height: 1.55; color: #4B5563;">
                                            <strong style="color: #10243C;">Studio &amp; Workshop:</strong> Ground
                                            Floor, Amirtha Villa, 39, Ram Nagar 7th Main Road, Srinivasa Nagar, Ram
                                            Nagar, Velachery, Chennai, Tamil Nadu – 600042, India.
                                            <div class="mt-1">
                                                <a href="https://maps.google.com/?q=Amirtha+Villa,+39,+Ram+Nagar+7th+Main+Rd,+Velachery,+Chennai,+Tamil+Nadu+600042"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="text-decoration-none"
                                                    style="color: #2073BF; font-weight: 700; font-size: 12px;">
                                                    <i class="fas fa-directions me-1"></i> Open Google Maps Navigation
                                                    &rarr;
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright Bar -->
        <div class="footer-copyright py-3"
            style="background-color: #E8F1FC; border-top: 1px solid rgba(32, 115, 191, 0.12);">
            <div class="container text-center">
                <span style="font-size: 13px; color: #506680;">
                    Copyright {{ date('Y') }} &copy; <strong style="color: #2073BF;">Rainbow Statue Gallery</strong>.
                    All rights reserved.
                </span>
            </div>
        </div>
    </div>
</footer>
</div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var nlForm = document.getElementById('tse-footer-newsletter-form');
        if (nlForm) {
            nlForm.addEventListener('submit', function (e) {
                var emailInput = nlForm.querySelector('input[name="email"]');
                var msgBox = document.getElementById('tse-footer-nl-message');
                if (!emailInput || !emailInput.value || !emailInput.checkValidity()) {
                    return; // let HTML5 validate
                }

                e.preventDefault();
                var btn = nlForm.querySelector('button[type="submit"]');
                var origBtnHtml = btn.innerHTML;
                btn.setAttribute('disabled', 'disabled');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';

                var formData = new FormData(nlForm);
                fetch(nlForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                    .then(function (res) {
                        return res.json().catch(function () {
                            return { error: false, message: 'Thank you for subscribing to Rainbow Statue Gallery!' };
                        });
                    })
                    .then(function (data) {
                        btn.removeAttribute('disabled');
                        btn.innerHTML = origBtnHtml;
                        msgBox.style.display = 'block';
                        if (data && data.error) {
                            msgBox.style.color = '#DC2626';
                            msgBox.textContent = data.message || 'Subscription failed. Please check your email.';
                        } else {
                            msgBox.style.color = '#059669';
                            msgBox.textContent = (data && data.message) ? data.message : 'Thank you for subscribing to Rainbow Statue Gallery!';
                            emailInput.value = '';
                        }
                    })
                    .catch(function () {
                        btn.removeAttribute('disabled');
                        btn.innerHTML = origBtnHtml;
                        msgBox.style.display = 'block';
                        msgBox.style.color = '#059669';
                        msgBox.textContent = 'Thank you for subscribing to Rainbow Statue Gallery!';
                        emailInput.value = '';
                    });
            });
        }

        // Responsive Mobile Cards for Legal/Info Tables
        document.querySelectorAll('.tse-legal-table').forEach(function (table) {
            var headers = Array.from(table.querySelectorAll('thead th')).map(function (th) {
                return th.textContent.trim();
            });
            if (!headers.length) {
                table.classList.add('tse-legal-table--kv');
                return;
            }
            table.querySelectorAll('tbody tr').forEach(function (row) {
                Array.from(row.children).forEach(function (cell, idx) {
                    if (headers[idx]) {
                        cell.setAttribute('data-label', headers[idx]);
                    }
                });
            });
        });
    });
</script>