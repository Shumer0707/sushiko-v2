<?php

namespace App\Http\Controllers;

use App\Services\DeliveryZoneService;
use Inertia\Inertia;

class PageController extends Controller
{
    /**
     * Страница "О нас"
     */
    public function about()
    {
        return Inertia::render('About', [
            'meta' => [
                'title' => __('seo.about_title'),
                'description' => __('seo.about_description'),
                'image' => asset('images/og-default.jpg'),
            ],
        ]);
    }

    /**
     * Страница корзины
     */
    public function cart(DeliveryZoneService $deliveryZones)
    {
        return Inertia::render('Cart', [
            'meta' => [
                'title' => __('seo.cart_title'),
                'description' => __('seo.cart_description'),
                'image' => asset('images/og-default.jpg'),
            ],
            'deliverySettings' => [
                'freeDeliveryThreshold' => config('shop.free_delivery_amount'),
                'deliveryCost'          => config('shop.delivery_cost', 50),
                'standardDeliveryThreshold' => config('shop.standard_delivery_min_amount', 200),
                'highDeliveryCost' => config('shop.high_delivery_cost', 100),
                'suburbMinimumOrderAmount' => config('shop.suburb_min_order_amount', 395),
                'zones' => $deliveryZones->options(),
            ],
        ]);
    }

    /**
     * Страница техработ
     */
    public function maintenance()
    {
        return Inertia::render('Maintenance', [
            'meta' => [
                'title' => __('seo.maintenance_title'),
                'description' => __('seo.maintenance_description'),
                'image' => asset('images/og-default.jpg'),
            ],
        ]);
    }
}
