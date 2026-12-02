<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\FeaturedProduct;
use App\Models\NavMenu;
use App\Models\Product;
use App\Models\Review;
use App\Models\Subcategory;
use App\Models\Subsubcategory;
use App\Models\TodaysDeal;
use App\Services\CartService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function product($slug)
    {
        if (Product::where('slug', $slug)->doesntExist()) {
            abort(404);
        }

        $product = Product::where('slug', $slug)
            ->with(
                'category',
                'subcategory',
                'brand',
                'meta',
                'galleries',
                'variations',
            )
            ->withReviewCount()
            ->first();

        // Store product in recently viewed
        $this->recentlyViewed($product->id);

        $relatedProduct = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->get();

        $cartCount = CartService::count();

        $banner = Cache::remember('homeBanners', 86400, function () {
            return Banner::where('status', 1)->get();
        });

        $productBanner = $banner->where('type', 'product_banner')->first();

        return view('frontend.product.single', compact(
            'product',
            'relatedProduct',
            'cartCount',
            'productBanner'
        ));
    }

    public function products(Request $request)
    {
        $query = Product::where('status', 'active')
            ->withReviewCount();

        $this->applyPriceFilter($query, $request);

        switch ($request->query('sort')) {
            case 'low':
                $query->orderBy('price', 'asc');
                break;
            case 'high':
                $query->orderBy('price', 'desc');
                break;
            case 'aToz':
                $query->orderBy('name', 'asc');
                break;
            case 'zToa':
                $query->orderBy('name', 'desc');
                break;
            case 'pop':
                $query->withCount('orderDetails')
                    ->orderBy('order_details_count', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->orderBy('id', 'desc')->paginate(20);
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $banner = Banner::where('type', 'product_banner')->first();
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax] = $this->categorySidebarData();
        return view('frontend.product.all_products', compact(
            'categories',
            'brands',
            'priceMax',
            'banner',
            'products'
        ));
    }

    public function ajaxProducts(Request $request)
    {
        try {

            $query = Product::query()
                ->where('status', 'active')
                ->withReviewCount()
                ->with([
                    'orderDetails',
                    'category',
                    'variations.attribute',
                    'variations.attributeValue'
                ]);


            // Category Filter
            if (!empty($request->categories)) {
                $query->whereIn('category_id', $request->categories);
            }


            // Brand Filter
            if (!empty($request->brands)) {
                $query->whereIn('brand_id', $request->brands);
            }


            // Price Filter
            if ($request->filled('min_price') && $request->filled('max_price')) {
                $query->whereBetween('price', [
                    $request->min_price,
                    $request->max_price
                ]);
            }


            // Sorting
            switch ($request->sort) {

                case 'low':
                    $query->orderBy('price', 'asc');
                    break;

                case 'high':
                    $query->orderBy('price', 'desc');
                    break;

                case 'aToz':
                    $query->orderBy('name', 'asc');
                    break;

                case 'zToa':
                    $query->orderBy('name', 'desc');
                    break;

                case 'pop':
                    $query->withCount('orderDetails')
                        ->orderBy('order_details_count', 'desc');
                    break;

                default:
                    $query->latest();
                    break;
            }


            // Pagination
            $products = $query->paginate(21);


            return response()->json([
                'html' => view(
                    'frontend.product.partials.product-list',
                    compact('products')
                )->render(),

                'pagination' => $products
                    ->links('pagination::bootstrap-5')
                    ->render(),
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function category_products(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $query = Product::where('category_id', $category->id)
            ->withReviewCount();
        $this->applyPriceFilter($query, $request);
        $products = $query->paginate(20);
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $category->load(['subcategories' => function ($query) {
            $query->where('status', 1)
                ->select('subcategories.*')
                ->addSelect([
                    'preview_image' => Product::select('image')
                        ->whereColumn('subcategory_id', 'subcategories.id')
                        ->where('status', 'active')
                        ->orderBy('id')
                        ->limit(1),
                ]);
        }]);
        $banner = Banner::where('type', 'product_banner')->where('status', 1)->first();
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax] = $this->categorySidebarData();
        return view('frontend.category.category_product', compact(
            'category',
            'banner',
            'products',
            'categories',
            'brands',
            'priceMax'
        ));
    }

    public function subcategory_products(Request $request, $slug)
    {
        $subcategory = Subcategory::with('category')->where('slug', $slug)->firstOrFail();
        $query = Product::where('subcategory_id', $subcategory->id)
            ->withReviewCount();
        $this->applyPriceFilter($query, $request);
        $products = $query->paginate(20);
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $subcategory->load(['subsubcategories' => function ($query) {
            $query->where('status', 1)
                ->select('subsubcategories.*')
                ->addSelect([
                    'preview_image' => Product::select('image')
                        ->whereColumn('subsubcategory_id', 'subsubcategories.id')
                        ->where('status', 'active')
                        ->orderBy('id')
                        ->limit(1),
                ]);
        }]);
        $category = $subcategory->category;
        $banner = Banner::where('type', 'product_banner')->where('status', 1)->first();
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax] = $this->categorySidebarData();
        return view('frontend.subcategory.subcategory_product', compact(
            'category',
            'subcategory',
            'banner',
            'products',
            'categories',
            'brands',
            'priceMax'
        ));
    }

    public function subsubcategory_products(Request $request, $slug)
    {
        $subsubcategory = Subsubcategory::where('slug', $slug)->firstOrFail();
        $query = Product::where('subsubcategory_id', $subsubcategory->id)
            ->withReviewCount();
        $this->applyPriceFilter($query, $request);
        $products = $query->paginate(20);
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $subsubcategory->load('subcategory.category');
        $subcategory = $subsubcategory->subcategory;
        $category = $subcategory->category;
        $banner = Banner::where('type', 'product_banner')->where('status', 1)->first();
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax] = $this->categorySidebarData();
        return view('frontend.subcategory.subcategory_product', compact(
            'category',
            'subcategory',
            'subsubcategory',
            'banner',
            'products',
            'categories',
            'brands',
            'priceMax'
        ));
    }


    public function brands()
    {
        $brands = Brand::where('status', '1')->orderBy('priority', 'asc')
            ->paginate(14);
        return view('frontend.brand.brand_list', compact('brands'));
    }

    public function brand_product(Request $request, $slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();
        $query = Product::where('brand_id', $brand->id)
            ->withReviewCount();
        $this->applyPriceFilter($query, $request);
        $products = $query->paginate(20);
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $banner = Banner::where('type', 'product_banner')->first();
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax] = $this->categorySidebarData();
        return view('frontend.brand.brand_product', compact(
            'brand',
            'banner',
            'products',
            'categories',
            'brands',
            'priceMax'
        ));
    }

    public function navMenuProducts(Request $request, $slug)
    {
        $navMenu = NavMenu::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $query = Product::where('status', 'active')
            ->whereIn('id', $navMenu->navProducts()->select('product_id'))
            ->withReviewCount();

        $this->applyPriceFilter($query, $request);

        switch ($request->query('sort')) {
            case 'low':
                $query->orderBy('price', 'asc');
                break;
            case 'high':
                $query->orderBy('price', 'desc');
                break;
            case 'aToz':
                $query->orderBy('name', 'asc');
                break;
            case 'zToa':
                $query->orderBy('name', 'desc');
                break;
            case 'pop':
                $query->withCount('orderDetails')
                    ->orderBy('order_details_count', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->orderBy('id', 'desc')->paginate(20);
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $banner = Banner::where('type', 'product_banner')
            ->where('status', 1)
            ->first();
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax] = $this->categorySidebarData();

        return view('frontend.navmenu.navmenu_product', compact(
            'navMenu',
            'banner',
            'products',
            'categories',
            'brands',
            'priceMax'
        ));
    }

    public function supperDeals()
    {
        $productIds = FeaturedProduct::where('status', 1)
            ->latest()
            ->pluck('product_id');

        $products = Product::whereIn('id', $productIds)
            ->latest()
            ->paginate(21);
        $banner = Banner::where('type', 'product_banner')->first();
        return view('frontend.supperDeals.supperDeals_product', compact('banner', 'products'));
    }
    public function todaysDeal()
    {
        $productIds = TodaysDeal::where('status', 1)
            ->latest()
            ->pluck('product_id');

        $products = Product::whereIn('id', $productIds)
            ->latest()
            ->paginate(21);
        $banner = Banner::where('type', 'product_banner')->first();
        return view('frontend.todaysDeal.todaysDeal_product', compact('banner', 'products'));
    }

    public function search_product_ajax(Request $request)
    {
        $query = $request->search;

        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->latest()
            ->take(5)
            ->get();

        return response()->json($products);
    }

    public function search_product(Request $request)
    {
        $query = $request->q;
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->latest()
            ->paginate(21);
        $banner = Banner::where('type', 'product_banner')->first();
        return view('frontend.search.search_page', compact('products', 'banner'));
    }


















    private function recentlyViewed($productId)
    {
        $recentlyViewed = request()->cookie('recently_viewed_products', []);

        if (is_string($recentlyViewed)) {
            $recentlyViewed = json_decode($recentlyViewed, true) ?? [];
        }

        // Remove product if already exists
        $recentlyViewed = array_values(
            array_diff($recentlyViewed, [$productId])
        );

        // Add current product at the beginning
        array_unshift($recentlyViewed, $productId);

        // Keep only latest 10 products
        $recentlyViewed = array_slice($recentlyViewed, 0, 10);

        // Store cookie for 30 days
        cookie()->queue(
            'recently_viewed_products',
            json_encode($recentlyViewed),
            60 * 24 * 30
        );
    }

    private function categorySidebarData(): array
    {
        $categories = Category::where('status', 1)->orderBy('priority', 'asc')
            ->with(['subcategories' => function ($query) {
                $query->where('status', 1)
                    ->with(['subsubcategories' => function ($query) {
                        $query->where('status', 1);
                    }]);
            }])
            ->get(['id', 'name', 'slug']);

        $categories->loadCount('products');

        $subcategoryModels = [];
        $subsubcategoryModels = [];
        foreach ($categories as $category) {
            foreach ($category->subcategories as $subcategory) {
                $subcategoryModels[] = $subcategory;
                foreach ($subcategory->subsubcategories as $subsubcategory) {
                    $subsubcategoryModels[] = $subsubcategory;
                }
            }
        }

        (new EloquentCollection($subcategoryModels))
            ->loadCount('products');
        (new EloquentCollection($subsubcategoryModels))
            ->loadCount('products');

        $brands = Brand::where('status', 1)
            ->orderBy('priority', 'asc')
            ->withCount('products')
            ->get(['id', 'name']);

        $priceMax = max(
            1000,
            (int) ceil((float) Product::max('price') / 1000) * 1000
        );

        return compact('categories', 'brands', 'priceMax');
    }

    private function applyPriceFilter(Builder $query, Request $request): void
    {
        $prices = $request->validate([
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $minPrice = $prices['min_price'] ?? null;
        $maxPrice = $prices['max_price'] ?? null;

        if ($minPrice !== null && $maxPrice !== null && (float) $maxPrice < (float) $minPrice) {
            throw ValidationException::withMessages([
                'max_price' => 'The maximum price must be greater than or equal to the minimum price.',
            ]);
        }

        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
    }

    private function productPageResponse(LengthAwarePaginator $products)
    {
        return response()->json([
            'html' => view('frontend.product.partials.product-items', compact('products'))->render(),
            'hasMore' => $products->hasMorePages(),
        ]);
    }
}