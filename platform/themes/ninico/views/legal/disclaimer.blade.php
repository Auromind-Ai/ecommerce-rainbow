<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Product & AI Preview Disclaimer',
        'badge' => 'Artisan Disclaimers',
        'badgeIcon' => 'fas fa-exclamation-triangle',
        'subtitle' => 'Clarification on AI preview digital approximations, handmade artisan characteristics, and screen color variations.',
        'breadcrumbActive' => 'Disclaimer',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <h2>1. AI Statue Preview Digital Approximation</h2>
                    <p>
                        The <strong>AI 3D Statue Preview</strong> generator on <a href="https://rainbowstatuegallery.com/ai-preview">Rainbow Statue Gallery</a> is an advanced digital simulation tool created to help customers visualize how a two-dimensional photograph conceptually transforms into a three-dimensional bust statue on a display pedestal.
                    </p>
                    <div class="tse-alert-box tse-alert-warning">
                        <i class="fas fa-palette text-warning fs-5 mt-1"></i>
                        <div>
                            <strong>Digital Simulation vs Physical Handcrafting:</strong> The online preview is a computer-rendered digital visualization. The final delivered physical product is sculpted using precision 3D modeling, molded with shatter-resistant polyresin or antique bronze composites, mounted on genuine solid mahogany wood, and hand-finished with artisan pigments. While we strictly maintain true 1:1 facial likeness and costume colors, physical statues possess authentic tangible depth, matte finishes, and subtle artisan brush textures.
                        </div>
                    </div>

                    <h2>2. Handmade Artisan Variations</h2>
                    <p>
                        Every statue is individually crafted by experienced artisans. Slight natural variations are inherent to handmade artistry:
                    </p>
                    <ul>
                        <li><strong>Color Calibration:</strong> Differences between digital RGB displays (mobile phone screens, computer monitors) and real-world physical CMYK paint pigments may cause minor shade variations under differing indoor lighting.</li>
                        <li><strong>Natural Wood Pedestals:</strong> Real mahogany wooden bases display unique natural grain patterns, growth rings, and subtle wood luster, making every individual pedestal one-of-a-kind.</li>
                        <li><strong>Hand-Painted Micro-Details:</strong> Eyes, eyebrows, beard contours, and traditional embroidery patterns are painted by hand, yielding genuine human artisan warmth rather than flat industrial plastic uniformity.</li>
                    </ul>

                    <h2>3. Customer Photograph Quality Responsibility</h2>
                    <p>
                        The precision and fidelity of your 3D statue directly correlates with the clarity, lighting, and resolution of the photograph submitted. Customers are strongly encouraged to follow our <a href="{{ route('public.custom-order-guidelines', [], false) }}" class="text-primary font-weight-bold">Custom Order Guidelines</a>. We reserve the right to request alternative photos if a submitted file is too low-resolution, heavily filtered, or shadowed to sculpt accurately.
                    </p>

                    <h2>4. Religious &amp; Devotional Iconography</h2>
                    <p>
                        Our sacred sculptures and divine idols are created in accordance with traditional Indian iconographic proportions and reverent craftsmanship. They are intended for home altars, mandirs, cultural exhibitions, and respectful celebratory gifting.
                    </p>

                    <div class="mt-4 pt-3 border-top">
                        <p style="font-size: 13.5px; color: #6B7280;">
                            Have questions regarding materials or appearance? Speak directly with our master artisan on WhatsApp at <a href="https://wa.me/919047772299" class="text-primary font-weight-bold">9047772299</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'disclaimer']) !!}
            </div>
        </div>
    </div>
</div>
