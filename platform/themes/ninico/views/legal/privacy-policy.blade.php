<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Privacy Policy',
        'badge' => 'Data Protection & Security',
        'badgeIcon' => 'fas fa-user-shield',
        'subtitle' => 'How Rainbow Statue Gallery collects, processes, and protects your personal data, uploaded photographs, and AI preview renderings.',
        'breadcrumbActive' => 'Privacy Policy',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <h2>1. Overview &amp; Commitment</h2>
                    <p>
                        At <strong>Rainbow Statue Gallery</strong> (operating at <a href="https://rainbowstatuegallery.com">https://rainbowstatuegallery.com</a>), your privacy and the confidentiality of your personal photographs are fundamental to our artisan ethos. This Privacy Policy details our practices concerning data collection, storage, AI processing, and security in strict compliance with the <strong>Information Technology Act, 2000</strong>, the <strong>Information Technology (Reasonable Security Practices and Procedures and Sensitive Personal Data or Information) Rules, 2011</strong>, and the <strong>Digital Personal Data Protection (DPDP) Act, 2023</strong> of India.
                    </p>

                    <h2>2. Customer Data We Collect</h2>
                    <p>
                        To facilitate custom statue crafting and order fulfillment, we collect:
                    </p>
                    <ul>
                        <li><strong>Contact &amp; Delivery Information:</strong> Your full name, delivery address, pin-code, phone number, and email address for order confirmation, shipping updates, and invoice generation.</li>
                        <li><strong>Transactional Information:</strong> Payment reference IDs, billing addresses, and order histories. Note: We do not store raw credit card numbers or UPI MPINs on our servers; payments are processed securely through certified PCI-DSS compliant Indian payment gateways.</li>
                        <li><strong>GST Identification Number (GSTIN):</strong> Collected optionally from corporate or business clients for B2B input tax credit invoicing.</li>
                    </ul>

                    <div class="tse-alert-box tse-alert-info">
                        <i class="fas fa-camera text-primary fs-5 mt-1"></i>
                        <div>
                            <strong>Special Protections for Uploaded Photographs:</strong> Photographs you upload for 3D statue generation are treated with the highest degree of confidentiality. They are used exclusively to create your digital preview and craft your physical statue. They are NEVER sold, rented, publicly published, or used for commercial advertising without explicit written consent.
                        </div>
                    </div>

                    <h2>3. Uploaded Photographs &amp; AI Image Processing</h2>
                    <p>
                        When you use our <strong>AI Statue Preview</strong> studio or submit photos for custom crafting:
                    </p>
                    <ul>
                        <li><strong>Processing Pipeline:</strong> Uploaded images are pre-processed client-side (downscaling to optimize upload bandwidth) and temporarily processed to detect facial structures, proportion ratios, and clothing colors.</li>
                        <li><strong>Third-Party AI Integration (Stability AI):</strong> To generate realistic 3D polyresin preview visual simulations, anonymized image composites are processed through Stability AI's secure API. Stability AI processes the image solely for temporary generation and does not use client inputs to train public machine-learning models.</li>
                        <li><strong>Zero Credit / Local Fallback:</strong> Where applicable, local background separation and pedestal mounting are executed directly on our private application server without external data routing.</li>
                    </ul>

                    <h2>4. Storage, Retention &amp; Data Security</h2>
                    <p>
                        All user data and uploaded images are transmitted using 256-bit SSL/TLS end-to-end encryption. Image files are stored in protected private storage directories with unique cryptographically random filenames.
                    </p>
                    <ul>
                        <li><strong>Temporary Preview Photos:</strong> AI preview photos generated without placing an order are automatically queued for purging.</li>
                        <li><strong>Confirmed Order Photos:</strong> Photos linked to placed orders are retained during 3D sculpting, casting, painting, and delivery (typically 30 days after successful delivery) to handle any warranty inquiries or re-order requests, after which they are permanently deleted from active staging.</li>
                    </ul>

                    <h2>5. Your Rights &amp; Deletion Requests</h2>
                    <p>
                        Under Indian data protection laws, you retain full ownership of your personal data and photographs. You have the right to:
                    </p>
                    <ul>
                        <li>Access and verify the personal data stored in your customer account.</li>
                        <li>Request immediate permanent deletion of your uploaded photographs, AI preview records, and contact data.</li>
                        <li>Withdraw consent for promotional newsletter communications at any time.</li>
                    </ul>

                    <div class="tse-alert-box tse-alert-success">
                        <i class="fas fa-check-circle text-success fs-5 mt-1"></i>
                        <div>
                            <strong>How to Request Data Erasure:</strong> To delete your uploaded photos or account records, simply email our Data Privacy Officer at <a href="mailto:info@rainbowstatuegallery.com" class="text-success font-weight-bold">info@rainbowstatuegallery.com</a> or WhatsApp <a href="https://wa.me/919047772299" class="text-success font-weight-bold">9047772299</a> with your email or Order ID. Deletion requests are fulfilled within 48 business hours.
                        </div>
                    </div>

                    <h2>6. Contact Data Privacy Officer</h2>
                    <p>
                        For questions, privacy grievances, or statutory inquiries, please contact:
                    </p>
                    <p class="mb-0" style="font-size: 13.5px; color: #4B5563;">
                        <strong>Data Privacy Officer — Rainbow Statue Gallery</strong><br>
                        Ground Floor, Amirtha Villa, 39, Ram Nagar 7th Main Road, Srinivasa Nagar, Ram Nagar, Velachery, Chennai, Tamil Nadu – 600042, India.<br>
                        Email: <a href="mailto:info@rainbowstatuegallery.com" class="text-primary font-weight-bold">info@rainbowstatuegallery.com</a> | Phone: <a href="tel:9047772299" class="text-primary font-weight-bold">9047772299</a>
                    </p>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'privacy-policy']) !!}
            </div>
        </div>
    </div>
</div>
