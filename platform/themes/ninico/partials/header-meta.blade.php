@if (is_plugin_active('ecommerce'))
    <div @class(['header-meta d-flex align-items-center', $class ?? null])>
        <div class="header-meta__social d-flex align-items-center">
            <!-- AI Statue Preview Interactive Pill -->
            <a href="{{ route('public.ai-preview', [], false) }}"
               class="tse-header-ai-pill"
               onclick="if(typeof window.tseOpenAiBot === 'function'){ window.tseOpenAiBot(); return false; }"
               title="{{ __('Turn your photo into a realistic 3D Statue preview for FREE') }}">
                <span class="tse-header-ai-thumb-wrap">
                    <img src="{{ asset('themes/ninico/img/ai-statue-pill-avatar.png') }}?v=3" alt="3D Statue" class="tse-header-ai-thumb">
                    <span class="tse-header-ai-online-dot"></span>
                </span>
                <span class="tse-header-ai-text-group">
                    <span class="tse-header-ai-title">
                        <span class="tse-header-ai-sparkle">✨</span>
                        <span class="tse-header-ai-name">{{ __('AI Statue Preview') }}</span>
                        <span class="tse-header-free-badge">{{ __('FREE') }}</span>
                    </span>
                    <span class="tse-header-ai-sub">{{ __('Photo to 3D Statue') }}</span>
                </span>
            </a>

            <!-- Wishlist Heart Icon -->
            @if(EcommerceHelper::isWishlistEnabled())
                <a href="{{ route('public.wishlist') }}" class="header-cart header-wishlist-link p-relative" title="{{ __('Wishlist') }}">
                    <i class="fal fa-heart"></i>
                    @php
                        $wishlistCount = Cart::instance('wishlist')->count();
                    @endphp
                    <span class="tp-product-wishlist-count tp-product-count @if($wishlistCount == 0) d-none @endif">{{ $wishlistCount }}</span>
                </a>
            @endif
        </div>
    </div>
@endif

