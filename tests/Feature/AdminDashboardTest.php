<?php

namespace Tests\Feature;

use App\Services\AdminDashboardService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->boolean('status')->default(1);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('order_type')->nullable();
            $table->string('order_status')->default('pending');
            $table->string('payment_status')->nullable();
            $table->unsignedInteger('total');
            $table->unsignedInteger('shipping_cost')->nullable();
            $table->unsignedInteger('discount_amount')->nullable();
            $table->unsignedInteger('extra_discount')->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('status')->default('active');
            $table->unsignedBigInteger('category_id');
            $table->softDeletes();
        });

        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedInteger('qty');
            $table->unsignedInteger('total');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->json('product_id')->nullable();
            $table->unsignedTinyInteger('status')->default(0);
        });
    }

    public function test_dashboard_aggregates_real_sales_and_excludes_canceled_orders_from_revenue(): void
    {
        $now = now();
        DB::table('customers')->insert([
            ['id' => 1, 'name' => 'Active customer', 'status' => 1],
            ['id' => 2, 'name' => 'Inactive customer', 'status' => 0],
        ]);
        DB::table('categories')->insert([
            ['id' => 1, 'name' => 'Skin care'],
            ['id' => 2, 'name' => 'Hair care'],
        ]);
        DB::table('products')->insert([
            ['id' => 1, 'name' => 'Serum', 'image' => null, 'status' => 'active', 'category_id' => 1, 'deleted_at' => null],
            ['id' => 2, 'name' => 'Shampoo', 'image' => null, 'status' => 'active', 'category_id' => 2, 'deleted_at' => null],
        ]);
        DB::table('orders')->insert([
            [
                'id' => 1, 'customer_id' => 1, 'order_type' => 'web', 'order_status' => 'delivered',
                'payment_status' => 'paid', 'total' => 100, 'shipping_cost' => 5,
                'discount_amount' => 10, 'extra_discount' => null, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id' => 2, 'customer_id' => 2, 'order_type' => 'pos', 'order_status' => 'pending',
                'payment_status' => 'unpaid', 'total' => 50, 'shipping_cost' => 7,
                'discount_amount' => null, 'extra_discount' => 5, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'id' => 3, 'customer_id' => 1, 'order_type' => 'web', 'order_status' => 'canceled',
                'payment_status' => 'unpaid', 'total' => 500, 'shipping_cost' => 20,
                'discount_amount' => null, 'extra_discount' => null, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);
        DB::table('order_details')->insert([
            ['order_id' => 1, 'product_id' => 1, 'qty' => 2, 'total' => 100],
            ['order_id' => 2, 'product_id' => 2, 'qty' => 1, 'total' => 50],
            ['order_id' => 3, 'product_id' => 1, 'qty' => 10, 'total' => 500],
        ]);
        DB::table('reviews')->insert([
            ['product_id' => json_encode([2]), 'status' => 1],
        ]);

        $service = app(AdminDashboardService::class);
        $summary = $service->summary('month');

        $this->assertSame(3, $summary['summary']['order_count']);
        $this->assertSame(150.0, $summary['summary']['sales_total']);
        $this->assertSame(100.0, $summary['summary']['collected_total']);
        $this->assertSame(50.0, $summary['summary']['outstanding_total']);
        $this->assertSame(12.0, $summary['summary']['delivery_charges']);
        $this->assertSame(15.0, $summary['summary']['discount_total']);
        $this->assertSame(2, $summary['summary']['product_count']);
        $this->assertSame(1, $summary['summary']['customer_count']);

        $analytics = $service->analytics('year');
        $monthIndex = array_search($now->format('M'), $analytics['labels'], true);

        $this->assertNotFalse($monthIndex);
        $this->assertSame(1, $analytics['order_counts']['web'][$monthIndex]);
        $this->assertSame(1, $analytics['order_counts']['pos'][$monthIndex]);
        $this->assertSame([1, 1], $analytics['customer_overview']);
        $this->assertSame('Inactive customer', $analytics['top_customers'][1]['name']);
        $this->assertSame('Shampoo', $analytics['popular_products'][0]['name']);
        $this->assertSame('Serum', $analytics['top_selling_products'][0]['name']);
        $this->assertSame('Skin care', $analytics['top_categories'][0]['name']);
    }
}
