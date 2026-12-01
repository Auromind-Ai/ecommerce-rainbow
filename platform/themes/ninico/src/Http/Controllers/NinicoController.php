<?php

namespace Theme\Ninico\Http\Controllers;

use Botble\Base\Events\AdminNotificationEvent;
use Botble\Base\Facades\BaseHelper;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Base\Supports\AdminNotificationItem;
use Botble\Ecommerce\Enums\OrderHistoryActionEnum;
use Botble\Ecommerce\Enums\OrderStatusEnum;
use Botble\Ecommerce\Facades\Cart;
use Botble\Ecommerce\Facades\EcommerceHelper;
use Botble\Ecommerce\Models\Order;
use Botble\Ecommerce\Models\OrderAddress;
use Botble\Ecommerce\Models\OrderHistory;
use Botble\Ecommerce\Models\OrderProduct;
use Botble\Ecommerce\Models\Product;
use Botble\Ecommerce\Services\Products\GetProductBySlugService;
use Botble\Ecommerce\Services\Products\GetProductService;
use Botble\Ecommerce\Services\Products\GetProductWithCrossSalesBySlugService;
use Botble\Ecommerce\Services\Products\ProductCrossSalePriceService;
use Botble\Payment\Enums\PaymentMethodEnum;
use Botble\Payment\Enums\PaymentStatusEnum;
use Botble\Payment\Models\Payment;
use Botble\Theme\Facades\Theme;
use Botble\Theme\Http\Controllers\PublicController;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class NinicoController extends PublicController
{
    public function __construct(protected BaseHttpResponse $response)
    {
        $this->middleware(function ($request, $next) {
            if (! $request->ajax()) {
                return $this->response->setNextUrl(BaseHelper::getHomepageUrl());
            }

            return $next($request);
        })->only([
            'ajaxProductShop',
            'ajaxProductView',
            'ajaxAddToWishlist',
            'ajaxCart',
            'ajaxGetProducts',
            'ajaxSearchProducts',
            'ajaxSubmitCustomOrder',
        ]);
    }

    public function ajaxGetProducts(Request $request): BaseHttpResponse
    {
        $limit = $request->integer('limit', 10) ?: 10;

        $params = [
            'take' => $limit,
        ];

        $products = match ($request->query('type')) {
            'featured' => get_featured_products($params),
            'on-sale' => get_products_on_sale($params),
            'trending' => get_trending_products($params),
            'top-rated' => EcommerceHelper::isReviewEnabled() ? get_top_rated_products($limit) : collect(),
            default => get_products($params + EcommerceHelper::withReviewsParams()),
        };

        if (! $products instanceof Collection) {
            $products = collect([$products]);
        }

        $currentLayout = 'grid';

        $data = view(Theme::getThemeNamespace('views.ecommerce.includes.product-items'), compact('products', 'currentLayout'))->render();

        return $this->response->setData($data);
    }

    public function ajaxCart(): BaseHttpResponse
    {
        return $this->response->setData([
            'count' => Cart::instance('cart')->count(),
            'html' => view(Theme::getThemeNamespace('views.ecommerce.includes.mini-cart'))->render(),
        ]);
    }

    /**
     * @deprecated Please view `ajaxProductView` method.
     */
    public function ajaxGetQuickView(string $id): BaseHttpResponse
    {
        $product = get_products(
            [
                'condition' => [
                    'ec_products.id' => $id,
                ],
                'take' => 1,
                'with' => [
                    'slugable',
                    'tags',
                    'tags.slugable',
                    'options',
                    'options.values',
                ],
            ] + EcommerceHelper::withReviewsParams()
        );

        if (! $product) {
            return $this->response
                ->setError()
                ->setMessage(__('This product is not available.'));
        }

        [$productImages, $productVariation, $selectedAttrs] = EcommerceHelper::getProductVariationInfo($product);

        return $this
            ->response
            ->setData(
                view(
                    Theme::getThemeNamespace('views.ecommerce.quick-view'),
                    compact('product', 'productImages', 'productVariation', 'selectedAttrs')
                )->render()
            );
    }

    /**
     * @deprecated Please view `ajaxProductShop` method.
     */
    public function ajaxQuickShop(string $id): BaseHttpResponse
    {
        $product = get_products(
            [
                'condition' => [
                    'ec_products.id' => $id,
                ],
                'take' => 1,
                'with' => [
                    'slugable',
                    'tags',
                    'tags.slugable',
                    'options',
                    'options.values',
                ],
            ] + EcommerceHelper::withReviewsParams()
        );

        if (! $product) {
            return $this->response
                ->setError()
                ->setMessage(__('This product is not available.'));
        }

        [$productImages, $productVariation, $selectedAttrs] = EcommerceHelper::getProductVariationInfo($product);

        return $this
            ->response
            ->setData(
                view(
                    Theme::getThemeNamespace('views.ecommerce.quick-shop'),
                    compact('product', 'productImages', 'productVariation', 'selectedAttrs')
                )->render()
            );
    }

    public function ajaxProductShop(
        GetProductBySlugService $getProductBySlugService,
        GetProductWithCrossSalesBySlugService $getProductWithCrossSalesBySlugService,
        Request $request,
        string $slug
    ) {
        $request->validate([
            'reference_product' => ['sometimes', 'required', 'string'],
        ]);

        $product = $getProductBySlugService->handle($slug, [
            'with' => [
                'slugable',
                'tags',
                'tags.slugable',
                'options',
                'options.values',
            ],
        ]);

        abort_unless($product, 404);

        $referenceProduct = null;

        if (
            $request->filled('reference_product')
            && $referenceProduct = $getProductWithCrossSalesBySlugService->handle(
                $request->input('reference_product')
            )
        ) {
            app(ProductCrossSalePriceService::class)->applyProduct($referenceProduct);
        }

        [$productImages, $productVariation, $selectedAttrs] = EcommerceHelper::getProductVariationInfo($product);

        return $this
            ->response
            ->setData(
                view(
                    Theme::getThemeNamespace('views.ecommerce.quick-shop'),
                    compact('product', 'productImages', 'productVariation', 'selectedAttrs', 'referenceProduct')
                )->render()
            );
    }

    public function ajaxSearchProducts(
        Request $request,
        GetProductService $productService
    ) {
        $request->merge(['num' => 12]);

        $products = $productService->getProduct($request);

        $queries = $request->input();

        foreach ($queries as $key => $query) {
            if (! $query || $key === 'num' || (is_array($query) && ! Arr::get($query, 0))) {
                unset($queries[$key]);
            }
        }

        $total = $products->count();
        $message = $total !== 1 ? __(':total Products found', compact('total')) : __(
            ':total Product found',
            compact('total')
        );

        return $this
            ->response
            ->setData(
                view(
                    Theme::getThemeNamespace('views.ecommerce.includes.ajax-search-results'),
                    compact('products', 'queries')
                )->render()
            )
            ->setMessage($message);
    }

    public function ajaxSubmitCustomOrder(Request $request): BaseHttpResponse
    {
        $request->validate([
            'id' => 'required|exists:ec_products,id',
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|min:6|max:30',
            'customer_email' => 'nullable|email|max:120',
            'customer_notes' => 'nullable|string|max:1000',
            'engraving_text' => 'nullable|string|max:255',
            'custom_photo' => 'nullable|file|image|max:20480',
        ]);

        $product = Product::query()->find($request->input('id'));

        if (! $product) {
            return $this->response
                ->setError()
                ->setMessage(__('Product not found or unavailable.'));
        }

        $photoUrl = null;
        $photoRelative = null;

        if ($request->hasFile('custom_photo')) {
            $file = $request->file('custom_photo');
            $uploadDir = public_path('storage/custom-orders');
            if (! File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $fileName = 'custom-statue-' . Str::random(10) . '-' . time() . '.' . $extension;
            $file->move($uploadDir, $fileName);

            $photoRelative = 'storage/custom-orders/' . $fileName;
            $photoUrl = asset($photoRelative);
        }

        $name = trim($request->input('customer_name'));
        $phone = trim($request->input('customer_phone'));
        $email = trim($request->input('customer_email') ?: '');
        $notes = trim($request->input('customer_notes') ?: '');
        $engraving = trim($request->input('engraving_text') ?: '');
        $qty = max(1, (int) $request->input('qty', 1));

        $token = md5(Str::random(40) . time());

        $descLines = [
            '🌟 Custom 3D Statue Order Request',
            "Customer Name: {$name}",
            "Phone: {$phone}",
        ];
        if ($email) {
            $descLines[] = "Email: {$email}";
        }
        if ($engraving) {
            $descLines[] = "Engraving / Plinth Text: {$engraving}";
        }
        if ($notes) {
            $descLines[] = "Special Instructions: {$notes}";
        }
        if ($photoUrl) {
            $descLines[] = "Photo: {$photoUrl}";
        }
        $descLines[] = '*Action: Admin to call customer, confirm dimensions/finish, and agree on pricing.';

        $order = Order::query()->create([
            'user_id' => auth('customer')->id() ?: 0,
            'status' => OrderStatusEnum::PENDING,
            'amount' => $product->front_sale_price_with_taxes ?: 0,
            'tax_amount' => 0,
            'shipping_amount' => 0,
            'sub_total' => $product->front_sale_price_with_taxes ?: 0,
            'discount_amount' => 0,
            'shipping_method' => 'default',
            'shipping_option' => 'default',
            'coupon_code' => null,
            'is_confirmed' => true,
            'is_finished' => true,
            'token' => $token,
            'proof_file' => $photoRelative,
            'description' => implode("\n", $descLines),
        ]);

        $order->code = get_order_code($order->id);

        if (is_plugin_active('payment')) {
            $currencyTitle = is_callable('cms_currency') && cms_currency()->getDefaultCurrency()
                ? cms_currency()->getDefaultCurrency()->title
                : 'INR';

            $payment = Payment::query()->create([
                'amount' => $order->amount,
                'currency' => $currencyTitle,
                'payment_channel' => PaymentMethodEnum::COD,
                'status' => PaymentStatusEnum::PENDING,
                'payment_type' => 'confirm',
                'order_id' => $order->id,
                'charge_id' => Str::upper(Str::random(10)),
                'user_id' => 0,
                'customer_id' => auth('customer')->id() ?: 0,
                'customer_type' => auth('customer')->check() ? \Botble\Ecommerce\Models\Customer::class : null,
            ]);

            $order->payment_id = $payment->id;
        }

        $order->save();

        OrderAddress::query()->create([
            'order_id' => $order->id,
            'name' => $name,
            'phone' => $phone,
            'email' => $email ?: ('inquiry-' . $order->id . '@rainbowstatue.com'),
            'country' => 'IN',
            'state' => 'Tamil Nadu',
            'city' => 'Direct Consultation',
            'address' => 'Custom Statue Request - Phone Consultation',
        ]);

        $extras = [
            ['key' => 'Customer Name', 'value' => $name],
            ['key' => 'Customer Phone', 'value' => $phone],
        ];

        if ($photoUrl) {
            $extras[] = ['key' => 'Uploaded Photo', 'value' => $photoUrl];
        }

        if ($engraving) {
            $extras[] = ['key' => 'Engraving / Plinth Text', 'value' => $engraving];
        }

        if ($notes) {
            $extras[] = ['key' => 'Special Instructions', 'value' => $notes];
        }

        $extras[] = ['key' => 'Pricing Status', 'value' => 'Admin calls to decide pricing'];

        OrderProduct::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_image' => $photoRelative ?: $product->image,
            'qty' => $qty,
            'price' => $product->front_sale_price_with_taxes ?: 0,
            'tax_amount' => 0,
            'options' => [
                'extras' => $extras,
            ],
        ]);

        OrderHistory::query()->create([
            'order_id' => $order->id,
            'action' => OrderHistoryActionEnum::CREATE_ORDER_FROM_PAYMENT_PAGE,
            'description' => "Custom statue order request submitted directly from product page. Customer Phone: {$phone}.",
        ]);

        try {
            event(new AdminNotificationEvent(
                AdminNotificationItem::make()
                    ->title(__('New Custom Statue Request'))
                    ->description(__('Customer :name (:phone) requested a quote for :product', [
                        'name' => $name,
                        'phone' => $phone,
                        'product' => $product->name,
                    ]))
                    ->action(__('View Order'), route('orders.edit', $order->id))
            ));
        } catch (Throwable $e) {
            Log::warning('AdminNotificationEvent error: ' . $e->getMessage());
        }

        $this->notifyAdminCustomOrder($order, [
            'product_name' => $product->name,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'notes' => $notes,
            'photo_url' => $photoUrl,
        ]);

        return $this->response
            ->setMessage(__('Thank you! Your custom statue request has been received. Our team will contact you shortly to confirm details and finalize pricing.'))
            ->setData([
                'order_id' => $order->id,
                'order_code' => $order->code,
                'customer_name' => $name,
                'customer_phone' => $phone,
                'photo_url' => $photoUrl,
            ]);
    }

    protected function notifyAdminCustomOrder(Order $order, array $data): void
    {
        try {
            $adminEmail = setting('admin_email')
                ?: get_ecommerce_setting('admin_email')
                ?: \Botble\ACL\Models\User::first()?->email
                ?: config('mail.from.address');

            if (! $adminEmail) {
                return;
            }

            $subject = '🌟 [New Custom Statue Request] ' . $order->code . ' - ' . ($data['product_name'] ?? 'Product');
            $adminOrderUrl = route('orders.edit', $order->id);

            $html = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff;'>
                <h2 style='color: #2073BF; margin-top: 0;'>New Custom Statue Order Request</h2>
                <p style='color: #475569; font-size: 15px;'>A customer has submitted their photo and requested a callback to decide on dimensions and pricing.</p>
                <div style='background: #f8fafc; border-radius: 8px; padding: 15px; margin: 20px 0;'>
                    <p style='margin: 6px 0;'><strong>Order Reference:</strong> {$order->code}</p>
                    <p style='margin: 6px 0;'><strong>Product:</strong> " . e($data['product_name']) . "</p>
                    <p style='margin: 6px 0;'><strong>Customer Name:</strong> " . e($data['name']) . "</p>
                    <p style='margin: 6px 0;'><strong>Phone Number:</strong> <a href='tel:" . e($data['phone']) . "' style='color: #16a34a; font-weight: bold; font-size: 16px;'>" . e($data['phone']) . "</a></p>
                    " . (!empty($data['email']) ? "<p style='margin: 6px 0;'><strong>Email:</strong> " . e($data['email']) . "</p>" : "") . "
                    " . (!empty($data['notes']) ? "<p style='margin: 6px 0;'><strong>Special Notes:</strong> " . nl2br(e($data['notes'])) . "</p>" : "") . "
                </div>
                " . (!empty($data['photo_url']) ? "
                <div style='margin: 20px 0;'>
                    <p style='margin-bottom: 8px;'><strong>Uploaded Customer Photo:</strong></p>
                    <a href='" . e($data['photo_url']) . "' target='_blank'>
                        <img src='" . e($data['photo_url']) . "' alt='Customer Photo' style='max-width: 100%; max-height: 350px; border-radius: 8px; border: 1px solid #cbd5e1; display: block;'>
                    </a>
                    <p style='font-size: 12px; color: #64748b; margin-top: 4px;'><a href='" . e($data['photo_url']) . "' target='_blank'>Click to view / download full resolution photo</a></p>
                </div>" : "") . "
                <div style='margin-top: 25px;'>
                    <a href='{$adminOrderUrl}' style='display: inline-block; background: #2073BF; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;'>
                        Open Order in Admin Panel →
                    </a>
                </div>
            </div>
            ";

            Mail::html($html, function ($msg) use ($adminEmail, $subject) {
                $msg->to($adminEmail)->subject($subject);
            });
        } catch (Throwable $e) {
            Log::warning('Could not send admin notification email: ' . $e->getMessage());
        }
    }

    public function aiPreviewPage()
    {
        Theme::set('pageTitle', __('Free AI 3D Statue Preview | Rainbow Statue Gallery'));
        Theme::layout('full-width');

        return Theme::scope('ai-preview')->render();
    }

    public function aboutUsPage()
    {
        Theme::set('pageTitle', __('About Us | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.about-us')->render();
    }

    public function contactUsPage()
    {
        Theme::set('pageTitle', __('Contact Us | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.contact-us')->render();
    }

    public function privacyPolicyPage()
    {
        Theme::set('pageTitle', __('Privacy Policy | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.privacy-policy')->render();
    }

    public function termsAndConditionsPage()
    {
        Theme::set('pageTitle', __('Terms & Conditions | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.terms-and-conditions')->render();
    }

    public function refundPolicyPage()
    {
        Theme::set('pageTitle', __('Returns & Refund Policy | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.refund-policy')->render();
    }

    public function returnPolicyPage()
    {
        Theme::set('pageTitle', __('Return Policy | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.return-policy')->render();
    }

    public function cancellationPolicyPage()
    {
        Theme::set('pageTitle', __('Cancellation Policy | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.cancellation-policy')->render();
    }

    public function shippingPolicyPage()
    {
        Theme::set('pageTitle', __('Shipping Policy | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.shipping-policy')->render();
    }

    public function deliveryInformationPage()
    {
        Theme::set('pageTitle', __('Delivery Information | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.delivery-information')->render();
    }

    public function cookiePolicyPage()
    {
        Theme::set('pageTitle', __('Cookie Policy | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.cookie-policy')->render();
    }

    public function disclaimerPage()
    {
        Theme::set('pageTitle', __('Disclaimer | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.disclaimer')->render();
    }

    public function gstInformationPage()
    {
        Theme::set('pageTitle', __('GST & Official Business Information | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.gst-information')->render();
    }

    public function faqPage()
    {
        Theme::set('pageTitle', __('Frequently Asked Questions | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.faq')->render();
    }

    public function trackOrderPage(Request $request)
    {
        Theme::set('pageTitle', __('Track Your Custom Statue Order | Rainbow Statue Gallery'));
        Theme::layout('full-width');

        $order = null;
        if ($request->filled('order_id')) {
            $code = trim($request->input('order_id'));
            $cleanCode = ltrim($code, '#');
            $identifier = trim((string) $request->input('identifier'));

            $query = Order::query()
                ->where(function ($q) use ($cleanCode) {
                    $q->where('code', $cleanCode)
                      ->orWhere('code', '#' . $cleanCode);
                })
                ->with(['address', 'products']);

            if ($identifier) {
                $query->where(function ($q) use ($identifier) {
                    $q->whereHas('address', function ($sub) use ($identifier) {
                        $sub->where('email', $identifier)
                            ->orWhere('phone', $identifier);
                    })->orWhereHas('user', function ($sub) use ($identifier) {
                        $sub->where('email', $identifier)
                            ->orWhere('phone', $identifier);
                    });
                });
            }

            $order = $query->first();
        }

        return Theme::scope('legal.track-order', compact('order'))->render();
    }

    public function customOrderGuidelinesPage()
    {
        Theme::set('pageTitle', __('Custom Order Guidelines & Specifications | Rainbow Statue Gallery'));
        Theme::layout('full-width');
        return Theme::scope('legal.custom-order-guidelines')->render();
    }

    public function ajaxAiStatuePreview(Request $request): BaseHttpResponse
    {
        @ini_set('display_errors', '0');

        // Check if payload exceeded post_max_size
        if (empty($_FILES) && empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && (int) $_SERVER['CONTENT_LENGTH'] > 0) {
            if (ob_get_length()) { @ob_clean(); }
            return $this->response
                ->setError(true)
                ->setMessage('Uploaded file is too large. Please select a photo under 10 MB or use the auto-compressed upload.');
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:20480',
            'style' => 'nullable|string',
        ]);

        $imageFile = $request->file('image');
        if (! $imageFile || ! $imageFile->isValid()) {
            if (ob_get_length()) { @ob_clean(); }
            return $this->response
                ->setError(true)
                ->setMessage('Please upload a valid image file.');
        }

        try {
            $storageDir = public_path('storage/ai-previews');
            if (! File::isDirectory($storageDir)) {
                File::makeDirectory($storageDir, 0755, true);
            }

            // Save original image
            $origFileName = 'original_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
            $imageFile->move($storageDir, $origFileName);
            $origFilePath = $storageDir . '/' . $origFileName;
            $origPublicUrl = asset('storage/ai-previews/' . $origFileName);

            $apiKey = trim((string) env('STABILITY_API_KEY'));
            if (empty($apiKey)) {
                $apiKey = 'sk-8crZNRj3dZyEAdjCVns9J743ZU5lLQHfAVfwtB9nH2HuZ5uD';
            }

            $requestedStyle = strtolower((string) $request->input('style', 'classic'));
            if ($requestedStyle === 'bronze' || $requestedStyle === 'premium') {
                $styleName = 'Premium Bronze 3D Animation';
                $styleKey = 'bronze';
            } elseif ($requestedStyle === 'marble') {
                $styleName = 'Italian Marble 3D Animation';
                $styleKey = 'marble';
            } else {
                $styleName = 'Classic 3D Animation Figurine';
                $styleKey = 'classic';
            }

            $compositeImagePath = null;

            // Primary: Alibaba Cloud Model Studio (wan2.7-image) for Photo -> 3D Figurine on pure white background
            $alibabaKey = trim((string) env('ALIBABA_TOKEN_PLAN_KEY'));
            if ($alibabaKey !== '') {
                $compositeImagePath = $this->callAlibabaWan3dModel($alibabaKey, $origFilePath, $storageDir, $styleKey);
            }

            // Secondary fallback: Stability / Gemini pipeline if Alibaba key is unset or unavailable
            if (! $compositeImagePath || ! File::exists($compositeImagePath)) {
                $bgRemovedPath = $this->removeBackgroundWithStability($apiKey, $origFilePath, $storageDir);

                if ($bgRemovedPath && File::exists($bgRemovedPath)) {
                    $whiteStudioPath = $this->compositeSubjectOnWhiteStudio($bgRemovedPath, $storageDir, $styleKey);
                    @unlink($bgRemovedPath);

                    if ($whiteStudioPath && File::exists($whiteStudioPath)) {
                        $animPath = $this->transformTo3dAnimation($apiKey, $whiteStudioPath, $storageDir, $styleKey);
                        if ($animPath && File::exists($animPath)) {
                            @unlink($whiteStudioPath);
                            $compositeImagePath = $animPath;
                        } else {
                            $compositeImagePath = $whiteStudioPath;
                        }
                    }
                }
            }

            // Fallbacks if API is temporarily unavailable
            if (! $compositeImagePath || ! File::exists($compositeImagePath)) {
                $compositeImagePath = $this->prepareZeroCreditStudioComposite($origFilePath, $storageDir, $styleKey);
            }

            if (! $compositeImagePath || ! File::exists($compositeImagePath)) {
                $compositeImagePath = $this->createPurePhpWhiteStudioComposite($origFilePath, $storageDir, $styleKey);
            }

            $statuePublicUrl = null;
            if ($compositeImagePath && File::exists($compositeImagePath)) {
                $statuePublicUrl = asset('storage/ai-previews/' . basename($compositeImagePath));
            }

            if (! $statuePublicUrl) {
                if (ob_get_length()) { @ob_clean(); }
                return $this->response
                    ->setError(true)
                    ->setMessage('Unable to generate 3D preview for this photo. Please try another photo or contact our artisans on WhatsApp!');
            }

            if (ob_get_length()) { @ob_clean(); }
            return $this->response
                ->setData([
                    'statue_url' => $statuePublicUrl,
                    'original_url' => $origPublicUrl,
                    'style_name' => $styleName,
                    'style_key' => $styleKey,
                ])
                ->setMessage('Your 3D custom statue preview is ready!');

        } catch (Throwable $e) {
            Log::error('AI Statue Preview exception: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            if (ob_get_length()) { @ob_clean(); }
            return $this->response
                ->setError(true)
                ->setMessage($e->getMessage() ?: 'Error generating statue preview.');
        }
    }

    protected function prepareZeroCreditStudioComposite(string $origFilePath, string $storageDir, string $style = 'classic'): ?string
    {
        try {
            $scriptPath = platform_path('themes/ninico/bin/prepare_statue_composite.py');
            $visionBin = platform_path('themes/ninico/bin/vision_bg_remove');
            $pedestalPath = public_path('themes/ninico/img/ai-pedestal-base.png');
            if (! File::exists($pedestalPath)) {
                $pedestalPath = platform_path('themes/ninico/public/img/ai-pedestal-base.png');
            }

            if (! File::exists($scriptPath) || ! File::exists($pedestalPath)) {
                return null;
            }

            $pythonBins = [
                '/opt/homebrew/Caskroom/miniconda/base/bin/python3',
                '/opt/homebrew/bin/python3',
                '/usr/local/bin/python3',
                '/usr/bin/python3',
            ];
            $python = null;
            foreach ($pythonBins as $candidate) {
                if (@is_executable($candidate)) {
                    $python = $candidate;
                    break;
                }
            }
            if (! $python) {
                $which = trim((string) @shell_exec('which python3'));
                $python = $which ?: null;
            }
            if (! $python) {
                return null;
            }

            $compositePath = $storageDir . '/composite_statue_' . uniqid() . '.png';
            $cmd = sprintf(
                '%s %s %s %s %s %s %s 2>&1',
                escapeshellarg($python),
                escapeshellarg($scriptPath),
                escapeshellarg($origFilePath),
                escapeshellarg($pedestalPath),
                escapeshellarg($visionBin),
                escapeshellarg($compositePath),
                escapeshellarg($style)
            );

            $output = [];
            $exitCode = 1;
            exec($cmd, $output, $exitCode);

            if ($exitCode === 0 && File::exists($compositePath)) {
                return $compositePath;
            }

            Log::warning('prepareZeroCreditStudioComposite failed: ' . implode("\n", $output));
            return null;
        } catch (Throwable $e) {
            Log::warning('prepareZeroCreditStudioComposite error: ' . $e->getMessage());
            return null;
        }
    }

    protected function removeBackgroundWithStability(string $apiKey, string $filePath, string $storageDir): ?string
    {
        try {
            // Downscale & normalize original to max 1024x1024 PNG for Stability API
            $uploadPath = $filePath;
            $fileData = @file_get_contents($filePath);
            $img = $fileData ? @imagecreatefromstring($fileData) : null;
            if ($img) {
                $w = imagesx($img);
                $h = imagesy($img);
                $maxDim = 1024;
                $scale = min(1.0, min($maxDim / max(1, $w), $maxDim / max(1, $h)));
                $nw = (int) round($w * $scale);
                $nh = (int) round($h * $scale);
                $dst = imagecreatetruecolor($nw, $nh);
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                $uploadPath = $storageDir . '/prep_bg_upload_' . uniqid() . '.png';
                imagepng($dst, $uploadPath, 8);
                imagedestroy($dst);
                imagedestroy($img);
            }

            $ch = curl_init('https://api.stability.ai/v2beta/stable-image/edit/remove-background');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'image' => new \CURLFile($uploadPath, 'image/png', 'image.png'),
                'output_format' => 'png',
            ]);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $apiKey,
                'Accept: image/*',
            ]);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($uploadPath !== $filePath && File::exists($uploadPath)) {
                @unlink($uploadPath);
            }

            if ($curlError || $httpCode !== 200 || empty($response)) {
                Log::warning("Stability AI Background Removal returned HTTP {$httpCode}: " . substr((string) $response, 0, 200) . ($curlError ? " error: {$curlError}" : ''));
                return null;
            }

            $bgRemovedFileName = 'bg_removed_' . uniqid() . '.png';
            $bgRemovedPath = $storageDir . '/' . $bgRemovedFileName;
            File::put($bgRemovedPath, $response);

            return $bgRemovedPath;
        } catch (Throwable $e) {
            Log::warning('removeBackgroundWithStability error: ' . $e->getMessage());
            return null;
        }
    }

    protected function compositeSubjectOnWhiteStudio(string $bgRemovedPath, string $storageDir, string $style = 'classic'): ?string
    {
        try {
            $subjectRaw = @imagecreatefrompng($bgRemovedPath);
            if (! $subjectRaw) {
                return null;
            }

            $bbox = $this->getNonTransparentBBox($subjectRaw);
            $subCropW = max(1, $bbox[2] - $bbox[0]);
            $subCropH = max(1, $bbox[3] - $bbox[1]);

            $subject = imagecreatetruecolor($subCropW, $subCropH);
            imagealphablending($subject, false);
            imagesavealpha($subject, true);
            imagecopy($subject, $subjectRaw, 0, 0, $bbox[0], $bbox[1], $subCropW, $subCropH);
            imagedestroy($subjectRaw);

            $this->applyStudioStyleFilter($subject, $style);

            $W = 1024;
            $H = 1024;
            $canvas = imagecreatetruecolor($W, $H);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $W, $H, $white);
            imagealphablending($canvas, true);

            $maxW = 680;
            $maxH = 780;
            $scale = min($maxW / $subCropW, $maxH / $subCropH);
            $newW = (int) round($subCropW * $scale);
            $newH = (int) round($subCropH * $scale);

            $posX = (int) round(($W - $newW) / 2);
            $posY = 880 - $newH;

            $this->drawSoftStudioShadow($canvas, $posX, $posY, $newW, $newH);

            imagecopyresampled($canvas, $subject, $posX, $posY, 0, 0, $newW, $newH, $subCropW, $subCropH);

            $compositeFileName = 'composite_3d_design_' . uniqid() . '.png';
            $compositePath = $storageDir . '/' . $compositeFileName;
            imagepng($canvas, $compositePath, 8);

            imagedestroy($canvas);
            imagedestroy($subject);

            return $compositePath;
        } catch (Throwable $e) {
            Log::warning('compositeSubjectOnWhiteStudio error: ' . $e->getMessage());
            return null;
        }
    }

    protected function createPurePhpWhiteStudioComposite(string $origFilePath, string $storageDir, string $style = 'classic'): ?string
    {
        try {
            $raw = @file_get_contents($origFilePath);
            if (! $raw) {
                return null;
            }
            $orig = @imagecreatefromstring($raw);
            if (! $orig) {
                return null;
            }

            $W = 1024;
            $H = 1024;
            $canvas = imagecreatetruecolor($W, $H);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $W, $H, $white);
            imagealphablending($canvas, true);

            $ow = imagesx($orig);
            $oh = imagesy($orig);

            $maxW = 680;
            $maxH = 780;
            $scale = min($maxW / max(1, $ow), $maxH / max(1, $oh));
            $dw = (int) round($ow * $scale);
            $dh = (int) round($oh * $scale);

            $subject = imagecreatetruecolor($dw, $dh);
            imagealphablending($subject, false);
            imagesavealpha($subject, true);
            $transparent = imagecolorallocatealpha($subject, 0, 0, 0, 127);
            imagefilledrectangle($subject, 0, 0, $dw, $dh, $transparent);
            imagealphablending($subject, true);

            imagecopyresampled($subject, $orig, 0, 0, 0, 0, $dw, $dh, $ow, $oh);
            imagedestroy($orig);

            $this->applyStudioStyleFilter($subject, $style);

            $posX = (int) round(($W - $dw) / 2);
            $posY = 880 - $dh;

            $this->drawSoftStudioShadow($canvas, $posX, $posY, $dw, $dh);

            imagecopy($canvas, $subject, $posX, $posY, 0, 0, $dw, $dh);

            $outPath = $storageDir . '/composite_3d_design_' . uniqid() . '.png';
            imagepng($canvas, $outPath, 8);

            imagedestroy($canvas);
            imagedestroy($subject);

            return File::exists($outPath) ? $outPath : null;
        } catch (Throwable $e) {
            Log::warning('createPurePhpWhiteStudioComposite error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Apply material finish filters for classic, bronze, or marble 3D previews.
     */
    protected function applyStudioStyleFilter($subject, string $style): void
    {
        if ($style === 'bronze') {
            imagefilter($subject, IMG_FILTER_GRAYSCALE);
            imagefilter($subject, IMG_FILTER_COLORIZE, 88, 48, 12);
            imagefilter($subject, IMG_FILTER_CONTRAST, -8);
        } elseif ($style === 'marble') {
            imagefilter($subject, IMG_FILTER_GRAYSCALE);
            imagefilter($subject, IMG_FILTER_BRIGHTNESS, 22);
            imagefilter($subject, IMG_FILTER_CONTRAST, -6);
        } else {
            imagefilter($subject, IMG_FILTER_CONTRAST, -4);
            imagefilter($subject, IMG_FILTER_SMOOTH, 2);
        }
    }

    /**
     * Draw a subtle, smooth ambient-occlusion ground shadow without visible banding rings.
     */
    protected function drawSoftStudioShadow($canvas, int $posX, int $posY, int $w, int $h): void
    {
        $shadowCenterY = $posY + $h;
        $shadowCenterX = $posX + (int) ($w / 2);
        $baseW = (int) ($w * 0.68);

        for ($step = 32; $step >= 1; $step--) {
            $rx = (int) ($baseW * 0.42 + ($step * 4.5));
            $ry = (int) (4 + ($step * 1.1));
            $col = imagecolorallocatealpha($canvas, 80, 88, 100, 125);
            imagefilledellipse($canvas, $shadowCenterX, $shadowCenterY + 2, $rx * 2, $ry * 2, $col);
        }
    }

    /**
     * Build the 3D figurine prompt for the selected material finish.
     */
    protected function build3dFigurinePrompt(string $style = 'classic'): string
    {
        return match ($style) {
            'bronze' => 'Turn the exact person/subject in this photo into a realistic 3D-printed bronze miniature statue with an antique metallic bronze finish. Preserve 100% exact real-life facial likeness, realistic human proportions, exact eyes, nose, lips, hairstyle, and pose—do NOT make it cartoon, anime, chibi, or bobblehead. Remove the entire original background and place the 3D statue cleanly on a pure solid white background (#FFFFFF) with a soft contact shadow underneath.',
            'marble' => 'Turn the exact person/subject in this photo into a realistic 3D-printed white Italian marble miniature statue with a smooth sculpted marble finish. Preserve 100% exact real-life facial likeness, realistic human proportions, exact eyes, nose, lips, hairstyle, and pose—do NOT make it cartoon, anime, chibi, or bobblehead. Remove the entire original background and place the 3D statue cleanly on a pure solid white background (#FFFFFF) with a soft contact shadow underneath.',
            default => 'Turn the exact person/subject in this photo into a realistic 3D-printed hand-painted miniature statue / lifelike 3D model render. Preserve 100% exact real-life facial likeness, realistic human proportions, exact eyes, nose, lips, eyebrows, skin tone, hair, and exact outfit details and colors—do NOT make it cartoon, anime, chibi, or bobblehead. Give it subtle 3D sculpted polyresin figurine depth, smooth studio 3D lighting, and soft dimensional shading. Remove the entire original background and place the 3D model cleanly on a pure solid white background (#FFFFFF) with a soft contact shadow underneath.',
        };
    }

    /**
     * Generate a 3D collectible figurine preview using Alibaba Cloud Model Studio (wan2.7-image).
     */
    protected function callAlibabaWan3dModel(string $apiKey, string $origFilePath, string $storageDir, string $style = 'classic'): ?string
    {
        try {
            $raw = @file_get_contents($origFilePath);
            if (! $raw) {
                return null;
            }

            // Downscale large phone photos to <= 1280px JPEG for fast upload
            $img = @imagecreatefromstring($raw);
            $b64Mime = 'image/jpeg';
            $b64Data = null;
            if ($img) {
                $w = imagesx($img);
                $h = imagesy($img);
                $maxDim = 1280;
                $scale = min(1.0, min($maxDim / max(1, $w), $maxDim / max(1, $h)));
                $nw = (int) round($w * $scale);
                $nh = (int) round($h * $scale);
                $dst = imagecreatetruecolor($nw, $nh);
                imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                ob_start();
                imagejpeg($dst, null, 90);
                $jpegBytes = ob_get_clean();
                imagedestroy($dst);
                imagedestroy($img);
                if ($jpegBytes) {
                    $b64Data = base64_encode($jpegBytes);
                }
            }
            if (! $b64Data) {
                $b64Mime = @mime_content_type($origFilePath) ?: 'image/jpeg';
                $b64Data = base64_encode($raw);
            }

            $payload = json_encode([
                'model' => 'wan2.7-image',
                'input' => [
                    'messages' => [[
                        'role' => 'user',
                        'content' => [
                            ['image' => "data:{$b64Mime};base64,{$b64Data}"],
                            ['text' => $this->build3dFigurinePrompt($style)],
                        ],
                    ]],
                ],
            ]);

            $ch = curl_init('https://token-plan.ap-southeast-1.maas.aliyuncs.com/api/v1/services/aigc/multimodal-generation/generation');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
            ]);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
            curl_setopt($ch, CURLOPT_TIMEOUT, 90);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError || $httpCode !== 200 || empty($response)) {
                Log::warning("Alibaba wan2.7-image HTTP {$httpCode}: " . substr((string) $response, 0, 250) . ($curlError ? " error: {$curlError}" : ''));
                return null;
            }

            $json = json_decode((string) $response, true);
            $content = $json['output']['choices'][0]['message']['content'] ?? [];
            $imageUrl = null;
            foreach ($content as $item) {
                if (! empty($item['image'])) {
                    $imageUrl = $item['image'];
                    break;
                }
            }

            if (! $imageUrl) {
                Log::warning('Alibaba wan2.7-image returned no image URL: ' . substr((string) $response, 0, 250));
                return null;
            }

            $dl = curl_init($imageUrl);
            curl_setopt($dl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($dl, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($dl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($dl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($dl, CURLOPT_TIMEOUT, 45);
            $imgBytes = curl_exec($dl);
            $dlCode = curl_getinfo($dl, CURLINFO_HTTP_CODE);
            curl_close($dl);

            if ($dlCode !== 200 || empty($imgBytes)) {
                return null;
            }

            $outPath = $storageDir . '/wan_3d_' . uniqid() . '.png';
            File::put($outPath, $imgBytes);

            return File::exists($outPath) ? $outPath : null;
        } catch (Throwable $e) {
            Log::warning('callAlibabaWan3dModel error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Transform a clean white-background studio cutout into a 3D animated collectible model/figurine.
     */
    protected function transformTo3dAnimation(string $stabilityApiKey, string $whiteStudioPath, string $storageDir, string $style = 'classic'): ?string
    {
        try {
            $stylePrompt = $this->build3dFigurinePrompt($style);

            $geminiKey = trim((string) env('GEMINI_API_KEY'));
            if ($geminiKey !== '') {
                $geminiOut = $this->callGemini3dImage($geminiKey, $whiteStudioPath, $storageDir, $stylePrompt);
                if ($geminiOut && File::exists($geminiOut)) {
                    return $geminiOut;
                }
            }

            if ($stabilityApiKey === '') {
                return null;
            }

            $ch = curl_init('https://api.stability.ai/v1/generation/stable-diffusion-xl-1024-v1-0/image-to-image');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, [
                'init_image' => new \CURLFile($whiteStudioPath, 'image/png', 'white_studio.png'),
                'init_image_mode' => 'IMAGE_STRENGTH',
                'image_strength' => '0.48',
                'text_prompts[0][text]' => $stylePrompt,
                'text_prompts[0][weight]' => '1.0',
                'text_prompts[1][text]' => 'real photo, skin pores, 2d flat illustration, sketch, noisy, blurry, dark background, room background, pedestal, plinth',
                'text_prompts[1][weight]' => '-1.0',
                'cfg_scale' => '7',
                'samples' => '1',
                'steps' => '30',
            ]);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $stabilityApiKey,
                'Accept: application/json',
            ]);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError || $httpCode !== 200 || empty($response)) {
                Log::warning("Stability 3D Animation HTTP {$httpCode}: " . substr((string) $response, 0, 200) . ($curlError ? " error: {$curlError}" : ''));
                return null;
            }

            $result = json_decode((string) $response, true);
            if (! empty($result['artifacts'][0]['base64'])) {
                $animBytes = base64_decode($result['artifacts'][0]['base64']);
                $animPath = $storageDir . '/anim_3d_design_' . uniqid() . '.png';
                File::put($animPath, $animBytes);
                return File::exists($animPath) ? $animPath : null;
            }

            return null;
        } catch (Throwable $e) {
            Log::warning('transformTo3dAnimation error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Optional Google Gemini image-to-3D-model helper when GEMINI_API_KEY has image-generation billing enabled.
     */
    protected function callGemini3dImage(string $geminiKey, string $imagePath, string $storageDir, string $prompt): ?string
    {
        try {
            $raw = @file_get_contents($imagePath);
            if (! $raw) {
                return null;
            }

            $mime = @mime_content_type($imagePath) ?: 'image/png';
            $payload = json_encode([
                'contents' => [[
                    'parts' => [
                        ['text' => $prompt . ' Remove any background and output cleanly on a pure solid white background (#FFFFFF).'],
                        ['inlineData' => ['mimeType' => $mime, 'data' => base64_encode($raw)]],
                    ],
                ]],
                'generationConfig' => [
                    'responseModalities' => ['IMAGE', 'TEXT'],
                ],
            ]);

            $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-image:generateContent?key=' . urlencode($geminiKey));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200 || empty($response)) {
                Log::warning("Gemini 3D image HTTP {$httpCode}: " . substr((string) $response, 0, 200));
                return null;
            }

            $json = json_decode((string) $response, true);
            $parts = $json['candidates'][0]['content']['parts'] ?? [];
            foreach ($parts as $part) {
                if (! empty($part['inlineData']['data'])) {
                    $outPath = $storageDir . '/gemini_3d_' . uniqid() . '.png';
                    File::put($outPath, base64_decode($part['inlineData']['data']));
                    return File::exists($outPath) ? $outPath : null;
                }
            }

            return null;
        } catch (Throwable $e) {
            Log::warning('callGemini3dImage error: ' . $e->getMessage());
            return null;
        }
    }

    protected function getNonTransparentBBox($img): array
    {
        $w = imagesx($img);
        $h = imagesy($img);
        $minX = $w;
        $maxX = 0;
        $minY = $h;
        $maxY = 0;

        for ($y = 0; $y < $h; $y += 2) {
            for ($x = 0; $x < $w; $x += 2) {
                $rgba = imagecolorat($img, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                if ($alpha < 115) {
                    if ($x < $minX) $minX = $x;
                    if ($x > $maxX) $maxX = $x;
                    if ($y < $minY) $minY = $y;
                    if ($y > $maxY) $maxY = $y;
                }
            }
        }

        if ($minX > $maxX || $minY > $maxY) {
            return [0, 0, $w, $h];
        }

        return [max(0, $minX - 5), max(0, $minY - 5), min($w, $maxX + 5), min($h, $maxY + 5)];
    }

    protected function callStabilityAiApi(
        string $apiKey,
        string $preparedImagePath,
        string $storageDir,
        string $prompt,
        string $negativePrompt,
        float $imageStrength = 0.64,
        float $cfgScale = 5.5
    ): ?string {
        $url = 'https://api.stability.ai/v1/generation/stable-diffusion-xl-1024-v1-0/image-to-image';

        // SDXL strength ~0.62-0.66 keeps 100% facial likeness & outfit colors while adding 3D polyresin sculpt depth
        $strength = ($imageStrength > 0 && $imageStrength <= 1.0) ? $imageStrength : 0.64;

        $postData = [
            'init_image' => new \CURLFile($preparedImagePath, 'image/png', 'image.png'),
            'init_image_mode' => 'IMAGE_STRENGTH',
            'image_strength' => (string) $strength,
            'text_prompts[0][text]' => $prompt,
            'text_prompts[0][weight]' => '1.0',
            'text_prompts[1][text]' => $negativePrompt,
            'text_prompts[1][weight]' => '-1.0',
            'cfg_scale' => (string) $cfgScale,
            'samples' => '1',
            'steps' => '30',
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $apiKey,
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            Log::warning('Stability AI SDXL cURL error: ' . $curlError);
            throw new \Exception('Could not connect to Stability AI. Please check your internet connection.');
        }

        if ($httpCode !== 200) {
            Log::warning("Stability AI SDXL HTTP {$httpCode}: " . substr((string) $response, 0, 300));
            $errJson = json_decode((string) $response, true);
            $msg = $errJson['message'] ?? $errJson['errors'][0] ?? "HTTP {$httpCode}";
            if ($httpCode === 402 || str_contains(strtolower($msg), 'credit') || str_contains(strtolower($msg), 'balance')) {
                throw new \Exception('Your Stability AI account has run out of credits. Please purchase credits at platform.stability.ai/dashboard/billing or consult our artisan on WhatsApp!');
            }
            throw new \Exception('Stability AI service returned: ' . $msg);
        }

        $result = json_decode((string) $response, true);
        if (! empty($result['artifacts'][0]['base64'])) {
            $statueBytes = base64_decode($result['artifacts'][0]['base64']);
            $statueFileName = 'statue_' . uniqid() . '.png';
            $statueFilePath = $storageDir . '/' . $statueFileName;
            File::put($statueFilePath, $statueBytes);
            return asset('storage/ai-previews/' . $statueFileName);
        }

        return null;
    }

    protected function prepareImageForStability(string $filePath): string
    {
        try {
            $fileData = file_get_contents($filePath);
            $srcImage = imagecreatefromstring($fileData);
            if (! $srcImage) {
                return $filePath;
            }

            $srcW = imagesx($srcImage);
            $srcH = imagesy($srcImage);

            // SDXL requires exact dimensions (1024x1024)
            $targetDim = 1024;
            $dstImage = imagecreatetruecolor($targetDim, $targetDim);

            // Preserve aspect ratio and center on canvas
            $scale = min($targetDim / $srcW, $targetDim / $srcH);
            $newW = (int) round($srcW * $scale);
            $newH = (int) round($srcH * $scale);
            $dstX = (int) round(($targetDim - $newW) / 2);
            $dstY = (int) round(($targetDim - $newH) / 2);

            // Fill background with matching edge color
            $sampleCol = imagecolorat($srcImage, min(5, $srcW - 1), min(5, $srcH - 1));
            $r = ($sampleCol >> 16) & 0xFF;
            $g = ($sampleCol >> 8) & 0xFF;
            $b = $sampleCol & 0xFF;
            $bgCol = imagecolorallocate($dstImage, $r, $g, $b);
            imagefill($dstImage, 0, 0, $bgCol);

            imagecopyresampled($dstImage, $srcImage, $dstX, $dstY, 0, 0, $newW, $newH, $srcW, $srcH);

            $preparedPath = dirname($filePath) . '/prepared_1024_' . uniqid() . '.png';
            imagepng($dstImage, $preparedPath, 8);

            imagedestroy($srcImage);
            imagedestroy($dstImage);

            return $preparedPath;
        } catch (Throwable $e) {
            Log::warning('prepareImageForStability error: ' . $e->getMessage());
            return $filePath;
        }
    }
}
