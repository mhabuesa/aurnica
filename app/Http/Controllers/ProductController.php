<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessProductImages;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\ProductMeta;
use App\Models\ProductVariation;
use App\Models\Review;
use App\Models\Subcategory;
use App\Models\Subsubcategory;
use App\Traits\ImageSaveTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;

use function Illuminate\Log\log;

class ProductController extends Controller
{
    use ImageSaveTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::where('status', 1)->get();
        $categories = Category::where('status', 1)->get();
        return view("backend.product.index", [
            "brands" => $brands,
            "categories" => $categories
        ]);
    }

    public function getList(Request $request)
    {
        $search = $request->input('search');
        $page   = $request->page ?? 1;

        $brand_id = $request->brand_id;
        $category_id = $request->category_id;
        $subcategory_id = $request->subcategory_id;

        $limit  = 10;
        $offset = ($page - 1) * $limit;

        $query = Product::latest();

        // Search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Brand filter
        if ($brand_id) {
            $query->where('brand_id', $brand_id);
        }

        // Category filter
        if ($category_id) {
            $query->where('category_id', $category_id);
        }

        // Subcategory filter
        if ($subcategory_id) {
            $query->where('subcategory_id', $subcategory_id);
        }

        $total = $query->count();

        $products = $query->skip($offset)->take($limit)->get();

        return response()->json([
            'data' => view('backend.product.product_rows', [
                'products' => $products,
                'page'   => $page,
                'limit'  => $limit,
                'offset' => $offset,
            ])->render(),

            'hasMore' => $total > $offset + $limit,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $attributeValue = AttributeValue::all();
        $attributes = Attribute::all();
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();

        return view('backend.product.create', compact('attributeValue', 'attributes', 'categories', 'brands'));
    }


    public function getSubcategories($id)
    {
        $subcategories = Subcategory::where('category_id', $id)->get();

        return response()->json($subcategories);
    }

    public function getSubSubcategories($id)
    {
        $subsubcategories = Subsubcategory::where('subcategory_id', $id)
            ->where('status', 1) // active gula nite chaile
            ->orderBy('priority', 'asc')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($subsubcategories);
    }


    public function getAttributeValue($id)
    {
        $attributeValue = AttributeValue::where('attribute_id', $id)->get();

        return response()->json($attributeValue);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'image' => 'required',
        ]);

        // Sku Generation
        $sku = $request->sku ?? random_int(100000, 999999);

        while (Product::where('sku', $sku)->exists()) {
            $sku = random_int(100000, 999999);
        }

        // Slug Generation
        $slug = Str::slug($request->name);

        $count = Product::where('slug', 'LIKE', "{$slug}%")->count();

        if ($count) {
            $slug = $slug . '-' . ($count + 1);
        }

        $product = Product::create(array_merge([
            'name' => $request->name,
            'shortDescription' => $request->shortDescription,
            'description' => $request->description,
            'category_id' => $request->category,
            'subcategory_id' => $request->subcategory,
            'subsubcategory_id' => $request->subsubcategory,
            'brand_id' => is_numeric($request->brand) ? $request->brand : null,
            'sku' => $sku,
            'price' => $request->unit_price,
            'stock' => $request->current_stock,
            'discount_type' => $request->discount_type,
            'discount' => $request->discount,
            'video_url' => $request->video,
            'slug' => $slug,
        ], $this->validatedProductDetails($request)));

        // Product Variation
        if ($request->attribute) {
            foreach ($request->attribute as $key => $attribute) {
                if (!$attribute) continue;

                $variationSku = $request->sku_variation[$key] ?? null;

                if (!$variationSku) {
                    $variationSku = random_int(100000, 999999);

                    while (
                        Product::where('sku', $variationSku)->exists() ||
                        ProductVariation::where('sku', $variationSku)->exists()
                    ) {
                        $variationSku = random_int(100000, 999999);
                    }
                }

                ProductVariation::create([
                    'product_id'        => $product->id,
                    'attribute_id'      => $attribute,
                    'attributeValue_id' => $request->value[$key] ?? null,
                    'price'             => $request->price_variation[$key] ?? 0,
                    'stock'             => $request->stock_variation[$key] ?? 0,
                    'sku'               => $variationSku,
                ]);
            }
        }

        if ($request->filled('meta_title')) {
            ProductMeta::create([
                'product_id'        => $product->id,
                'meta_title'        => $request->meta_title,
                'meta_description'  => $request->meta_description,
            ]);
        }

        /* ---------------- Image ---------------- */
        // Main image (Preview)
        $mainImagePath = null;
        if ($request->hasFile('image')) {
            $mainImagePath = $request->file('image')->store('uploads/product', 'public');
        }

        // Gallery images
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->gallery as $image) {
                $galleryPaths[] = $image->store('uploads/product/gallery', 'public');
            }
        }

        // Meta image (Local only - excluded from Google Drive backup)
        $metaImagePath = null;
        if ($request->hasFile('meta_image')) {
            $metaImagePath = $request->file('meta_image')->store('uploads/product/meta', 'public');
        }

        // Dispatch job for image processing + Google Drive backup
        ProcessProductImages::dispatch(
            $product->id,
            $mainImagePath,
            $galleryPaths,
            $metaImagePath
        );

        return redirect()->route('admin.product.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with([
            'brand',
            'category',
            'subcategory',
            'meta',
            'galleries',
            'variations.attribute',
            'variations.attributeValue',
        ])->findOrFail($id);

        $productReviews = Review::with('customer')
            ->whereJsonContains('product_id', (int) $product->id);

        $reviewCount = (clone $productReviews)->count();
        $averageRating = (float) (clone $productReviews)->avg('rating');
        $reviews = $productReviews
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('backend.product.show', compact(
            'product',
            'reviews',
            'reviewCount',
            'averageRating'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        $attributes = Attribute::all();
        $attributeValue  = AttributeValue::all();
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();

        return view('backend.product.edit', compact('product', 'attributeValue', 'attributes', 'categories', 'brands'));
    }

    public function deleteGalleryImage($id)
    {
        $gallery = ProductGallery::find($id);
        if ($gallery) {
            $gallery->delete();
            return response()->json(['success' => true, 'message' => 'Gallery Image Deleted!']);
        }
        return response()->json(['success' => false, 'message' => 'Not found!'], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
        ]);

        $data = Product::findOrFail($id);

        // আপডেটের আগে পুরনো প্রোডাক্ট নাম দিয়ে ফোল্ডার টাইটেল সংরক্ষণ
        $cleanOldName = preg_replace('/[\/\\\\:*?"<>|]+/', '-', trim((string) $data->name));
        $cleanOldName = preg_replace('/\s+/', ' ', $cleanOldName ?? '') ?: 'Product';
        $previousFolderTitle = "{$data->id} - {$cleanOldName}";

        // SKU Generation
        $sku = null;
        if ($data->sku == $request->sku) {
            $sku = $data->sku;
        } else {
            $sku = $request->sku ?? random_int(100000, 999999);
            while (Product::where('sku', $sku)->exists()) {
                $sku = random_int(100000, 999999);
            }
        }

        $data->update(array_merge([
            'name' => $request->name,
            'shortDescription' => $request->shortDescription,
            'description' => $request->description,
            'category_id' => $request->category,
            'subcategory_id' => $request->subcategory,
            'subsubcategory_id' => $request->subsubcategory,
            'brand_id' => is_numeric($request->brand) ? $request->brand : null,
            'sku' => $sku,
            'price' => $request->unit_price,
            'stock' => $request->current_stock,
            'discount_type' => $request->discount_type,
            'discount' => $request->discount,
            'video_url' => $request->video,
        ], $this->validatedProductDetails($request)));

        // Product Variation
        if ($request->attribute) {
            // Delete old variations
            ProductVariation::where('product_id', $data->id)->delete();

            foreach ($request->attribute as $key => $attribute) {
                if (!$attribute) continue;

                $variationSku = $request->sku_variation[$key] ?? null;

                if (!$variationSku) {
                    $variationSku = random_int(100000000, 999999999);

                    while (
                        Product::where('sku', $variationSku)->exists() ||
                        ProductVariation::where('sku', $variationSku)->exists()
                    ) {
                        $variationSku = random_int(100000, 999999);
                    }
                }

                ProductVariation::create([
                    'product_id'        => $data->id,
                    'attribute_id'      => $attribute,
                    'attributeValue_id' => $request->value[$key] ?? null,
                    'price'             => $request->price_variation[$key] ?? 0,
                    'stock'             => $request->stock_variation[$key] ?? 0,
                    'sku'               => $variationSku,
                ]);
            }
        }

        if ($request->filled('meta_title')) {
            ProductMeta::where('product_id', $data->id)->update([
                'meta_title'        => $request->meta_title,
                'meta_description'  => $request->meta_description,
            ]);
        }

        /* ---------------- Image ---------------- */
        // Main image (Preview)
        $mainImagePath = null;
        if ($request->hasFile('image')) {
            if (!empty($data->image)) {
                $this->deleteImage(public_path($data->image));
            }
            $mainImagePath = $request->file('image')->store('uploads/product', 'public');
        }

        // Gallery images
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->gallery as $image) {
                $galleryPaths[] = $image->store('uploads/product/gallery', 'public');
            }
        }

        // Meta image (Local only - excluded from Google Drive backup)
        $metaImagePath = null;
        if ($request->hasFile('meta_image')) {
            if (!empty($data->meta?->meta_image)) {
                $this->deleteImage(public_path($data->meta->meta_image));
            }
            $metaImagePath = $request->file('meta_image')->store('uploads/product/meta', 'public');
        }

        // Dispatch job for image processing + Google Drive folder/image sync
        ProcessProductImages::dispatch(
            $data->id,
            $mainImagePath,
            $galleryPaths,
            $metaImagePath,
            $previousFolderTitle
        );

        return redirect()->route('admin.product.index')->with('success', 'Product Updated successfully.');
    }

    private function validatedProductDetails(Request $request): array
    {
        $details = $request->validate([
            'origin' => ['nullable', 'string', 'max:255'],
            'weight' => ['nullable', 'string', 'max:255'],
            'skin_type' => ['nullable', 'string', 'max:255'],
            'origin_beauty' => ['nullable', 'string', 'max:255'],
            'key_ingredients' => ['nullable', 'string', 'max:10000'],
            'benefits' => ['nullable', 'string', 'max:10000'],
            'faq' => ['nullable', 'string'],
            'how_to_use' => ['nullable', 'string'],
        ]);

        foreach (['key_ingredients', 'benefits'] as $field) {
            $lines = preg_split('/\r\n|\r|\n/', $details[$field] ?? '');
            $details[$field] = array_values(array_filter(
                array_map('trim', $lines),
                static fn(string $line): bool => $line !== ''
            ));
        }

        return $details;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        try {
            // Delete product
            $product->delete();
        } catch (\Exception $e) {
            Log::error($e);

            return error($e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Product Deleted Successfully'], 200);
    }

    public function trash()
    {
        $products = Product::onlyTrashed()->latest()->get();
        return view('backend.product.trash', compact('products'));
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->find($id);

        try {
            // Restore Post
            $product->restore();
        } catch (\Exception $e) {
            Log::error($e);

            return error($e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Post Restored Successfully'], 200);
    }

    public function destroy_permanently(string $id)
    {
        $product = Product::withTrashed()->find($id);
        $gallery = ProductGallery::where('product_id', $id)->get();

        try {
            // Delete Image
            // $this->deleteImage($product->image);

            // Delete Gallery Images
            if ($gallery->count() > 0) {
                foreach ($gallery as $image) {
                    $this->deleteImage($image->image);
                }
            }

            // Delete category
            $product->forceDelete();
        } catch (\Exception $e) {
            Log::error($e);

            return error($e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Product Permanently Deleted Successfully'], 200);
    }

    public function updateStatus($id)
    {
        $product = Product::find($id);
        try {
            // Update category status
            $product->update([
                'status' => $product->status == 'active' ? 'off' : 'active',
            ]);
        } catch (\Exception $e) {
            Log::error($e);

            return error($e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Product status Updated Successfully'], 200);
    }

    public function updateFeatured($id)
    {
        $product = Product::find($id);
        try {
            // Update category status
            $product->update([
                'is_featured' => $product->is_featured == 'active' ? 'off' : 'active',
            ]);
        } catch (\Exception $e) {
            Log::error($e);

            return error($e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Product Featured Updated Successfully'], 200);
    }

    public function barCode(Request $request, $id)
    {
        $product = Product::find($id);
        $sku = $product->sku;
        if ($product->variations->count() > 0) {
            $stock = $product->variations->first()->stock;
        } else {
            $stock = $product->stock;
        }
        return view('backend.product.barcode', [
            'product' => $product,
            'sku' => $sku,
            'stock' => $stock
        ]);
    }

    public function generateBarcode(Request $request)
    {
        $sku = $request->sku;
        $qty = $request->qty;
        $appName = setting()->name;



        // যদি variant SKU হয়
        $variant = ProductVariation::where('sku', $sku)->first();
        $variation = null;
        if ($variant) {
            $price = $variant->price;
            $product = Product::where('id', $variant->product_id)->first();

            $attribute = $variant && $variant->attribute ? $variant->attribute->name : '';
            $variantValue = $variant && $variant->attributeValue ? $variant->attributeValue->value : '';
            $variation = $variant ? $attribute . '-' . $variantValue : '';
        } else {
            $product = Product::where('sku', $sku)->first();
            $price = $product->price;
        }

        $productName = $product ? Str::limit($product->name, 20, '...') : '';


        $html = '';

        for ($i = 0; $i < $qty; $i++) {

            $html .= '
            <div class="barCodeWrapper">
                <div class="fw-semibold mb-2">' . $appName . '</div>
                <div class="product-name">' . $productName . '</div>
                <div class="product-name mb-2">৳ ' . $price . '</div>
                <div class="barcode-img">' . DNS1D::getBarcodeHTML($sku, 'C128', 1.5, 33) . '</div>
                <div class="sku-text">Code: ' . $sku . '</div>
                <div class="product-name">' . $variation . '</div>
            </div>';
        }

        return response()->json([
            'html' => $html
        ]);
    }



    public function printBarcode(Request $request)
    {
        $skus = $request->skus;

        // যদি string আসে, তাহলে array বানাও
        if (!is_array($skus)) {
            $skus = [$skus];
        }

        if (empty($skus)) {
            return response()->json(['status' => false, 'message' => 'No SKU found']);
        }
        $qty = $request->qty;

        Log::info($skus);
        Log::info($qty);

        if (!$skus || count($skus) == 0) {
            return response()->json(['status' => false, 'message' => 'No SKU found']);
        }

        $barcodes = [];

        foreach ($skus as $sku) {
            $variant = ProductVariation::where('sku', $sku)->first();
            $variation = null;

            if ($variant) {
                $product = Product::find($variant->product_id);
                $price = $variant->price;
                $attribute = optional($variant->attribute)->name;
                $variantValue = optional($variant->attributeValue)->value;
                $variation = $attribute . '-' . $variantValue;
            } else {
                $product = Product::where('sku', $sku)->first();
                $price = $product->price ?? 0;
            }

            $barcodes[] = [
                'sku' => $sku,
                'productName' => Str::limit($product->name, 20),
                'price' => $price,
                'variation' => $variation
            ];
        }

        // Blade view for printable content
        $html = view('backend.product.print_barcode', compact('barcodes', 'qty'))->render();

        return response()->json(['html' => $html]);
    }
}