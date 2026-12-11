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
    private const KNOWN_SKIN_TYPES = [
        'anti_aging' => 'Anti Aging',
        'acne_care' => 'Acne care',
        'oily_skin' => 'Oily Skin',
        'dry_skin' => 'Dry Skin',
        'melasma' => 'Melasma',
        'spot' => 'Spot',
    ];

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
            ->where('id', '!=', $product->id)->take(20)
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
        $filters = $this->catalogFilters($request);
        $query = Product::where('status', 'active')
            ->withReviewCount();

        $this->applyCatalogFilters($query, $filters);
        $this->applyCatalogSort($query, $filters['sort']);

        $products = $query->paginate(20);
        $title = $filters['q'] !== ''
            ? 'Search results for: ' . $filters['q']
            : 'Shop';
        $breadcrumbs = [['label' => 'Home', 'url' => route('index')]];
        $breadcrumbs[] = $filters['q'] !== ''
            ? ['label' => 'Search results']
            : ['label' => 'Shop'];

        return $this->catalogPage(
            $request,
            $products,
            $filters,
            $title,
            $breadcrumbs
        );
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
        $filters = $this->catalogFilters($request, [
            'category_ids' => [(int) $category->id],
        ]);
        $query = Product::where('status', 'active')
            ->withReviewCount();
        $this->applyCatalogFilters($query, $filters);
        $this->applyCatalogSort($query, $filters['sort']);
        $products = $query->paginate(20);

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

        return $this->catalogPage(
            $request,
            $products,
            $filters,
            $category->name,
            [['label' => 'Home', 'url' => route('index')], ['label' => $category->name]],
            ['category' => $category],
            $category->subcategories,
            'subcategory'
        );
    }

    public function subcategory_products(Request $request, $slug)
    {
        $subcategory = Subcategory::with('category')->where('slug', $slug)->firstOrFail();
        $filters = $this->catalogFilters($request, [
            'category_ids' => [(int) $subcategory->category_id],
            'subcategory_ids' => [(int) $subcategory->id],
        ]);
        $query = Product::where('status', 'active')
            ->withReviewCount();
        $this->applyCatalogFilters($query, $filters);
        $this->applyCatalogSort($query, $filters['sort']);
        $products = $query->paginate(20);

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

        return $this->catalogPage(
            $request,
            $products,
            $filters,
            $subcategory->name,
            [
                ['label' => 'Home', 'url' => route('index')],
                ['label' => $category->name, 'url' => route('category', $category->slug)],
                ['label' => $subcategory->name],
            ],
            ['category' => $category, 'subcategory' => $subcategory],
            $subcategory->subsubcategories,
            'subsubcategory'
        );
    }

    public function subsubcategory_products(Request $request, $slug)
    {
        $subsubcategory = Subsubcategory::where('slug', $slug)->firstOrFail();
        $subsubcategory->load('subcategory.category');
        $subcategory = $subsubcategory->subcategory;
        $category = $subcategory->category;
        $filters = $this->catalogFilters($request, [
            'category_ids' => [(int) $category->id],
            'subcategory_ids' => [(int) $subcategory->id],
            'subsubcategory_ids' => [(int) $subsubcategory->id],
        ]);
        $query = Product::where('status', 'active')
            ->withReviewCount();
        $this->applyCatalogFilters($query, $filters);
        $this->applyCatalogSort($query, $filters['sort']);
        $products = $query->paginate(20);

        return $this->catalogPage(
            $request,
            $products,
            $filters,
            $subsubcategory->name,
            [
                ['label' => 'Home', 'url' => route('index')],
                ['label' => $category->name, 'url' => route('category', $category->slug)],
                ['label' => $subcategory->name, 'url' => route('subcategory', $subcategory->slug)],
                ['label' => $subsubcategory->name],
            ],
            [
                'category' => $category,
                'subcategory' => $subcategory,
                'subsubcategory' => $subsubcategory,
            ]
        );
    }

    public function shopByConcern(Request $request, $data)
    {
        $data = strtolower($data);
        abort_unless(preg_match('/^[a-z0-9]+(?:_[a-z0-9]+)*$/', $data) === 1, 404);

        $sidebarData = null;
        $activeConcern = null;
        if (!$request->ajax()) {
            $sidebarData = $this->categorySidebarData();
            $activeConcern = $sidebarData['concerns']->firstWhere('slug', $data);

            if (!$activeConcern) {
                abort_unless(isset(self::KNOWN_SKIN_TYPES[$data]), 404);

                $activeConcern = (object) [
                    'slug' => $data,
                    'name' => self::KNOWN_SKIN_TYPES[$data],
                    'products_count' => 0,
                ];
                $sidebarData['concerns']->push($activeConcern);
            }
        }

        $filters = $this->catalogFilters($request, [
            'skin_types' => [$data],
        ]);
        $query = Product::where('status', 'active')
            ->withReviewCount();
        $this->applyCatalogFilters($query, $filters);
        $this->applyCatalogSort($query, $filters['sort']);
        $products = $query->paginate(20);

        $concernName = $activeConcern->name ?? (self::KNOWN_SKIN_TYPES[$data] ?? ucwords(str_replace('_', ' ', $data)));

        return $this->catalogPage(
            $request,
            $products,
            $filters,
            $concernName,
            [
                ['label' => 'Home', 'url' => route('index')],
                ['label' => $concernName],
            ],
            ['activeConcern' => $activeConcern],
            null,
            null,
            $sidebarData
        );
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
        $filters = $this->catalogFilters($request, [
            'brand_ids' => [(int) $brand->id],
        ]);
        $query = Product::where('status', 'active')
            ->withReviewCount();
        $this->applyCatalogFilters($query, $filters);
        $this->applyCatalogSort($query, $filters['sort']);
        $products = $query->paginate(20);

        return $this->catalogPage(
            $request,
            $products,
            $filters,
            $brand->name,
            [['label' => 'Home', 'url' => route('index')], ['label' => $brand->name]],
            ['brand' => $brand]
        );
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
        ['categories' => $categories, 'brands' => $brands, 'priceMax' => $priceMax, 'concerns' => $concerns] = $this->categorySidebarData();

        return view('frontend.navmenu.navmenu_product', compact(
            'navMenu',
            'banner',
            'products',
            'categories',
            'brands',
            'priceMax',
            'concerns'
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
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $searchTerm = trim($validated['q'] ?? $validated['search'] ?? '');

        if (mb_strlen($searchTerm) < 2) {
            return response()->json(['products' => []]);
        }

        $products = Product::query()
            ->where('status', 'active')
            ->where('name', 'LIKE', "%{$searchTerm}%")
            ->orderBy('name')
            ->limit(8)
            ->get(['name', 'slug', 'image']);

        return response()->json([
            'products' => $products->map(function (Product $product) {
                return [
                    'name' => $product->name,
                    'url' => route('product', $product->slug),
                    'image' => $product->image ? asset($product->image) : null,
                ];
            }),
        ]);
    }

    public function search_product(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $searchTerm = trim($validated['q'] ?? '');

        if ($searchTerm === '') {
            return redirect()->route('products');
        }

        return redirect()->route('products', ['q' => $searchTerm]);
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

        $concerns = Product::skinTypeGroups();
        $allSkinCount = Product::query()
            ->where('status', 'active')
            ->whereRaw("LOWER(REPLACE(TRIM(skin_type), ' ', '_')) = 'all_skin'")
            ->count();
        if ($allSkinCount > 0) {
            foreach (self::KNOWN_SKIN_TYPES as $slug => $name) {
                if (!$concerns->contains('slug', $slug)) {
                    $concerns->push((object) [
                        'slug' => $slug,
                        'name' => $name,
                        'products_count' => $allSkinCount,
                    ]);
                }
            }
            $concerns = $concerns->sortBy('name')->values();
        }
        $originBeautyCounts = Product::query()
            ->where('status', 'active')
            ->whereIn('origin_beauty', ['j-beauty', 'k-beauty'])
            ->selectRaw('origin_beauty, COUNT(*) as products_count')
            ->groupBy('origin_beauty')
            ->pluck('products_count', 'origin_beauty');
        $beautyOrigins = collect([
            ['value' => 'j-beauty', 'name' => 'J-Beauty'],
            ['value' => 'k-beauty', 'name' => 'K-Beauty'],
        ])->map(function (array $origin) use ($originBeautyCounts) {
            $origin['products_count'] = (int) $originBeautyCounts->get($origin['value'], 0);

            return $origin;
        });

        $priceMax = max(
            1000,
            (int) ceil((float) Product::max('price') / 1000) * 1000
        );

        return compact('categories', 'brands', 'priceMax', 'concerns', 'beautyOrigins');
    }

    private function catalogFilters(Request $request, array $defaults = []): array
    {
        $validated = $request->validate([
            'category_ids' => ['sometimes', 'array', 'max:100'],
            'category_ids.*' => ['integer', 'distinct'],
            'subcategory_ids' => ['sometimes', 'array', 'max:100'],
            'subcategory_ids.*' => ['integer', 'distinct'],
            'subsubcategory_ids' => ['sometimes', 'array', 'max:100'],
            'subsubcategory_ids.*' => ['integer', 'distinct'],
            'brand_ids' => ['sometimes', 'array', 'max:100'],
            'brand_ids.*' => ['integer', 'distinct'],
            'skin_types' => ['sometimes', 'array', 'max:100'],
            'skin_types.*' => ['string', 'max:100', 'regex:/^[a-z0-9]+(?:_[a-z0-9]+)*$/', 'distinct'],
            'origin_beauty' => ['sometimes', 'array', 'max:2'],
            'origin_beauty.*' => ['string', 'in:j-beauty,k-beauty', 'distinct'],
            'q' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:low,high,aToz,zToa,pop'],
        ]);

        $filters = [
            'category_ids' => array_map('intval', $validated['category_ids'] ?? []),
            'subcategory_ids' => array_map('intval', $validated['subcategory_ids'] ?? []),
            'subsubcategory_ids' => array_map('intval', $validated['subsubcategory_ids'] ?? []),
            'brand_ids' => array_map('intval', $validated['brand_ids'] ?? []),
            'skin_types' => $validated['skin_types'] ?? [],
            'origin_beauty' => $validated['origin_beauty'] ?? [],
            'q' => trim($validated['q'] ?? ''),
            'min_price' => $validated['min_price'] ?? null,
            'max_price' => $validated['max_price'] ?? null,
            'sort' => $validated['sort'] ?? '',
        ];

        foreach (['category_ids', 'subcategory_ids', 'subsubcategory_ids', 'brand_ids', 'skin_types', 'origin_beauty'] as $key) {
            if (!array_key_exists($key, $validated) && isset($defaults[$key])) {
                $filters[$key] = $defaults[$key];
            }
        }

        if (
            $filters['min_price'] !== null
            && $filters['max_price'] !== null
            && (float) $filters['max_price'] < (float) $filters['min_price']
        ) {
            throw ValidationException::withMessages([
                'max_price' => 'The maximum price must be greater than or equal to the minimum price.',
            ]);
        }

        return $filters;
    }

    private function applyCatalogFilters(Builder $query, array $filters): void
    {
        if ($filters['q'] !== '') {
            $query->where('name', 'LIKE', '%' . $filters['q'] . '%');
        }

        foreach ([
            'category_ids' => 'category_id',
            'subcategory_ids' => 'subcategory_id',
            'subsubcategory_ids' => 'subsubcategory_id',
            'brand_ids' => 'brand_id',
        ] as $filter => $column) {
            if (!empty($filters[$filter])) {
                $query->whereIn($column, $filters[$filter]);
            }
        }

        if (!empty($filters['skin_types'])) {
            $query->where(function (Builder $skinTypeQuery) use ($filters) {
                foreach ($filters['skin_types'] as $skinType) {
                    $skinTypeQuery->orWhereRaw(
                        "LOWER(REPLACE(TRIM(skin_type), ' ', '_')) = ?",
                        [$skinType]
                    );
                }

                $skinTypeQuery->orWhereRaw("LOWER(REPLACE(TRIM(skin_type), ' ', '_')) = 'all_skin'");
            });
        }

        if (!empty($filters['origin_beauty'])) {
            $query->whereIn('origin_beauty', $filters['origin_beauty']);
        }

        if ($filters['min_price'] !== null) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if ($filters['max_price'] !== null) {
            $query->where('price', '<=', $filters['max_price']);
        }
    }

    private function applyCatalogSort(Builder $query, string $sort): void
    {
        switch ($sort) {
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

        $query->orderBy('id', 'desc');
    }

    private function catalogPage(
        Request $request,
        LengthAwarePaginator $products,
        array $filters,
        string $title,
        array $breadcrumbs,
        array $context = [],
        $children = null,
        ?string $childRouteName = null,
        ?array $sidebarData = null
    ) {
        if ($request->ajax()) {
            return $this->productPageResponse($products);
        }

        $sidebarData = $sidebarData ?? $this->categorySidebarData();
        $banner = Banner::where('type', 'product_banner')
            ->where('status', 1)
            ->first();
        $defaultTitle = $title;
        if (
            $filters['q'] !== ''
            && !isset($context['category'])
            && !isset($context['brand'])
            && !isset($context['activeConcern'])
        ) {
            $defaultTitle = 'Shop';
        }

        return view('frontend.product.catalog', array_merge($sidebarData, [
            'banner' => $banner,
            'products' => $products,
            'filters' => $filters,
            'catalogMode' => true,
            'title' => $title,
            'defaultTitle' => $defaultTitle,
            'breadcrumbs' => $breadcrumbs,
            'children' => $children,
            'childRouteName' => $childRouteName,
        ], $context));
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