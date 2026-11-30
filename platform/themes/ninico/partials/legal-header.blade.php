@props([
    'title' => 'Information',
    'badge' => 'Official Policy',
    'badgeIcon' => 'fas fa-shield-alt',
    'subtitle' => 'Rainbow Statue Gallery official business documentation, customer care policies, and artisan craftsmanship commitments.',
    'breadcrumbActive' => null,
])

<div class="tse-ai-breadcrumb-bar">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 py-2">
                <li class="breadcrumb-item">
                    <a href="{{ route('public.index') }}"><i class="fas fa-home"></i> {{ __('Home') }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $breadcrumbActive ?: $title }}
                </li>
            </ol>
        </nav>
    </div>
</div>

<section class="tse-legal-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-9 col-md-12">
                <div class="tse-legal-badge">
                    <i class="{{ $badgeIcon }}"></i>
                    <span>{{ $badge }}</span>
                </div>
                <h1 class="tse-legal-hero-title">{{ $title }}</h1>
                <p class="tse-legal-hero-desc">{{ $subtitle }}</p>
                <div class="tse-legal-meta-bar">
                    <span class="tse-legal-meta-item">
                        <i class="fas fa-store-alt text-primary"></i> <strong>Brand:</strong> Rainbow Statue Gallery
                    </span>
                    <span class="tse-legal-meta-item">
                        <i class="fas fa-certificate text-warning"></i> <strong>GSTIN:</strong> 33AYPPP2982H5ZU
                    </span>
                    <span class="tse-legal-meta-item">
                        <i class="fas fa-map-marker-alt text-danger"></i> Velachery, Chennai – 600042
                    </span>
                    <span class="tse-legal-meta-item">
                        <i class="fas fa-clock text-info"></i> Updated: November 2026
                    </span>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 text-lg-end text-start mt-lg-0 mt-3">
                <a href="https://wa.me/919047772299?text={{ urlencode('Hi Rainbow Statue Gallery! I have a question regarding: ' . $title) }}" target="_blank" rel="noopener noreferrer" class="btn tse-btn-primary-gradient px-3 py-2" style="border-radius: 10px; font-size: 13.5px; font-weight: 600; box-shadow: 0 4px 15px rgba(32, 115, 191, 0.2);">
                    <i class="fab fa-whatsapp me-1"></i> Ask on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
