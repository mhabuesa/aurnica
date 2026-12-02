<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::where('status', 1)
            ->with('customer:id,name')
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        $this->attachReviewedProducts($reviews);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('frontend.review.partials.cards', compact('reviews'))->render(),
                'hasMore' => $reviews->hasMorePages(),
            ]);
        }

        ['categories' => $categories, 'brands' => $brands] = $this->categorySidebarData();

        return view('frontend.review.index', compact('reviews', 'categories', 'brands'));
    }

    public function store(Request $request)
    {
        if (!auth('customer')->check()) {
            return redirect()->route('customer.login')
                ->with('error', 'Please log in before submitting a review.');
        }

        // Validate the request data
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'review' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);


        // Create a new review
        Review::create([
            'product_id' => [(int) $request->input('product_id')],
            'customer_id' => auth('customer')->id(),
            'review' => $request->input('review'),
            'rating' => $request->input('rating'),
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }

    // public function productReviews(Request $request, $productId)
    // {
    //     $product = Product::findOrFail($productId);

    //     $perPage = 10;


    //     $ratingCounts = Review::where('product_id', $product->id)
    //         ->selectRaw('rating, COUNT(*) as total')
    //         ->groupBy('rating')
    //         ->pluck('total', 'rating');

    //     $totalReviews = $ratingCounts->sum();

    //     $averageRating = Review::where('product_id', $product->id)
    //         ->avg('rating');

    //     $averageRating = round($averageRating ?? 0, 1);


    //     $reviews = Review::where('product_id', $product->id)
    //         ->with('customer:id,name')
    //         ->latest()
    //         ->paginate($perPage);

    //     return response()->json([
    //         'success' => true,

    //         'rating' => [
    //             'total_reviews' => $totalReviews,
    //             'average_rating' => $averageRating,
    //             'counts' => [
    //                 5 => $ratingCounts[5] ?? 0,
    //                 4 => $ratingCounts[4] ?? 0,
    //                 3 => $ratingCounts[3] ?? 0,
    //                 2 => $ratingCounts[2] ?? 0,
    //                 1 => $ratingCounts[1] ?? 0,
    //             ],
    //         ],

    //         'reviews' => $reviews->items(),

    //         'current_page' => $reviews->currentPage(),
    //         'last_page' => $reviews->lastPage(),
    //         'per_page' => $reviews->perPage(),
    //         'has_more' => $reviews->hasMorePages(),
    //     ]);
    // }


    public function productReviews(Request $request, $productId)
    {
        Log::info('Fetching reviews for product ID: ' . $productId);
        $product = Product::findOrFail($productId);

        $ratingCounts = Review::whereJsonContains('product_id', (int) $product->id)
            ->where('status', '1')
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $totalReviews = Review::whereJsonContains('product_id', (int) $product->id)
            ->where('status', '1')
            ->count();
        Log::info('Total reviews for product ID: ' . $productId . ' = ' . $totalReviews);

        $averageRating = Review::whereJsonContains('product_id', (int) $product->id)
            ->where('status', '1')
            ->avg('rating');

        $reviews = Review::whereJsonContains('product_id', (int) $product->id)
            ->with('customer:id,name')
            ->where('status', '1')
            ->latest()
            ->paginate(10);

        $reviews->getCollection()->transform(function (Review $review) {
            $review->review_image_url = $review->image
                ? asset($review->image)
                : null;

            return $review;
        });

        return response()->json([

            'success' => true,

            'rating' => [
                'total_reviews' => $totalReviews,
                'average_rating' => round($averageRating ?? 0, 1),

                'counts' => [
                    5 => $ratingCounts[5] ?? 0,
                    4 => $ratingCounts[4] ?? 0,
                    3 => $ratingCounts[3] ?? 0,
                    2 => $ratingCounts[2] ?? 0,
                    1 => $ratingCounts[1] ?? 0,
                ],
            ],

            'reviews' => $reviews->items(),

            'current_page' => $reviews->currentPage(),
            'last_page' => $reviews->lastPage(),
            'has_more' => $reviews->hasMorePages(),

        ]);
    }

    private function attachReviewedProducts(LengthAwarePaginator $reviews): void
    {
        $productIds = $reviews->getCollection()
            ->flatMap(fn (Review $review) => is_array($review->product_id) ? $review->product_id : [])
            ->unique()
            ->values();

        $productsById = $productIds->isEmpty()
            ? collect()
            : Product::whereIn('id', $productIds)->get(['id', 'name', 'slug', 'image'])->keyBy('id');

        $reviews->getCollection()->each(function (Review $review) use ($productsById) {
            $review->setRelation(
                'reviewedProducts',
                collect(is_array($review->product_id) ? $review->product_id : [])
                    ->map(fn ($productId) => $productsById->get($productId))
                    ->filter()
                    ->values()
            );
        });
    }

    private function categorySidebarData(): array
    {
        $categories = Category::where('status', 1)
            ->orderBy('priority', 'asc')
            ->withCount('products')
            ->with(['subcategories' => function ($query) {
                $query->where('status', 1)
                    ->withCount('products')
                    ->with(['subsubcategories' => function ($query) {
                        $query->where('status', 1)->withCount('products');
                    }]);
            }])
            ->get(['id', 'name', 'slug']);

        $brands = Brand::where('status', 1)
            ->orderBy('priority', 'asc')
            ->withCount('products')
            ->get(['id', 'name', 'slug']);

        return compact('categories', 'brands');
    }
}
