<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Exception as GoogleServiceException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GoogleDriveService
{
    private Drive $drive;

    public function __construct()
    {
        $config = config('services.google_drive');

        if (
            empty($config['client_id']) ||
            empty($config['client_secret']) ||
            empty($config['refresh_token'])
        ) {
            throw new RuntimeException('Google Drive OAuth credentials are missing in configuration.');
        }

        $client = new Client();
        $client->setClientId($config['client_id']);
        $client->setClientSecret($config['client_secret']);
        $client->setAccessType('offline');
        $client->refreshToken($config['refresh_token']);

        $this->drive = new Drive($client);
    }

    public function getRootFolderId(): string
    {
        $rootId = config('services.google_drive.root_folder_id');
        if (empty($rootId)) {
            throw new RuntimeException('GOOGLE_DRIVE_ROOT_FOLDER_ID is not configured.');
        }

        return $rootId;
    }

    public function createFolder(string $name, string $parentId): string
    {
        $fileMetadata = new DriveFile([
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => [$parentId],
        ]);

        $folder = $this->drive->files->create($fileMetadata, [
            'fields' => 'id',
            'supportsAllDrives' => true,
        ]);

        return $folder->id;
    }

    public function renameItem(string $itemId, string $newName): void
    {
        $fileMetadata = new DriveFile([
            'name' => $newName,
        ]);

        $this->drive->files->update($itemId, $fileMetadata, [
            'fields' => 'id, name',
            'supportsAllDrives' => true,
        ]);
    }

    public function ensureBackupFolder(string $name, string $parentId, ?string $existingId): string
    {
        if ($existingId) {
            try {
                $folder = $this->drive->files->get($existingId, [
                    'fields' => 'id,trashed',
                    'supportsAllDrives' => true,
                ]);

                if (! $folder->getTrashed()) {
                    return $existingId;
                }
            } catch (GoogleServiceException $e) {
                if ((int) $e->getCode() !== 404) {
                    throw $e;
                }
            }

            Log::warning('Drive backup folder is missing, inaccessible, or trashed; recreating it.', [
                'folder_id' => $existingId,
                'parent_id' => $parentId,
            ]);
        }

        return $this->ensureChildFolder($name, $parentId);
    }

    public function uploadOrUpdateFile(
        string $localFilePath,
        string $fileName,
        string $parentFolderId,
        ?string $existingFileId = null
    ): string {
        if (! is_file($localFilePath) || ! is_readable($localFilePath)) {
            throw new RuntimeException("Local file not readable: {$localFilePath}");
        }

        $mimeType = mime_content_type($localFilePath) ?: 'application/octet-stream';
        $content = file_get_contents($localFilePath);

        if ($existingFileId) {
            try {
                $existingFile = $this->drive->files->get($existingFileId, [
                    'fields' => 'id,parents,trashed',
                    'supportsAllDrives' => true,
                ]);

                if (! $existingFile->getTrashed() && in_array($parentFolderId, $existingFile->getParents() ?? [], true)) {
                    $metadata = new DriveFile(['name' => $fileName]);
                    $updated = $this->drive->files->update($existingFileId, $metadata, [
                        'data' => $content,
                        'mimeType' => $mimeType,
                        'uploadType' => 'multipart',
                        'fields' => 'id',
                        'supportsAllDrives' => true,
                    ]);

                    return $updated->id;
                }
            } catch (GoogleServiceException $e) {
                if ((int) $e->getCode() !== 404) {
                    throw $e;
                }
            }

            Log::warning('Drive backup file is missing, inaccessible, trashed, or in a different folder; uploading a replacement.', [
                'file_id' => $existingFileId,
                'parent_id' => $parentFolderId,
            ]);
        }

        $metadata = new DriveFile([
            'name' => $fileName,
            'parents' => [$parentFolderId],
        ]);

        $created = $this->drive->files->create($metadata, [
            'data' => $content,
            'mimeType' => $mimeType,
            'uploadType' => 'multipart',
            'fields' => 'id',
            'supportsAllDrives' => true,
        ]);

        return $created->id;
    }

    public function deleteFile(?string $fileId): void
    {
        if (! $fileId) {
            return;
        }

        try {
            $this->drive->files->delete($fileId, [
                'supportsAllDrives' => true,
            ]);
        } catch (\Throwable $e) {
            // ফাইল আগে থেকেই ডিলিট হয়ে থাকলে ইগনোর করা যাবে, বাকিসব এরর লগ/থ্রো করুন
            if ((int) $e->getCode() !== 404) {
                throw $e;
            }
        }
    }

    public function sanitizeName(string $name, string $fallback = 'Item'): string
    {
        $clean = preg_replace('/[\/\\\\:*?"<>|]+/', '-', trim($name));
        $clean = preg_replace('/\s+/', ' ', $clean ?? '');

        return $clean !== '' ? $clean : $fallback;
    }

    public function ensureChildFolder(string $folderName, string $parentId): string
    {
        $escapedName = str_replace("'", "\\'", $folderName);
        $query = sprintf(
            "name = '%s' and '%s' in parents and mimeType = 'application/vnd.google-apps.folder' and trashed = false",
            $escapedName,
            $parentId
        );

        $existing = $this->drive->files->listFiles([
            'q' => $query,
            'fields' => 'files(id, name)',
            'pageSize' => 1,
            'supportsAllDrives' => true,
            'includeItemsFromAllDrives' => true,
        ]);

        $files = $existing->getFiles();
        if (! empty($files)) {
            return $files[0]->getId();
        }

        return $this->createFolder($folderName, $parentId);
    }
}