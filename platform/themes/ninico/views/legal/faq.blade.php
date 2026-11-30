<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Frequently Asked Questions',
        'badge' => 'Help & Guidance',
        'badgeIcon' => 'fas fa-question-circle',
        'subtitle' => 'Answers to popular questions about AI Statue Previews, photo uploads, polyresin craftsmanship, pricing, and Pan-India delivery.',
        'breadcrumbActive' => 'FAQs',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <!-- Category 1: AI Preview & Photos -->
                    <h2 class="d-flex align-items-center gap-2">
                        <i class="fas fa-wand-magic-sparkles text-primary fs-5"></i>
                        <span>1. AI Statue Preview &amp; Photo Uploads</span>
                    </h2>

                    <div class="tse-faq-item active">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>Is the AI Statue Preview 100% free to use?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Yes! Our online <a href="{{ route('public.ai-preview', [], false) }}" class="text-primary font-weight-bold">AI 3D Statue Preview Studio</a> is 100% free. You can upload your photograph, choose between Classic Polyresin and Premium Bronze styles, and preview your 3D miniature bust on a polished pedestal with zero cost and no commitment required.
                        </div>
                    </div>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>What kind of photo gives the best 3D statue result?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            A clear, well-lit front-facing portrait or couple photo taken at eye level works best. Avoid heavy beauty filters, dark shadows, blurred motion, or sunglasses so that our artisans can capture every authentic detail of your facial likeness.
                        </div>
                    </div>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>Are my uploaded photographs kept confidential?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Absolutely. We treat your personal photographs with utmost security. Your images are transmitted over 256-bit encrypted channels and used solely for generating your preview and crafting your statue. We never publish customer photos without explicit written authorization.
                        </div>
                    </div>

                    <!-- Category 2: Materials & Craftsmanship -->
                    <h2 class="d-flex align-items-center gap-2 mt-40">
                        <i class="fas fa-palette text-warning fs-5"></i>
                        <span>2. Materials &amp; Master Craftsmanship</span>
                    </h2>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>What materials are the physical statues made from?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Our statues are sculpted from high-density, shatter-resistant architectural polyresin and mounted on solid, hand-turned dark mahogany wooden display pedestals. For bronze collections, we utilize cold-cast metallic bronze composites with an authentic antique patina finish.
                        </div>
                    </div>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>Will the hand-painted colors fade over time?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            No. We apply industrial-grade UV-resistant and moisture-protective matte clear coatings that protect against color fading, indoor moisture, and dust, ensuring your keepsake lasts for a lifetime.
                        </div>
                    </div>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>Can I add custom engraved names or dates on the pedestal?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Yes! We offer customized engraved golden or brass plates on the front of the mahogany base. You can include names, anniversary dates, or heartfelt messages (e.g. "Together Forever • 24.11.2024").
                        </div>
                    </div>

                    <!-- Category 3: Pricing, Payments & GST -->
                    <h2 class="d-flex align-items-center gap-2 mt-40">
                        <i class="fas fa-file-invoice-dollar text-success fs-5"></i>
                        <span>3. Pricing, Payments &amp; GST</span>
                    </h2>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>How much does a custom 3D statue cost?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Custom 3D statue pricing starts from just <strong>₹999</strong> for single portrait busts, ranging up to ₹2,000–₹4,999 depending on height (6", 8", 10", 12"), number of persons (couple, family), and complex attire details.
                        </div>
                    </div>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>Is GST included, and can I get a tax invoice for my business?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Yes, all prices are transparent and comply with Indian GST under <strong>GSTIN: 33AYPPP2982H5ZU</strong>. Corporate customers can provide their company GSTIN during checkout to receive an official B2B tax invoice eligible for Input Tax Credit.
                        </div>
                    </div>

                    <!-- Category 4: Production & Delivery -->
                    <h2 class="d-flex align-items-center gap-2 mt-40">
                        <i class="fas fa-shipping-fast text-info fs-5"></i>
                        <span>4. Production &amp; Delivery</span>
                    </h2>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>How long does it take from order to delivery?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            Workshop craftsmanship takes <strong>3 to 6 business days</strong> (digital CAD sculpting, casting, curing, and hand-painting). Delivery takes an additional 2 to 4 days across South India / Metro cities, and 4 to 7 days for the rest of India.
                        </div>
                    </div>

                    <div class="tse-faq-item">
                        <div class="tse-faq-header" onclick="toggleFaq(this)">
                            <span>What happens if the statue breaks in courier transit?</span>
                            <i class="fas fa-chevron-down tse-faq-icon"></i>
                        </div>
                        <div class="tse-faq-body">
                            We use custom molded shockproof high-density foam packaging. In the rare event of transit damage, simply share an unboxing video with us within 48 hours, and we will sculpt and dispatch a <strong>100% free replacement</strong> immediately!
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <p style="font-size: 13.5px; color: #6B7280;">
                            Still have an unanswered question? Chat with our artisan directly on WhatsApp at <a href="https://wa.me/919047772299" class="text-primary font-weight-bold">9047772299</a> or email <a href="mailto:info@rainbowstatuegallery.com" class="text-primary font-weight-bold">info@rainbowstatuegallery.com</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'faq']) !!}
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFaq(el) {
        var item = el.closest('.tse-faq-item');
        if (item.classList.contains('active')) {
            item.classList.remove('active');
        } else {
            item.classList.add('active');
        }
    }
</script>
