<?php

use App\Models\AppSetting;
use App\Models\BusinessSettingModel;
use App\Models\Order;
use App\Models\Product;
use App\Models\SmsConfig;
use App\Services\CartService;

if (!function_exists('productPrice')) {
    function productPrice($productId)
    {
        $product = Product::with('variations')->find($productId);

        if (!$product) {
            return 0;
        }

        if ($product->variations->count() > 0) {
            return $product->variations->min('price');
        }

        return $product->price;
    }
}

if (!function_exists('previousPrice')) {
    function previousPrice($productId)
    {
        $product = Product::with('variations')->find($productId);

        if (!$product) {
            return 0;
        }

        $currentPrice = productPrice($productId);

        $discountType = strtolower(trim((string) $product->discount_type));
        $discount = (float) ($product->discount ?? 0);

        if ($discount <= 0 || $discountType === '') {
            return (int) round($currentPrice);
        }

        if ($discountType === 'flat') {
            $prevPrice = $currentPrice + $discount;
        } elseif ($discountType == 'percentage') {
            if ($discount >= 100) {
                return (int) round($currentPrice);
            }
            $prevPrice = $currentPrice * (1 + ($discount / 100));
        } else {
            return (int) round($currentPrice);
        }

        return (int) round($prevPrice);
    }
}

if (!function_exists('productStock')) {
    function productStock($productId)
    {
        $product = Product::with('variations')->find($productId);

        if (!$product) {
            return 0;
        }

        if ($product->variations->count() > 0) {
            return $product->variations->sum('stock');
        }

        return $product->stock;
    }
}

if (!function_exists('setting')) {
    function setting()
    {
        static $setting;

        if (!$setting) {

            // Default values
            $default = [
                'name' => 'DevHunter ',
                'email' => 'mhabuesa@mail.com',
                'phone' => '01706944396',
                'whatsapp' => null,
                'address' => 'Dhaka-1217',
                'powered' => 'Dev Hunter',
                'header_logo' => null,
                'footer_logo' => null,
                'favicon' => null,
                'invoice' => 'invoice',
            ];

            $dbSetting = BusinessSettingModel::first();
            $appSetting = AppSetting::first();

            if ($dbSetting) {
                // DB data override করবে default কে

                $setting = [
                    'name' => $dbSetting->name ?? 'App Name',
                    'email' => $dbSetting->email ?? 'mhabuesa@mail.com',
                    'phone' => $dbSetting->phone ?? '01706944396',
                    'whatsapp' => $dbSetting->whatsapp ?? null,
                    'address' => $dbSetting->address ?? 'Dhaka-1217',
                    'powered' => $dbSetting->powered ?? 'Dev Hunter',
                    'header_logo' => $dbSetting->header_logo ?? null,
                    'footer_logo' => $dbSetting->footer_logo ?? null,
                    'favicon' => $dbSetting->favicon ?? null,
                    'invoice' => $appSetting->invoice ?? 'invoice',
                ];

                $setting = (object) array_merge($default, $setting);
            } else {
                // DB না থাকলে default object return
                $setting = (object) $default;
            }
        }

        return $setting;
    }
}

if (!function_exists('ordersCount')) {
    function ordersCount($status)
    {
        $request = request();
        $counts = $request->attributes->get('admin_order_counts');

        if ($counts === null) {
            $counts = Order::query()
                ->selectRaw('order_status, COUNT(*) AS aggregate')
                ->groupBy('order_status')
                ->pluck('aggregate', 'order_status')
                ->all();
            $counts['all'] = array_sum($counts);
            $request->attributes->set('admin_order_counts', $counts);
        }

        return $counts[$status] ?? 0;
    }
}

if (!function_exists('smsSetting')) {
    function smsSetting()
    {
        static $smsSetting;

        if ($smsSetting === null) {
            // Model e kono data na thakleo null return korbe, error dibe na
            $smsSetting = SmsConfig::first();
        }

        return $smsSetting;
    }
}

if (!function_exists('shortNumber')) {
    function shortNumber($num)
    {
        if ($num >= 1000000) {
            return round($num / 1000000, 1) . 'M';
        } elseif ($num >= 1000) {
            return round($num / 1000, 1) . 'K';
        }
        return $num;
    }
}

if (!function_exists('cartCount')) {
    function cartCount()
    {
        $cart = CartService::count();
        return $cart;
    }
}

if (!function_exists('asset_v')) {
    function asset_v(string $path): string
    {
        $path = ltrim($path, '/');

        $filePath = public_path($path);

        $version = file_exists($filePath)
            ? filemtime($filePath)
            : config('app.asset_version', '1.0.0');

        return asset($path) . '?v=' . $version;
    }
}