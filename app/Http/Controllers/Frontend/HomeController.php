<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\FeaturedProduct;
use App\Models\NewsletterSubscriber;
use App\Models\Offer;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\Review;
use App\Models\SelectedCategory;
use App\Models\TodaysDeal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $homeBanners = Cache::remember('homeBanners', 86400, function () {
            return Banner::where('status', 1)->get();
        });

        $offers = Offer::where('status', '1')->where('validity_date', '>=', Carbon::now()->format('Y-m-d'))->orderBy('priority', 'asc')->get();
        $customerReviews = Review::where('status', 1)
            ->with('customer:id,name')
            ->latest('created_at')
            ->limit(20)
            ->get();

        // Group by type
        $mainBanners = $homeBanners->where('type', 'main');
        $topBanner = $homeBanners->where('type', 'home_top')->first();
        $middleBanner = $homeBanners->where('type', 'home_middle')->first();
        $bottomBanner = $homeBanners->where('type', 'home_bottom')->first();

        $promoMainBanners = $homeBanners->where('type', 'promo_main');
        $promoMiniBanners = $homeBanners->where('type', 'promo_mini');


        $bestProducts = OrderDetails::query()
            ->selectRaw('product_id, SUM(qty) as total_qty')
            ->whereHas('product') // শুধু যেগুলোর Product আছে
            ->with(['product' => function ($query) {
                $query->withReviewCount();
            }])
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(15)
            ->get();

        // Todays Deal
        $todaysDeals = Cache::remember('todaysDeals', 86400, function () {
            return TodaysDeal::where('status', 1)->with('product')->take(20)->latest()->get();
        });

        // Latest Products
        $latestProducts = Cache::remember('latestProductsWithReviews', 86400, function () {
            return Product::where('status', 'active')
                ->select('id', 'name', 'image', 'price', 'slug', 'category_id')
                ->withReviewCount()
                ->take(15)
                ->latest()
                ->get();
        });

        $categories = Cache::remember('categories', 86400, function () {
            return Category::where('status', 1)
                ->select('id', 'name', 'logo', 'slug')
                ->orderBy('priority', 'asc')
                ->get();
        });

        $shopByConcern = Category::whereRaw('LOWER(name) = ?', [strtolower('Shop by concern')])->first();

        $selectedCategories = Cache::remember('selectedCategoriesWithProductCardData', 86400, function () {
            return SelectedCategory::query()
                ->where('status', '1')
                ->orderBy('priority', 'asc')
                ->with([
                    'category' => function ($q) {
                        $q->where('status', '1');
                    },
                    'category.activeProducts' => function ($query) {
                        $query->withReviewCount();
                    }
                ])
                ->whereHas('category', function ($q) {
                    $q->where('status', '1');
                })
                ->get();
        });



        $recentlyViewed = request()->cookie('recently_viewed_products', []);

        if (is_string($recentlyViewed)) {
            $recentlyViewed = json_decode($recentlyViewed, true) ?? [];
        }

        $recentProducts = Product::whereIn('id', $recentlyViewed)
            ->withReviewCount()->take(15)
            ->get()
            ->sortBy(function ($product) use ($recentlyViewed) {
                return array_search($product->id, $recentlyViewed);
            })
            ->values();

        $brands = Cache::remember('brands', 86400, function () {
            return Brand::where('status', '1')
                ->orderBy('priority', 'asc')
                ->get();
        });

        return view('frontend.home.index', compact(
            'mainBanners',
            'topBanner',
            'shopByConcern',
            'bestProducts',
            'middleBanner',
            'bottomBanner',
            'promoMainBanners',
            'promoMiniBanners',
            'todaysDeals',
            'latestProducts',
            'categories',
            'selectedCategories',
            'recentProducts',
            'customerReviews',
            'brands',
            'offers'
        ));
    }

    public function newsletter_subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        if (NewsletterSubscriber::where('email', $request->email)->exists()) {
            return redirect()->back()->with('error', 'You are already subscribed to the newsletter.');
        }

        try {
            NewsletterSubscriber::create([
                'email' => $request->email,
            ]);

            return redirect()->back()->with('success', 'Subscribed to newsletter successfully.');
        } catch (\Exception $e) {
            Log::error('Newsletter subscription error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while subscribing. Please try again later.');
        }
    }
}