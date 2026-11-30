<div class="tse-legal-page-wrap">
    {!! Theme::partial('legal-header', [
        'title' => 'Contact Rainbow Statue Gallery',
        'badge' => 'Studio & Support',
        'badgeIcon' => 'fas fa-headset',
        'subtitle' => 'Get in touch with our master artisans for custom 3D statue orders, consultations, and corporate commissions.',
        'breadcrumbActive' => 'Contact Us',
    ]) !!}

    <div class="container py-50">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <!-- Contact Cards Row -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-12">
                        <div class="p-4 rounded-3 h-100" style="background: #ffffff; border: 1px solid rgba(124, 58, 237, 0.15); box-shadow: 0 4px 20px rgba(124, 58, 237, 0.04);">
                            <div class="d-flex align-items-center mb-3">
                                <div style="width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, #2073BF, #a855f7); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-right: 14px;">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <span style="font-size: 12px; color: #6B7280; display: block;">Telephone Assistance</span>
                                    <a href="tel:9047772299" style="font-size: 18px; font-weight: 700; color: #1E1B4B; text-decoration: none;">9047772299</a>
                                </div>
                            </div>
                            <p class="mb-0 text-muted" style="font-size: 13px;">
                                <i class="fas fa-clock me-1 text-warning"></i> <strong>Working Hours:</strong> 8:00 AM – 10:00 PM (Monday – Sunday)
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-12">
                        <div class="p-4 rounded-3 h-100" style="background: #ffffff; border: 1px solid rgba(124, 58, 237, 0.15); box-shadow: 0 4px 20px rgba(124, 58, 237, 0.04);">
                            <div class="d-flex align-items-center mb-3">
                                <div style="width: 46px; height: 46px; border-radius: 50%; background: linear-gradient(135deg, #EE8D1A, #F59E0B); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-right: 14px;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <span style="font-size: 12px; color: #6B7280; display: block;">Official Email</span>
                                    <a href="mailto:info@rainbowstatuegallery.com" style="font-size: 15px; font-weight: 700; color: #1E1B4B; text-decoration: none; word-break: break-all;">info@rainbowstatuegallery.com</a>
                                </div>
                            </div>
                            <p class="mb-0 text-muted" style="font-size: 13px;">
                                <i class="fas fa-reply me-1 text-success"></i> Rapid response time within 2 to 4 business hours.
                            </p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-4 rounded-3" style="background: #ffffff; border: 1px solid rgba(124, 58, 237, 0.15); box-shadow: 0 4px 20px rgba(124, 58, 237, 0.04);">
                            <div class="d-flex align-items-start">
                                <div style="width: 46px; height: 46px; border-radius: 50%; background: #F4F8FC; border: 1px solid #B8D5F2; color: #2073BF; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-right: 14px; flex-shrink: 0;">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h4 style="font-size: 16px; font-weight: 700; color: #1E1B4B; margin-bottom: 4px;">Registered Studio &amp; Workshop Address</h4>
                                    <p class="mb-2" style="font-size: 14px; color: #4B5563; line-height: 1.6;">
                                        Ground Floor, Amirtha Villa, 39, Ram Nagar 7th Main Road, Srinivasa Nagar, Ram Nagar, Velachery, Chennai, Tamil Nadu – 600042, India.
                                    </p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="https://maps.google.com/?q=Amirtha+Villa,+39,+Ram+Nagar+7th+Main+Rd,+Velachery,+Chennai,+Tamil+Nadu+600042" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm px-3" style="border-radius: 8px; font-size: 12.5px; font-weight: 600;">
                                            <i class="fas fa-external-link-alt me-1"></i> Open in Google Maps
                                        </a>
                                        <a href="https://wa.me/919047772299?text={{ urlencode('Hi Rainbow Statue Gallery! I would like to visit your workshop in Velachery, Chennai.') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success btn-sm px-3" style="border-radius: 8px; font-size: 12.5px; font-weight: 600;">
                                            <i class="fab fa-whatsapp me-1"></i> Request Studio Visit on WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Message Form -->
                <div class="tse-legal-card">
                    <h2>Send Us a Message</h2>
                    <p style="font-size: 14px; color: #6B7280; margin-bottom: 24px;">
                        Have a question about a custom statue, photo quality, bulk ordering, or an existing order? Fill out the form below and our dedicated artisan support team will reply promptly.
                    </p>

                    <form method="POST" action="{{ route('public.send.contact') }}" class="contact-form" id="tse-contact-page-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Your Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required placeholder="e.g. Santhosh Kumar" style="height: 48px; border-radius: 8px; border-color: #E2E8F0;">
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required placeholder="e.g. name@example.com" style="height: 48px; border-radius: 8px; border-color: #E2E8F0;">
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Phone / WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" required placeholder="e.g. 9047772299" style="height: 48px; border-radius: 8px; border-color: #E2E8F0;">
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Subject / Inquiry Type</label>
                                <select name="subject" class="form-select" style="height: 48px; border-radius: 8px; border-color: #E2E8F0;">
                                    <option value="Custom 3D Statue Inquiry">Custom 3D Statue Inquiry</option>
                                    <option value="AI Preview Assistance">AI Preview Assistance</option>
                                    <option value="Existing Order Status">Existing Order Status</option>
                                    <option value="Wedding / Bulk Corporate Order">Wedding / Bulk Corporate Order</option>
                                    <option value="GST Invoice Request">GST Invoice Request</option>
                                    <option value="General Question">General Question</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="font-size: 13.5px; font-weight: 600; color: #1E1B4B;">Your Message <span class="text-danger">*</span></label>
                                <textarea name="content" rows="5" class="form-control" required placeholder="Please provide details about your statue requirements, desired dimensions, or any specific questions..." style="border-radius: 8px; border-color: #E2E8F0;"></textarea>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn tse-btn-primary-gradient px-4 py-3 font-weight-bold" style="border-radius: 8px; font-size: 14.5px;">
                                    <i class="fas fa-paper-plane me-2"></i> Send Message to Rainbow Statue Gallery
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-12">
                {!! Theme::partial('legal-sidebar', ['active' => 'contact-us']) !!}
            </div>
        </div>
    </div>
</div>
