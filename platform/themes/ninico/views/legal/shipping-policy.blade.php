<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Shipping Policy',
        'badge' => 'Pan-India Transit & Logistics',
        'badgeIcon' => 'fas fa-shipping-fast',
        'subtitle' => 'Comprehensive information on custom statue crafting times, multi-layer break-free packaging, courier partners, and tracking.',
        'breadcrumbActive' => 'Shipping Policy',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <h2>1. Pan-India Delivery Coverage</h2>
                    <p>
                        <strong>Rainbow Statue Gallery</strong> proudly ships across <strong>19,000+ pin-codes</strong> covering all 28 states and 8 Union Territories in India. We partner with Tier-1 logistics networks—including <strong>BlueDart, DTDC, Delhivery, and India Post Speed Post</strong>—to ensure safe, timely doorstep deliveries.
                    </p>

                    <h2>2. Production &amp; Crafting Timeline</h2>
                    <p>
                        Unlike mass-manufactured molded plastic products, every custom 3D statue undergoes a dedicated artistic journey:
                    </p>
                    <table class="tse-legal-table">
                        <thead>
                            <tr>
                                <th>Artisan Phase</th>
                                <th>Estimated Duration</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>1. Digital 3D Sculpting</strong></td>
                                <td>24 – 48 Hours</td>
                                <td>Converting 2D photograph to high-detail 3D CAD mesh capturing exact facial proportions.</td>
                            </tr>
                            <tr>
                                <td><strong>2. Precision Casting &amp; Curing</strong></td>
                                <td>24 – 36 Hours</td>
                                <td>High-density polyresin casting and temperature-controlled curing for shatter resistance.</td>
                            </tr>
                            <tr>
                                <td><strong>3. Master Artisan Hand-Painting</strong></td>
                                <td>24 – 48 Hours</td>
                                <td>Detailed micro-painting of skin tones, eyes, attire, jewelry, and applying protective clear coats.</td>
                            </tr>
                            <tr>
                                <td><strong>4. Pedestal Mounting &amp; Inspection</strong></td>
                                <td>12 Hours</td>
                                <td>Mounting on solid mahogany wood pedestal, attaching custom inscriptions, and final quality check.</td>
                            </tr>
                            <tr>
                                <td><strong>Total Workshop Time</strong></td>
                                <td><strong>3 to 6 Business Days</strong></td>
                                <td>Crafting completion before dispatch.</td>
                            </tr>
                        </tbody>
                    </table>

                    <h2>3. Estimated Transit Times by Region</h2>
                    <p>
                        Once dispatched from our Chennai studio:
                    </p>
                    <ul>
                        <li><strong>Tamil Nadu &amp; South India Metro Hubs</strong> (Chennai, Bengaluru, Hyderabad, Kochi): <strong>1 to 3 Business Days</strong></li>
                        <li><strong>Other Major Indian Metro Cities</strong> (Mumbai, Delhi-NCR, Kolkata, Pune, Ahmedabad): <strong>3 to 5 Business Days</strong></li>
                        <li><strong>Tier-2 &amp; Tier-3 Cities &amp; Rest of India:</strong> <strong>4 to 7 Business Days</strong></li>
                        <li><strong>North-East &amp; Remote Island Territories:</strong> <strong>6 to 9 Business Days</strong></li>
                    </ul>

                    <div class="tse-alert-box tse-alert-success">
                        <i class="fas fa-box-check text-success fs-5 mt-1"></i>
                        <div>
                            <strong>Break-Free Shockproof Packaging Standard:</strong> Every statue is nestled in custom high-density laser-cut EPS foam engineered specifically for the statue's exact contour, encased in double-walled reinforced corrugated boxes, and marked with fragile indicators. We guarantee safe arrival.
                        </div>
                    </div>

                    <h2>4. Real-Time Tracking &amp; Notifications</h2>
                    <p>
                        As soon as your package is scanned by our courier partner:
                    </p>
                    <ul>
                        <li>You will receive an automated <strong>SMS, WhatsApp, and Email notification</strong> containing the courier name (e.g. BlueDart) and real-time tracking Air Waybill (AWB) number.</li>
                        <li>You can also track your package anytime directly on our <a href="{{ route('public.track-order', [], false) }}" class="text-primary font-weight-bold">Order Tracking Page</a>.</li>
                    </ul>

                    <h2>5. Shipping Charges</h2>
                    <ul>
                        <li><strong>Standard Pan-India Shipping:</strong> Free for orders above ₹1,999; nominal ₹99 flat rate for smaller accessory orders.</li>
                        <li><strong>Express Priority Air Dispatch:</strong> Available on request for urgent birthdays or anniversaries; contact our support desk via WhatsApp.</li>
                    </ul>

                    <div class="mt-4 pt-3 border-top">
                        <p style="font-size: 13.5px; color: #6B7280;">
                            Have an upcoming anniversary or deadline? Consult our dispatch coordinator on WhatsApp at <a href="https://wa.me/919047772299" class="text-primary font-weight-bold">9047772299</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'shipping-policy']) !!}
            </div>
        </div>
    </div>
</div>
