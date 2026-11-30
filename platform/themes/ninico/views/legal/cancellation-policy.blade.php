<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Cancellation Policy',
        'badge' => 'Order Stages & Cancellations',
        'badgeIcon' => 'fas fa-ban',
        'subtitle' => 'Detailed cancellation terms before digital sculpting, during CAD modeling, and after physical polyresin casting commences.',
        'breadcrumbActive' => 'Cancellation Policy',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <h2>1. Manufacturing Stages &amp; Cancellation Windows</h2>
                    <p>
                        Custom 3D statues involve intensive labor, high-resolution CAD digital sculpting, raw polyresin materials, and dedicated artisan hours. Therefore, cancellation options depend strictly on the production stage of your order at the time of your request:
                    </p>

                    <table class="tse-legal-table">
                        <thead>
                            <tr>
                                <th>Production Stage</th>
                                <th>Cancellation Window</th>
                                <th>Refund Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Stage 1: Pre-Production</strong><br><small class="text-muted">Order received, photo queue, before 3D sculpting starts</small></td>
                                <td>Within <strong>6 hours</strong> of order placement</td>
                                <td><strong class="text-success">100% Full Refund</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Stage 2: Digital 3D Modeling</strong><br><small class="text-muted">3D CAD model being sculpted by 3D artist</small></td>
                                <td>Between 6 to 24 hours of order placement</td>
                                <td><strong>Refund minus ₹499</strong><br><small class="text-muted">Deduction covers digital 3D artist sculpting time</small></td>
                            </tr>
                            <tr>
                                <td><strong>Stage 3: Physical Fabrication &amp; Casting</strong><br><small class="text-muted">Polyresin casting, curing, and hand-painting started</small></td>
                                <td>After 24 hours or physical casting commencement</td>
                                <td><span class="text-danger font-weight-bold">Non-Cancellable</span><br><small class="text-muted">Physical materials &amp; custom likeness already committed</small></td>
                            </tr>
                            <tr>
                                <td><strong>Stage 4: Dispatched</strong><br><small class="text-muted">Order handed over to courier</small></td>
                                <td>In transit</td>
                                <td><span class="text-danger font-weight-bold">Non-Cancellable</span></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="tse-alert-box tse-alert-info">
                        <i class="fas fa-info-circle text-primary fs-5 mt-1"></i>
                        <div>
                            <strong>Need to change photos or add instructions?</strong> If you want to replace your uploaded photo with a higher quality photo or change the base inscription before physical fabrication, please contact us on WhatsApp immediately! Photo changes within the initial 12 hours are accommodated free of charge.
                        </div>
                    </div>

                    <h2>2. How to Request Cancellation</h2>
                    <p>
                        To cancel an eligible order:
                    </p>
                    <ol>
                        <li>Immediately WhatsApp our order desk at <a href="https://wa.me/919047772299?text={{ urlencode('URGENT: I would like to cancel my order: ') }}" class="text-primary font-weight-bold">9047772299</a> or email <a href="mailto:info@rainbowstatuegallery.com" class="text-primary font-weight-bold">info@rainbowstatuegallery.com</a>.</li>
                        <li>Provide your <strong>Order Number</strong> and reason for cancellation.</li>
                        <li>Our order manager will halt the production line immediately and confirm the cancellation status within 2 hours.</li>
                    </ol>

                    <div class="mt-4 pt-3 border-top">
                        <p style="font-size: 13.5px; color: #6B7280;">
                            Have an urgent request? Call us directly at <a href="tel:9047772299" class="text-primary font-weight-bold">9047772299</a> (8:00 AM – 10:00 PM).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'cancellation-policy']) !!}
            </div>
        </div>
    </div>
</div>
