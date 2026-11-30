<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Delivery Information',
        'badge' => 'Doorstep Delivery Protocol',
        'badgeIcon' => 'fas fa-box-open',
        'subtitle' => 'Step-by-step dispatch workflow, safe unboxing guidelines, delivery attempts, and parcel security.',
        'breadcrumbActive' => 'Delivery Information',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <div class="tse-legal-card">
                    <h2>1. The Journey to Your Doorstep</h2>
                    <p>
                        At <strong>Rainbow Statue Gallery</strong>, we understand how eagerly you await your custom 3D keepsake. Here is how your statue journeys from our Chennai studio to your hands:
                    </p>

                    <div class="row g-3 my-3">
                        <div class="col-md-4 col-12 text-center">
                            <div class="p-3 rounded-3 border h-100" style="background: #F4F8FC; border-color: #D8E6F5 !important;">
                                <div style="width: 44px; height: 44px; border-radius: 50%; background: #2073BF; color: #fff; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-weight: 700;">1</div>
                                <h5 style="font-size: 15px; font-weight: 700; color: #1E1B4B;">Curing &amp; Quality Check</h5>
                                <p class="mb-0" style="font-size: 12.5px; color: #6B7280;">High-density polyresin cured, hand-painted details inspected, and pedestal base securely affixed.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 text-center">
                            <div class="p-3 rounded-3 border h-100" style="background: #F4F8FC; border-color: #D8E6F5 !important;">
                                <div style="width: 44px; height: 44px; border-radius: 50%; background: #2073BF; color: #fff; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-weight: 700;">2</div>
                                <h5 style="font-size: 15px; font-weight: 700; color: #1E1B4B;">Shockproof Packaging</h5>
                                <p class="mb-0" style="font-size: 12.5px; color: #6B7280;">Custom molded EPS foam encasement, moisture silica packets, and double-corrugated outer box.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 text-center">
                            <div class="p-3 rounded-3 border h-100" style="background: #F4F8FC; border-color: #D8E6F5 !important;">
                                <div style="width: 44px; height: 44px; border-radius: 50%; background: #2073BF; color: #fff; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-weight: 700;">3</div>
                                <h5 style="font-size: 15px; font-weight: 700; color: #1E1B4B;">Courier Dispatch</h5>
                                <p class="mb-0" style="font-size: 12.5px; color: #6B7280;">Handed over to BlueDart, DTDC, or Delhivery with tracking numbers sent via SMS &amp; WhatsApp.</p>
                            </div>
                        </div>
                    </div>

                    <h2>2. Delivery Attempts &amp; Verification</h2>
                    <ul>
                        <li><strong>Delivery Attempts:</strong> Our courier partners will make up to <strong>3 delivery attempts</strong> before returning a parcel.</li>
                        <li><strong>OTP Verification:</strong> For high-value custom statues, courier delivery agents may request an SMS OTP to confirm safe receipt at your address.</li>
                        <li><strong>Address Changes:</strong> If you need to update your delivery address, please notify our team within 24 hours of order placement. Once dispatched, rerouting may cause a 24–48 hour delay.</li>
                    </ul>

                    <h2>3. Safe Unboxing Guidelines</h2>
                    <p>
                        To ensure your statue remains pristine when unwrapping:
                    </p>
                    <ol>
                        <li>Place the box on a flat, stable table before cutting the outer security tape.</li>
                        <li>Record a continuous video while opening the packaging (helpful in the rare event of transit damage).</li>
                        <li>Lift the statue gently by grasping the <strong>solid mahogany wooden pedestal base</strong>—never pull or lift by the delicate neck, hair, or limbs of the figurine.</li>
                        <li>Remove the soft protective sleeve and display your personalized keepsake proudly!</li>
                    </ol>

                    <div class="tse-alert-box tse-alert-info">
                        <i class="fas fa-search-location text-primary fs-5 mt-1"></i>
                        <div>
                            <strong>Need live updates on your parcel?</strong> Use our dedicated <a href="{{ route('public.track-order', [], false) }}" class="text-primary font-weight-bold">Order Tracking Tool</a> with your Order ID and phone number.
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <p style="font-size: 13.5px; color: #6B7280;">
                            Have a specific delivery instruction or landmark note? Contact our delivery desk at <a href="tel:9047772299" class="text-primary font-weight-bold">9047772299</a> or email <a href="mailto:info@rainbowstatuegallery.com" class="text-primary font-weight-bold">info@rainbowstatuegallery.com</a>.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'delivery-information']) !!}
            </div>
        </div>
    </div>
</div>
