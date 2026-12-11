<?php

namespace App\Jobs;

use App\Services\GoogleDriveService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BackupEntityImageToDrive implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [15, 45, 90];

    public function __construct(
        public string $modelClass,
        public int $modelId,
        public string $sectionFolderName,
        public string $imageColumn = 'logo',
        public bool $imageChanged = false,
        public ?string $previousFolderTitle = null
    ) {}

    public function handle(GoogleDriveService $drive): void
    {
        /** @var Model|null $model */
        $model = $this->modelClass::find($this->modelId);
        if (! $model) {
            return;
        }

        $rootId = $drive->getRootFolderId();
        $sectionFolderId = $drive->ensureChildFolder($this->sectionFolderName, $rootId);

        $cleanName = $drive->sanitizeName((string) $model->name, 'Item');
        $targetFolderTitle = "{$model->id} - {$cleanName}";

        $previousFolderId = $model->google_drive_folder_id;
        $folderId = $drive->ensureBackupFolder($targetFolderTitle, $sectionFolderId, $previousFolderId);

        if ($folderId === $previousFolderId && $this->previousFolderTitle && $this->previousFolderTitle !== $targetFolderTitle) {
            $drive->renameItem($folderId, $targetFolderTitle);
        }

        $relativePath = $model->{$this->imageColumn};

        if (empty($relativePath)) {
            return;
        }

        $localPath = $this->resolveLocalPath($relativePath);
        if (! $localPath || ! is_file($localPath)) {
            Log::warning("Drive backup skipped: local file not found for {$this->modelClass}#{$model->id}", [
                'path' => $relativePath,
            ]);
            return;
        }

        $extension = pathinfo($localPath, PATHINFO_EXTENSION) ?: 'jpg';
        $driveFileName = "image.{$extension}";
        $existingFileId = $model->google_drive_file_id ?? null;

        if ($this->imageChanged && $existingFileId && $folderId === $previousFolderId) {
            $drive->deleteFile($existingFileId);
            $existingFileId = null;
        }

        $newFileId = $drive->uploadOrUpdateFile(
            $localPath,
            $driveFileName,
            $folderId,
            $existingFileId
        );

        $attributes = ['google_drive_folder_id' => $folderId];
        if ($model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), 'google_drive_file_id')) {
            $attributes['google_drive_file_id'] = $newFileId;
        }
        $model->forceFill($attributes)->saveQuietly();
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