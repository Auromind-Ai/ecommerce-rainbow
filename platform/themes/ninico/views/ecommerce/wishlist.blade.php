<section
    class="wishlist-area pt-80 pb-80 wow fadeInUp"
    data-wow-duration=".8s"
    data-wow-delay=".2s"
>
    <div class="container">
        @if (count($products) && $products->loadMissing(['options', 'options.values']))
            <div class="row">
                <div class="col-12">
                    <div class="table-content table-responsive d-none d-md-block">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="product-thumbnail">{{ __('Product') }}</th>
                                    <th class="product-price">{{ __('Unit Price') }}</th>
                                    <th class="product-quantity">{{ __('Stock status') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="product-thumbnail">
                                            <a
                                                class="remove-wishlist-item"
                                                href="{{ route('public.wishlist.remove', $product->id) }}"
                                            >
                                                <i class="fas fa-times"></i>
                                            </a>

                                            <a href="{{ $product->original_product->url }}">
                                                <img
                                                    src="{{ RvMedia::getImageUrl($product->image, 'thumb', false, RvMedia::getDefaultImage()) }}"
                                                    alt="{{ $product->original_product->name }}"
                                                >
                                            </a>

                                            <div>
                                                <a
                                                    class="product-name"
                                                    href="{{ $product->original_product->url }}"
                                                >{{ $product->original_product->name }}</a>

                                                @if (is_plugin_active('marketplace') && $product->original_product->store->id)
                                                    <div class="variation-group">
                                                        <span class="text-secondary">{{ __('Vendor:') }}</span>
                                                        <a
                                                            href="{{ $product->original_product->store->url }}">{{ $product->original_product->store->name }}</a>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="product-price">
                                            <span class="amount">{{ format_price($product->price_with_taxes) }}</span>
                                            @if ($product->front_sale_price === $product->priceprice)
                                                <small><del>{{ format_price($product->front_sale_price_with_taxes) }}</del></small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($product->isOutOfStock())
                                                <span class="text-danger">{{ __('Out Of Stock') }}</span>
                                            @else
                                                <span class="text-success">{{ __('In Stock') }}</span>
                                            @endif
                                        </td>
                                        @if (EcommerceHelper::isCartEnabled())
                                            <td>
                                                <a
                                                    class="tp-btn tp-color-btn add-to-cart"
                                                    data-id="{{ $product->id }}"
                                                    href="{{ route('public.cart.add-to-cart') }}"
                                                >
                                                    {{ __('Add to cart') }}
                                                    <i class="fas fa-shopping-bag"></i>
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="tse-mobile-wishlist d-md-none">
                        @foreach ($products as $product)
                            <div class="tse-wishlist-card">
                                <div class="tse-wishlist-card-main">
                                    <a
                                        class="tse-wishlist-thumb"
                                        href="{{ $product->original_product->url }}"
                                    >
                                        <img
                                            src="{{ RvMedia::getImageUrl($product->image, 'thumb', false, RvMedia::getDefaultImage()) }}"
                                            alt="{{ $product->original_product->name }}"
                                        >
                                    </a>

                                    <div class="tse-wishlist-info">
                                        <div class="tse-wishlist-head">
                                            <a
                                                class="tse-wishlist-name"
                                                href="{{ $product->original_product->url }}"
                                            >{{ $product->original_product->name }}</a>

                                            <a
                                                class="remove-wishlist-item tse-wishlist-remove"
                                                href="{{ route('public.wishlist.remove', $product->id) }}"
                                                aria-label="{{ __('Remove') }}"
                                            >
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </div>

                                        @if (is_plugin_active('marketplace') && $product->original_product->store->id)
                                            <div class="tse-wishlist-vendor">
                                                <span>{{ __('Vendor:') }}</span>
                                                <a href="{{ $product->original_product->store->url }}">{{ $product->original_product->store->name }}</a>
                                            </div>
                                        @endif

                                        <div class="tse-wishlist-meta">
                                            <span class="tse-wishlist-price">{{ format_price($product->price_with_taxes) }}</span>

                                            @if ($product->isOutOfStock())
                                                <span class="tse-wishlist-stock is-out">{{ __('Out Of Stock') }}</span>
                                            @else
                                                <span class="tse-wishlist-stock is-in">{{ __('In Stock') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if (EcommerceHelper::isCartEnabled())
                                    <div class="tse-wishlist-actions">
                                        <a
                                            class="tp-btn tp-color-btn add-to-cart"
                                            data-id="{{ $product->id }}"
                                            href="{{ route('public.cart.add-to-cart') }}"
                                        >
                                            <i class="fas fa-shopping-bag"></i>
                                            <span>{{ __('Add to cart') }}</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {!! $products->links() !!}
                </div>
            </div>
        @else
            <p class="text-center text-muted">{{ __('No product in wishlist!') }}</p>
        @endif
    </div>
</section>
