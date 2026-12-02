<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('origin')->nullable();
            $table->string('weight')->nullable();
            $table->string('skin_type')->nullable();
            $table->json('key_ingredients')->nullable();
            $table->json('benefits')->nullable();
            $table->longText('faq')->nullable();
            $table->longText('how_to_use')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'origin',
                'weight',
                'skin_type',
                'key_ingredients',
                'benefits',
                'faq',
                'how_to_use',
            ]);
        });
    }
};
