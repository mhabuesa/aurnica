<?php

namespace App\Jobs;
use App\Jobs\BackupProductImagesToDrive;
use App\Models\Product;
use App\Models\ProductMeta;
use App\Traits\ImageSaveTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessProductImages implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use ImageSaveTrait;

    public function __construct(
        public int $productId,
        public ?string $mainImage,
        public array $gallery,
        public ?string $metaImage,
        public ?string $previousFolderTitle = null
    ) {}

    public function handle(): void
    {
        $product = Product::find($this->productId);
        if (! $product) {
            return;
        }

        $previewUpdated = false;
        $galleryUpdated = false;

        // main image
        if ($this->mainImage) {
            $source = storage_path('app/public/' . $this->mainImage);
            $finalPath = $this->processImageFromPath($source, 'product', 800, 800);
            $product->update(['image' => $finalPath]);
            $previewUpdated = true;
        }

        // gallery
        if (! empty($this->gallery)) {
            foreach ($this->gallery as $img) {
                $source = storage_path('app/public/' . $img);
                $finalPath = $this->processImageFromPath($source, 'product/gallery', 800, 800);
                $product->galleries()->create([
                    'image' => $finalPath,
                ]);
            }
            $galleryUpdated = true;
        }

        // Meta image (Google Drive backup-এর বাইরে রাখা হয়েছে)
        if ($this->metaImage) {
            $metaData = ProductMeta::where('product_id', $this->productId)->first();
            if ($metaData) {
                $source = storage_path('app/public/' . $this->metaImage);
                $finalPath = $this->processImageFromPath($source, 'product/meta');
                $metaData->update(['meta_image' => $finalPath]);
            }
        }

        // শুধু Preview বা Gallery আপডেট হলে অথবা ফোল্ডার রিনেম প্রয়োজন হলে Drive ব্যাকআপ জব ডিসপ্যাচ হবে
        if ($previewUpdated || $galleryUpdated || $this->previousFolderTitle) {
            BackupProductImagesToDrive::dispatch(
                $product->id,
                $previewUpdated,
                $galleryUpdated,
                $this->previousFolderTitle
            );
        }
    }
}