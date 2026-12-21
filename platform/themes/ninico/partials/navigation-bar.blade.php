@php
    $currentUrl = rtrim(request()->url(), '/');
    $homeUrl = rtrim(BaseHelper::getHomepageUrl(), '/');
    $isHome = $currentUrl === $homeUrl || request()->routeIs('public.index');
    $isStatues = request()->is('products*') || request()->is('product-categories*');
    $isAiPreview = request()->is('ai-preview*') || request()->is('ai-statue-preview*');
    $isWishlist = request()->is('wishlist*');
    $showMenuLabel = theme_option('bottom_mobile_menu_show_label', 'yes') === 'yes';
@endphp

<nav class="navigation-bar tse-floating-nav" aria-label="{{ __('Mobile Navigation') }}">
    <ul class="navigation-bar__list">
        <!-- 1. Home -->
        <li class="@if ($isHome) is-active @endif">
            <a href="{{ BaseHelper::getHomepageUrl() }}" class="navigation-bar__item" title="{{ __('Home') }}">
                <span class="navigation-bar__icon-wrap">
                    <i class="{{ $isHome ? 'fas' : 'far' }} fa-home"></i>
                </span>
                @if($showMenuLabel)
                    <span class="navigation-bar__label">{{ __('Home') }}</span>
                @endif
            </a>
        </li>

        <!-- 2. AI Preview (Photo to 3D Statue) -->
        <li class="@if ($isAiPreview) is-active @endif">
            <a href="{{ route('public.ai-preview', [], false) }}" class="navigation-bar__item tse-nav-ai-item" title="{{ __('AI Preview') }}">
                <span class="navigation-bar__icon-wrap p-relative">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3L12 3z"/>
                        <path d="M19 4v4"/>
                        <path d="M21 6h-4"/>
                    </svg>
                    <span class="tse-nav-sparkle-dot" aria-hidden="true"></span>
                </span>
                @if($showMenuLabel)
                    <span class="navigation-bar__label">{{ __('AI Preview') }}</span>
                @endif
            </a>
        </li>

        <!-- 3. Rainbow AI Chatbot -->
        <li>
            <a href="#rainbow-ai" class="navigation-bar__item tse-nav-chatbot-item" title="{{ __('Rainbow AI') }}" onclick="event.preventDefault(); var l = document.getElementById('tse-rainbow-ai-launcher'); if (l) l.click();">
                <span class="navigation-bar__icon-wrap" style="color: #2073BF;">
                    <i class="fas fa-robot" style="font-size: 18px; color: #2073BF !important;"></i>
                </span>
                @if($showMenuLabel)
                    <span class="navigation-bar__label" style="color: #2073BF;">{{ __('Rainbow AI') }}</span>
                @endif
            </a>
        </li>

        <!-- 4. Wishlist -->
        @if(EcommerceHelper::isWishlistEnabled())
            <li class="@if ($isWishlist) is-active @endif">
                <a href="{{ route('public.wishlist') }}" class="navigation-bar__item" title="{{ __('Wishlist') }}">
                    <span class="navigation-bar__icon-wrap header-cart p-relative">
                        <i class="{{ $isWishlist ? 'fas' : 'far' }} fa-heart"></i>
                        <span class="tp-product-count tp-product-wishlist-count text-white">{{ Cart::instance('wishlist')->count() }}</span>
                    </span>
                    @if($showMenuLabel)
                        <span class="navigation-bar__label">{{ __('Wishlist') }}</span>
                    @endif
                </a>
            </li>
        @endif

        <!-- 5. WhatsApp Artisan Live Consultation -->
        <li>
            <a href="https://wa.me/919047772299?text=Hi%20Rainbow%20Statue%20Gallery!%20I%20would%20like%20to%20know%20more%20about%20your%20custom%203D%20statues." target="_blank" rel="noopener noreferrer" class="navigation-bar__item" title="{{ __('WhatsApp Artisan') }}">
                <span class="navigation-bar__icon-wrap" style="color: #25D366;">
                    <i class="fab fa-whatsapp" style="font-size: 20px; color: #25D366 !important;"></i>
                </span>
                @if($showMenuLabel)
                    <span class="navigation-bar__label" style="color: #128C7E;">{{ __('WhatsApp') }}</span>
                @endif
            </a>
        </li>
    </ul>
</nav>
