<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['categories', 'subcategories', 'brands', 'products'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'google_drive_folder_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('google_drive_folder_id')->nullable();
                });
            }
        }

        // প্রোডাক্টের Preview image-এর জন্য আলাদা file id রাখতে চাইলে:
        if (Schema::hasTable('products') && ! Schema::hasColumn('products', 'google_drive_preview_file_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('google_drive_preview_file_id')->nullable();
            });
        }

        // গ্যালারি ইমেজের টেবিল থাকলে (যেমন: product_images)
        if (Schema::hasTable('product_galleries') && ! Schema::hasColumn('product_galleries', 'google_drive_file_id')) {
            Schema::table('product_galleries', function (Blueprint $table) {
                $table->string('google_drive_file_id')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['categories', 'subcategories', 'brands', 'products'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'google_drive_folder_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('google_drive_folder_id');
                });
            }
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'google_drive_preview_file_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('google_drive_preview_file_id');
            });
        }

        if (Schema::hasTable('product_galleries') && Schema::hasColumn('product_galleries', 'google_drive_file_id')) {
            Schema::table('product_galleries', function (Blueprint $table) {
                $table->dropColumn('google_drive_file_id');
            });
        }
    }
};