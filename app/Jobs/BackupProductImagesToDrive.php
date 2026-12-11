<?php

namespace App\Jobs;

use App\Models\Product;
use App\Services\GoogleDriveService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BackupProductImagesToDrive implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [15, 45, 90];

    public function __construct(
        public int $productId,
        public bool $syncPreview = false,
        public bool $syncGallery = false,
        public ?string $previousFolderTitle = null
    ) {}

    public function handle(GoogleDriveService $drive): void
    {
        $product = Product::with('galleries')->find($this->productId);
        if (! $product) {
            return;
        }

        $rootId = $drive->getRootFolderId();
        $productsRootId = $drive->ensureChildFolder('Products', $rootId);

        $cleanName = $drive->sanitizeName((string) $product->name, 'Product');
        $targetFolderTitle = "{$product->id} - {$cleanName}";

        $previousFolderId = $product->google_drive_folder_id;
        $productFolderId = $drive->ensureBackupFolder($targetFolderTitle, $productsRootId, $previousFolderId);
        $folderChanged = $productFolderId !== $previousFolderId;

        if (! $folderChanged && $this->previousFolderTitle && $this->previousFolderTitle !== $targetFolderTitle) {
            $drive->renameItem($productFolderId, $targetFolderTitle);
        }

        // 1. Preview Image Sync
        if (($this->syncPreview || $folderChanged) && ! empty($product->image)) {
            $localPreviewPath = $this->resolveLocalPath($product->image);
            if ($localPreviewPath && is_file($localPreviewPath)) {
                $previewFolderId = $drive->ensureChildFolder('Preview', $productFolderId);

                if (! $folderChanged && ! empty($product->google_drive_preview_file_id)) {
                    $drive->deleteFile($product->google_drive_preview_file_id);
                }

                $ext = pathinfo($localPreviewPath, PATHINFO_EXTENSION) ?: 'webp';
                $previewFileId = $drive->uploadOrUpdateFile(
                    $localPreviewPath,
                    "main.{$ext}",
                    $previewFolderId,
                    $folderChanged ? $product->google_drive_preview_file_id : null
                );

                $product->forceFill(['google_drive_preview_file_id' => $previewFileId])->saveQuietly();
            } else {
                Log::warning("Drive preview backup skipped: file not found for Product#{$product->id}", [
                    'path' => $product->image,
                ]);
            }
        }

        // 2. Gallery Images Sync
        if (($this->syncGallery || $folderChanged) && $product->relationLoaded('galleries')) {
            $galleryFolderId = null;

            foreach ($product->galleries as $index => $galleryItem) {
                $galleryPath = $galleryItem->image ?? null;
                if (empty($galleryPath)) {
                    continue;
                }

                $localGalleryPath = $this->resolveLocalPath($galleryPath);
                if (! $localGalleryPath || ! is_file($localGalleryPath)) {
                    Log::warning("Drive gallery backup skipped: file not found for Gallery#{$galleryItem->id}", [
                        'path' => $galleryPath,
                    ]);
                    continue;
                }

                $galleryFolderId ??= $drive->ensureChildFolder('Gallery', $productFolderId);

                $ext = pathinfo($localGalleryPath, PATHINFO_EXTENSION) ?: 'webp';
                $fileName = 'gallery-' . ($galleryItem->id ?? ($index + 1)) . ".{$ext}";

                $driveFileId = $drive->uploadOrUpdateFile(
                    $localGalleryPath,
                    $fileName,
                    $galleryFolderId,
                    $galleryItem->google_drive_file_id ?? null
                );

                if ($galleryItem->getConnection()->getSchemaBuilder()->hasColumn($galleryItem->getTable(), 'google_drive_file_id')) {
                    $galleryItem->forceFill(['google_drive_file_id' => $driveFileId])->saveQuietly();
                }
            }

        }

        if ($folderChanged) {
            $product->forceFill(['google_drive_folder_id' => $productFolderId])->saveQuietly();
        }
    }

    private function resolveLocalPath(string $relativePath): ?string
    {
        $trimmed = ltrim($relativePath, '/');

        $candidates = [
            public_path($trimmed),
            public_path('storage/' . preg_replace('#^public/#', '', $trimmed)),
            storage_path('app/public/' . preg_replace('#^(storage/|public/)#', '', $trimmed)),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }
}