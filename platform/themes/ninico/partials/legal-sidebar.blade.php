@props([
    'active' => '',
])

<div class="tse-sidebar-card sticky-top-sidebar">
    <div class="tse-sidebar-title">
        <i class="fas fa-compass text-primary"></i>
        <span>Help &amp; Legal Center</span>
    </div>
    <ul class="tse-sidebar-nav">
        <li>
            <a href="{{ route('public.about-us', [], false) }}" class="{{ $active === 'about-us' ? 'active' : '' }}">
                <span><i class="fas fa-info-circle me-2 text-muted"></i> About Us</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.custom-order-guidelines', [], false) }}" class="{{ $active === 'custom-order-guidelines' ? 'active' : '' }}">
                <span><i class="fas fa-palette me-2 text-muted"></i> Custom Order Guide</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.ai-preview', [], false) }}" class="{{ $active === 'ai-preview' ? 'active' : '' }}">
                <span><i class="fas fa-wand-magic-sparkles me-2 text-primary"></i> AI Statue Preview</span>
                <span class="badge bg-primary" style="font-size: 9px;">FREE</span>
            </a>
        </li>
        <li>
            <a href="{{ route('public.gst-information', [], false) }}" class="{{ $active === 'gst-information' ? 'active' : '' }}">
                <span><i class="fas fa-file-invoice-dollar me-2 text-muted"></i> GST &amp; Business Info</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.shipping-policy', [], false) }}" class="{{ $active === 'shipping-policy' ? 'active' : '' }}">
                <span><i class="fas fa-shipping-fast me-2 text-muted"></i> Shipping Policy</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.delivery-information', [], false) }}" class="{{ $active === 'delivery-information' ? 'active' : '' }}">
                <span><i class="fas fa-box-open me-2 text-muted"></i> Delivery Information</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.refund-policy', [], false) }}" class="{{ $active === 'refund-policy' ? 'active' : '' }}">
                <span><i class="fas fa-undo-alt me-2 text-muted"></i> Refund Policy</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.return-policy', [], false) }}" class="{{ $active === 'return-policy' ? 'active' : '' }}">
                <span><i class="fas fa-exchange-alt me-2 text-muted"></i> Return Policy</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.cancellation-policy', [], false) }}" class="{{ $active === 'cancellation-policy' ? 'active' : '' }}">
                <span><i class="fas fa-ban me-2 text-muted"></i> Cancellation Policy</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.terms-and-conditions', [], false) }}" class="{{ $active === 'terms-and-conditions' ? 'active' : '' }}">
                <span><i class="fas fa-gavel me-2 text-muted"></i> Terms &amp; Conditions</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.privacy-policy', [], false) }}" class="{{ $active === 'privacy-policy' ? 'active' : '' }}">
                <span><i class="fas fa-user-shield me-2 text-muted"></i> Privacy Policy</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.cookie-policy', [], false) }}" class="{{ $active === 'cookie-policy' ? 'active' : '' }}">
                <span><i class="fas fa-cookie-bite me-2 text-muted"></i> Cookie Policy</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.disclaimer', [], false) }}" class="{{ $active === 'disclaimer' ? 'active' : '' }}">
                <span><i class="fas fa-exclamation-triangle me-2 text-muted"></i> Disclaimer</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.faq', [], false) }}" class="{{ $active === 'faq' ? 'active' : '' }}">
                <span><i class="fas fa-question-circle me-2 text-muted"></i> FAQs</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.track-order', [], false) }}" class="{{ $active === 'track-order' ? 'active' : '' }}">
                <span><i class="fas fa-search-location me-2 text-muted"></i> Order Tracking</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
        <li>
            <a href="{{ route('public.contact-us', [], false) }}" class="{{ $active === 'contact-us' ? 'active' : '' }}">
                <span><i class="fas fa-headset me-2 text-muted"></i> Contact Us</span>
                <i class="fas fa-chevron-right text-muted" style="font-size: 11px;"></i>
            </a>
        </li>
    </ul>

    <!-- Verified Business Summary Card -->
    <div class="tse-business-verification mt-4 pt-3 border-top" style="border-color: rgba(32, 115, 191, 0.12) !important;">
        <h6 class="tse-business-verification-title" style="font-size: 12.5px; font-weight: 700; color: #1E1B4B; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
            <i class="fas fa-certificate text-warning me-1"></i> Business Verification
        </h6>
        <div class="tse-business-verification-details" style="font-size: 13px; color: #4B5563; line-height: 1.55;">
            <p class="mb-1"><strong>Brand:</strong> Rainbow Statue Gallery</p>
            <p class="mb-1"><strong>GSTIN:</strong> <code>33AYPPP2982H5ZU</code></p>
            <p class="mb-1"><strong>Phone:</strong> <a href="tel:9047772299" class="text-primary text-decoration-none font-weight-bold">9047772299</a></p>
            <p class="mb-1"><strong>Email:</strong> <a href="mailto:info@rainbowstatuegallery.com" class="text-primary text-decoration-none">info@rainbowstatuegallery.com</a></p>
            <p class="mb-1"><strong>Hours:</strong> 8:00 AM – 10:00 PM</p>
            <p class="mb-2"><strong>Location:</strong> Ground Floor, Amirtha Villa, 39, Ram Nagar 7th Main Road, Velachery, Chennai – 600042</p>
        </div>
        <a href="https://wa.me/919047772299?text={{ urlencode('Hi Rainbow Statue Gallery! I would like to know more about your custom 3D statues.') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100 py-2 d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; font-size: 12.5px; font-weight: 600;">
            <i class="fab fa-whatsapp" style="font-size: 15px;"></i> Chat on WhatsApp
        </a>
    </div>
</div>
