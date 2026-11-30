<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Track Your Custom Statue Order',
        'badge' => 'Live Fulfillment Status',
        'badgeIcon' => 'fas fa-search-location',
        'subtitle' => 'Track real-time digital 3D sculpting, artisan hand-painting, curing, and Pan-India courier dispatch.',
        'breadcrumbActive' => 'Order Tracking',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <!-- Search Card -->
                <div class="tse-legal-card">
                    <h2>Track Your Order</h2>
                    <p style="font-size: 14px; color: #6B7280; margin-bottom: 24px;">
                        To check the crafting and shipping status of your statue, enter your Order Number (e.g. <code>#10001</code>) and the email or phone number provided during checkout.
                    </p>

                    <form method="GET" action="{{ route('public.track-order') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Order ID / Code <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 8px 0 0 8px;"><i class="fas fa-hashtag"></i></span>
                                    <input type="text" name="order_id" class="form-control border-start-0" required placeholder="e.g. 10001" value="{{ request('order_id') }}" style="height: 48px; border-radius: 0 8px 8px 0; border-color: #E2E8F0;">
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Email or Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 8px 0 0 8px;"><i class="fas fa-envelope"></i></span>
                                    <input type="text" name="identifier" class="form-control border-start-0" required placeholder="e.g. name@example.com or 9047772299" value="{{ request('identifier') }}" style="height: 48px; border-radius: 0 8px 8px 0; border-color: #E2E8F0;">
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn tse-btn-primary-gradient px-4 py-3 font-weight-bold" style="border-radius: 8px; font-size: 14.5px;">
                                    <i class="fas fa-search me-2"></i> Track Statue Fulfillment Status
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Order Result Section -->
                    @if(isset($order) && $order)
                        <div class="p-4 rounded-3 border mt-4" style="background: #F4F8FC; border-color: #D8E6F5 !important;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom" style="border-color: rgba(124, 58, 237, 0.15) !important;">
                                <div>
                                    <span class="badge bg-primary px-3 py-2" style="font-size: 12px; border-radius: 6px;">Order #{{ $order->code }}</span>
                                    <span class="text-muted ms-2" style="font-size: 13px;">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                                <div class="mt-sm-0 mt-2">
                                    <span class="badge {{ $order->status == 'completed' ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2" style="font-size: 12px; border-radius: 6px;">
                                        Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </div>
                            </div>

                            <!-- 5-Stage Visual Progress Bar -->
                            <h4 style="font-size: 15px; font-weight: 700; color: #1E1B4B; margin-bottom: 16px;">
                                <i class="fas fa-tasks text-primary me-2"></i> Custom Handcrafting &amp; Delivery Progress
                            </h4>
                            <div class="row g-2 text-center mb-4">
                                @php
                                    $step = 1;
                                    if ($order->status == 'processing') $step = 3;
                                    elseif ($order->status == 'delivering') $step = 4;
                                    elseif ($order->status == 'completed') $step = 5;
                                @endphp
                                <div class="col">
                                    <div class="p-2 rounded {{ $step >= 1 ? 'bg-primary text-white' : 'bg-light text-muted' }}" style="font-size: 11px; font-weight: 600;">
                                        <i class="fas fa-check-circle d-block mb-1 fs-6"></i> 1. Confirmed
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-2 rounded {{ $step >= 2 ? 'bg-primary text-white' : 'bg-light text-muted' }}" style="font-size: 11px; font-weight: 600;">
                                        <i class="fas fa-laptop-code d-block mb-1 fs-6"></i> 2. 3D CAD Sculpt
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-2 rounded {{ $step >= 3 ? 'bg-primary text-white' : 'bg-light text-muted' }}" style="font-size: 11px; font-weight: 600;">
                                        <i class="fas fa-paint-brush d-block mb-1 fs-6"></i> 3. Hand-Painting
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-2 rounded {{ $step >= 4 ? 'bg-primary text-white' : 'bg-light text-muted' }}" style="font-size: 11px; font-weight: 600;">
                                        <i class="fas fa-box-open d-block mb-1 fs-6"></i> 4. Dispatched
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="p-2 rounded {{ $step >= 5 ? 'bg-success text-white' : 'bg-light text-muted' }}" style="font-size: 11px; font-weight: 600;">
                                        <i class="fas fa-home d-block mb-1 fs-6"></i> 5. Delivered
                                    </div>
                                </div>
                            </div>

                            <!-- Products in this Order -->
                            <div class="bg-white p-3 rounded-3 border mb-3">
                                <h5 style="font-size: 14px; font-weight: 700; color: #1E1B4B; margin-bottom: 12px;">Items in this Statue Commission:</h5>
                                @foreach($order->products as $product)
                                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                        <div class="d-flex align-items-center">
                                            @if($product->product_image)
                                                <img src="{{ RvMedia::getImageUrl($product->product_image) }}" alt="{{ $product->product_name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px; margin-right: 12px;">
                                            @endif
                                            <div>
                                                <strong style="font-size: 13.5px; color: #1E1B4B;">{{ $product->product_name }}</strong>
                                                <span class="text-muted d-block" style="font-size: 12px;">Quantity: {{ $product->qty }}</span>
                                            </div>
                                        </div>
                                        <div>
                                            <strong style="font-size: 13.5px; color: #2073BF;">{{ format_price($product->price) }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="d-flex justify-content-between align-items-center pt-2 font-weight-bold">
                                    <span style="font-size: 14px; color: #1E1B4B;">Total (incl. GST):</span>
                                    <span style="font-size: 16px; color: #2073BF; font-weight: 700;">{{ format_price($order->amount) }}</span>
                                </div>
                            </div>

                            @if($order->address)
                                <div class="bg-white p-3 rounded-3 border">
                                    <h5 style="font-size: 13.5px; font-weight: 700; color: #1E1B4B; margin-bottom: 6px;">Delivery Destination:</h5>
                                    <p class="mb-0 text-muted" style="font-size: 12.5px; line-height: 1.5;">
                                        <strong>{{ $order->address->name }}</strong><br>
                                        {{ $order->address->address }}, {{ $order->address->city }}, {{ $order->address->state }} – {{ $order->address->zip_code }}<br>
                                        Phone: {{ $order->address->phone }}
                                    </p>
                                </div>
                            @endif

                            <div class="mt-3 text-end">
                                <a href="https://wa.me/919047772299?text={{ urlencode('Hi Rainbow Statue Gallery! I am tracking my order #' . $order->code . ' and would like an update.') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm px-3 py-2" style="border-radius: 6px; font-weight: 600;">
                                    <i class="fab fa-whatsapp me-1"></i> Get Live Photos of my Statue on WhatsApp
                                </a>
                            </div>
                        </div>
                    @elseif(request()->has('order_id'))
                        <div class="tse-alert-box tse-alert-warning mt-4">
                            <i class="fas fa-exclamation-triangle text-warning fs-5 mt-1"></i>
                            <div>
                                <strong>Order Not Found:</strong> We could not find an order matching Order ID <code>{{ request('order_id') }}</code> with the provided email or phone. Please verify your details or contact our support team on WhatsApp at <a href="https://wa.me/919047772299" class="text-warning font-weight-bold">9047772299</a> for instant assistance.
                            </div>
                        </div>
                    @endif

                    <div class="mt-5 pt-3 border-top">
                        <h4 style="font-size: 16px; font-weight: 700; color: #1E1B4B; margin-bottom: 12px;">Frequently Asked Tracking Questions</h4>
                        <ul style="font-size: 13.5px; color: #4B5563; line-height: 1.6;">
                            <li><strong>Where do I find my Order ID?</strong> Your Order ID is sent immediately via SMS, WhatsApp, and email confirmation right after checkout (e.g. #10001).</li>
                            <li><strong>When will my courier tracking number activate?</strong> Tracking numbers are activated as soon as the statue completes final inspection and is handed to BlueDart, DTDC, or Delhivery.</li>
                            <li><strong>Can I request early dispatch?</strong> If you have an urgent anniversary or celebration deadline, message our dispatch coordinator on WhatsApp at <a href="tel:9047772299" class="text-primary font-weight-bold">9047772299</a>.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'track-order']) !!}
            </div>
        </div>
    </div>
</div>
