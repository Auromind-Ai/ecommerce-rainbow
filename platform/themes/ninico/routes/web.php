<?php

use Botble\Theme\Facades\Theme;
use Illuminate\Support\Facades\Route;
use Theme\Ninico\Http\Controllers\NinicoController;

Route::group(['controller' => NinicoController::class, 'middleware' => ['web', 'core']], function () {
    // AI Statue Preview
    Route::get('ai-preview', 'aiPreviewPage')->name('public.ai-preview');
    Route::get('ai-statue-preview', 'aiPreviewPage')->name('public.ai-statue-preview');
    Route::post('ajax/custom-order-request', 'ajaxSubmitCustomOrder')->name('public.ajax.custom-order-request');
    Route::post('ajax/ai-statue-preview', 'ajaxAiStatuePreview')->name('public.ajax.ai-statue-preview');

    // Official Legal & Information Pages
    Route::get('about-us', 'aboutUsPage')->name('public.about-us');
    Route::get('about', 'aboutUsPage')->name('public.about');
    Route::get('contact-us', 'contactUsPage')->name('public.contact-us');
    Route::get('contact', 'contactUsPage')->name('public.contact');
    Route::get('privacy-policy', 'privacyPolicyPage')->name('public.privacy-policy');
    Route::get('terms-and-conditions', 'termsAndConditionsPage')->name('public.terms-and-conditions');
    Route::get('refund-policy', 'refundPolicyPage')->name('public.refund-policy');
    Route::get('return-policy', 'returnPolicyPage')->name('public.return-policy');
    Route::get('cancellation-policy', 'cancellationPolicyPage')->name('public.cancellation-policy');
    Route::get('shipping-policy', 'shippingPolicyPage')->name('public.shipping-policy');
    Route::get('delivery-information', 'deliveryInformationPage')->name('public.delivery-information');
    Route::get('cookie-policy', 'cookiePolicyPage')->name('public.cookie-policy');
    Route::get('disclaimer', 'disclaimerPage')->name('public.disclaimer');
    Route::get('gst-information', 'gstInformationPage')->name('public.gst-information');
    Route::get('faq', 'faqPage')->name('public.faq');
    Route::get('faqs', 'faqPage')->name('public.faqs');
    Route::get('track-order', 'trackOrderPage')->name('public.track-order');
    Route::get('custom-order-guidelines', 'customOrderGuidelinesPage')->name('public.custom-order-guidelines');

    Route::group(apply_filters(BASE_FILTER_GROUP_PUBLIC_ROUTE, []), function () {
        Route::group(['prefix' => 'ajax', 'as' => 'public.ajax.'], function () {
            Route::get('products', 'ajaxGetProducts')->name('products');
            Route::get('cart', 'ajaxCart')->name('cart');
            Route::get('search-products', 'ajaxSearchProducts')->name('search-products');
        });
    });
});

Theme::routes();
