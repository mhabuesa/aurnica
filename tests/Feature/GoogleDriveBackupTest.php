<?php

use App\Jobs\BackupEntityImageToDrive;
use App\Jobs\BackupProductImagesToDrive;
use App\Models\Brand;
use App\Services\GoogleDriveService;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Resource\Files;
use Google\Service\Exception as GoogleServiceException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\TestCase;

class GoogleDriveBackupTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        putenv('DB_CONNECTION=sqlite');
        putenv('DB_DATABASE=:memory:');
        $_ENV['DB_CONNECTION'] = $_SERVER['DB_CONNECTION'] = 'sqlite';
        $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = ':memory:';

        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('google_drive_folder_id')->nullable();
            $table->string('google_drive_file_id')->nullable();
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('google_drive_folder_id')->nullable();
            $table->string('google_drive_preview_file_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('product_galleries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('image');
            $table->string('google_drive_file_id')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Mockery::close();
        Facade::clearResolvedInstances();
        parent::tearDown();
    }

    private function driveService(Files $files): GoogleDriveService
    {
        $drive = (new ReflectionClass(Drive::class))->newInstanceWithoutConstructor();
        $drive->files = $files;
        $service = (new ReflectionClass(GoogleDriveService::class))->newInstanceWithoutConstructor();
        (new ReflectionProperty(GoogleDriveService::class, 'drive'))->setValue($service, $drive);

        return $service;
    }

    public function test_missing_folder_is_recreated_and_other_api_errors_are_not_hidden(): void
    {
        $files = Mockery::mock(Files::class);
        $files->shouldReceive('get')->once()->with('old', Mockery::any())->andThrow(new GoogleServiceException('missing', 404));
        $files->shouldReceive('listFiles')->once()->andReturn(new Drive\FileList(['files' => []]));
        $files->shouldReceive('create')->once()->andReturn(new DriveFile(['id' => 'new']));
        Log::shouldReceive('warning')->once();

        $service = $this->driveService($files);
        self::assertSame('new', $service->ensureBackupFolder('Brand', 'parent', 'old'));

        $files->shouldReceive('get')->once()->with('forbidden', Mockery::any())->andThrow(new GoogleServiceException('forbidden', 403));
        $this->expectException(GoogleServiceException::class);
        $service->ensureBackupFolder('Brand', 'parent', 'forbidden');
    }

    public function test_stale_file_is_recreated_but_current_file_is_updated(): void
    {
        $files = Mockery::mock(Files::class);
        $files->shouldReceive('get')->once()->with('old', Mockery::any())
            ->andReturn(new DriveFile(['id' => 'old', 'parents' => ['old-parent']]));
        $files->shouldReceive('create')->once()->andReturn(new DriveFile(['id' => 'new']));
        $files->shouldReceive('get')->once()->with('new', Mockery::any())
            ->andReturn(new DriveFile(['id' => 'new', 'parents' => ['parent']]));
        $files->shouldReceive('update')->once()->andReturn(new DriveFile(['id' => 'new']));
        Log::shouldReceive('warning')->once();

        $service = $this->driveService($files);
        $path = base_path('composer.json');
        self::assertSame('new', $service->uploadOrUpdateFile($path, 'image.json', 'parent', 'old'));
        self::assertSame('new', $service->uploadOrUpdateFile($path, 'image.json', 'parent', 'new'));
    }

    public function test_deleted_file_is_recreated_and_other_api_errors_are_not_hidden(): void
    {
        $files = Mockery::mock(Files::class);
        $files->shouldReceive('get')->once()->with('deleted', Mockery::any())
            ->andThrow(new GoogleServiceException('missing', 404));
        $files->shouldReceive('create')->once()->andReturn(new DriveFile(['id' => 'replacement']));
        Log::shouldReceive('warning')->once();

        $service = $this->driveService($files);
        $path = base_path('composer.json');
        self::assertSame('replacement', $service->uploadOrUpdateFile($path, 'image.json', 'parent', 'deleted'));

        $files->shouldReceive('get')->once()->with('forbidden', Mockery::any())
            ->andThrow(new GoogleServiceException('forbidden', 403));
        $this->expectException(GoogleServiceException::class);
        $service->uploadOrUpdateFile($path, 'image.json', 'parent', 'forbidden');
    }

    public function test_brand_job_saves_replacement_folder_and_reuploads_image(): void
    {
        DB::table('brands')->insert(['id' => 1, 'name' => 'Brand', 'logo' => 'index.php', 'google_drive_folder_id' => 'old']);
        $drive = Mockery::mock(GoogleDriveService::class);
        $drive->shouldReceive('getRootFolderId')->once()->andReturn('root');
        $drive->shouldReceive('ensureChildFolder')->once()->with('Brands', 'root')->andReturn('section');
        $drive->shouldReceive('sanitizeName')->once()->andReturn('Brand');
        $drive->shouldReceive('ensureBackupFolder')->once()->with('1 - Brand', 'section', 'old')->andReturn('new');
        $drive->shouldReceive('uploadOrUpdateFile')->once()->with(public_path('index.php'), 'image.php', 'new', null)->andReturn('file');

        (new BackupEntityImageToDrive(Brand::class, 1, 'Brands', 'logo', true))->handle($drive);

        self::assertSame('new', DB::table('brands')->where('id', 1)->value('google_drive_folder_id'));
        self::assertSame('file', DB::table('brands')->where('id', 1)->value('google_drive_file_id'));
    }

    public function test_product_folder_recovery_retries_full_image_sync_after_failure(): void
    {
        DB::table('products')->insert([
            'id' => 1, 'name' => 'Product', 'image' => 'index.php',
            'google_drive_folder_id' => 'old', 'google_drive_preview_file_id' => 'old-preview',
        ]);
        DB::table('product_galleries')->insert([
            'id' => 1, 'product_id' => 1, 'image' => 'index.php', 'google_drive_file_id' => 'old-gallery',
        ]);
        $drive = Mockery::mock(GoogleDriveService::class);
        $drive->shouldReceive('getRootFolderId')->twice()->andReturn('root');
        $drive->shouldReceive('ensureChildFolder')->twice()->with('Products', 'root')->andReturn('section');
        $drive->shouldReceive('ensureChildFolder')->twice()->with('Preview', 'new')->andReturn('preview');
        $drive->shouldReceive('ensureChildFolder')->twice()->with('Gallery', 'new')->andReturn('gallery');
        $drive->shouldReceive('sanitizeName')->twice()->andReturn('Product');
        $drive->shouldReceive('ensureBackupFolder')->twice()->with('1 - Product', 'section', 'old')->andReturn('new');
        $drive->shouldReceive('uploadOrUpdateFile')->once()
            ->with(public_path('index.php'), 'main.php', 'preview', 'old-preview')->andReturn('new-preview');
        $drive->shouldReceive('uploadOrUpdateFile')->once()
            ->with(public_path('index.php'), 'main.php', 'preview', 'new-preview')->andReturn('new-preview');
        $attempt = 0;
        $drive->shouldReceive('uploadOrUpdateFile')->twice()
            ->with(public_path('index.php'), 'gallery-1.php', 'gallery', 'old-gallery')
            ->andReturnUsing(function () use (&$attempt) {
                if ($attempt++ === 0) {
                    throw new RuntimeException('temporary failure');
                }

                return 'new-gallery';
            });

        $job = new BackupProductImagesToDrive(1);
        try {
            $job->handle($drive);
            self::fail('Expected the first upload to fail.');
        } catch (RuntimeException $e) {
            self::assertSame('temporary failure', $e->getMessage());
        }
        self::assertSame('old', DB::table('products')->where('id', 1)->value('google_drive_folder_id'));

        $job->handle($drive);
        self::assertSame('new', DB::table('products')->where('id', 1)->value('google_drive_folder_id'));
        self::assertSame('new-preview', DB::table('products')->where('id', 1)->value('google_drive_preview_file_id'));
        self::assertSame('new-gallery', DB::table('product_galleries')->where('id', 1)->value('google_drive_file_id'));
    }
}
