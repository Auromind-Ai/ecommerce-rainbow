<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Cookie Policy',
        'badge' => 'Browsing & Preferences',
        'badgeIcon' => 'fas fa-cookie-bite',
        'subtitle' => 'How Rainbow Statue Gallery uses essential, functional, and analytics cookies to optimize your browsing experience.',
        'breadcrumbActive' => 'Cookie Policy',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <h2>1. What Are Cookies?</h2>
                    <p>
                        Cookies are small alphanumeric text files stored on your computer, tablet, or smartphone when you visit <a href="https://rainbowstatuegallery.com">https://rainbowstatuegallery.com</a>. They enable our web server to remember your device, shopping cart items, and user preferences between pages and return visits.
                    </p>

                    <h2>2. Categories of Cookies We Use</h2>
                    <table class="tse-legal-table">
                        <thead>
                            <tr>
                                <th>Cookie Category</th>
                                <th>Purpose</th>
                                <th>Essential?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Essential / Session Cookies</strong></td>
                                <td>Maintains your shopping cart, login session, and CSRF security tokens across pages.</td>
                                <td><span class="text-success font-weight-bold">Yes (Strictly Required)</span></td>
                            </tr>
                            <tr>
                                <td><strong>Functional Cookies</strong></td>
                                <td>Remembers your selected statue style, display currency, and client-side AI preview preferences.</td>
                                <td>Recommended</td>
                            </tr>
                            <tr>
                                <td><strong>Performance &amp; Analytics</strong></td>
                                <td>Collects anonymous, aggregated statistics on page views, load times, and broken links to improve website speed.</td>
                                <td>Optional</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="tse-alert-box tse-alert-info">
                        <i class="fas fa-shield-alt text-primary fs-5 mt-1"></i>
                        <div>
                            <strong>No Third-Party Ad Trackers:</strong> We do not deploy invasive third-party ad retargeting trackers or sell your browsing history to third-party data brokers.
                        </div>
                    </div>

                    <h2>3. How to Manage or Disable Cookies</h2>
                    <p>
                        You can manage or disable cookies at any time through your browser settings (Chrome, Safari, Firefox, Edge). Please note that disabling essential cookies may impact ecommerce functionality such as adding items to cart or completing checkout.
                    </p>

                    <div class="mt-4 pt-3 border-top">
                        <p style="font-size: 13.5px; color: #6B7280;">
                            For questions regarding our cookie practices, please contact us at <a href="mailto:info@rainbowstatuegallery.com" class="text-primary font-weight-bold">info@rainbowstatuegallery.com</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'cookie-policy']) !!}
            </div>
        </div>
    </div>
</div>
