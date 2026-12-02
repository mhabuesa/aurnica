<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardService
{
    private const EXCLUDED_ORDER_STATUSES = ['canceled', 'returned'];

    private const ORDER_STATUSES = [
        'pending' => ['label' => 'Pending', 'color' => 'warning'],
        'on_review' => ['label' => 'On review', 'color' => 'info'],
        'schedule' => ['label' => 'Scheduled', 'color' => 'info'],
        'confirmed' => ['label' => 'Confirmed', 'color' => 'primary'],
        'out_for_delivery' => ['label' => 'Out for delivery', 'color' => 'warning'],
        'delivered' => ['label' => 'Delivered', 'color' => 'success'],
        'failed' => ['label' => 'Failed delivery', 'color' => 'danger'],
        'canceled' => ['label' => 'Canceled', 'color' => 'danger'],
        'returned' => ['label' => 'Returned', 'color' => 'secondary'],
    ];

    public function summary(string $period): array
    {
        $query = DB::table('orders');
        $range = $this->summaryRange($period);

        if ($range !== null) {
            $query->whereBetween('created_at', $range);
        }

        $totals = $query->selectRaw("
            COUNT(*) AS order_count,
            COALESCE(SUM(CASE WHEN order_status NOT IN ('canceled', 'returned') THEN total ELSE 0 END), 0) AS sales_total,
            COALESCE(SUM(CASE WHEN order_status NOT IN ('canceled', 'returned') AND payment_status = 'paid' THEN total ELSE 0 END), 0) AS collected_total,
            COALESCE(SUM(CASE WHEN order_status NOT IN ('canceled', 'returned') AND (payment_status IS NULL OR payment_status <> 'paid') THEN total ELSE 0 END), 0) AS outstanding_total,
            COALESCE(SUM(CASE WHEN order_status NOT IN ('canceled', 'returned') THEN COALESCE(shipping_cost, 0) ELSE 0 END), 0) AS delivery_charges,
            COALESCE(SUM(CASE WHEN order_status NOT IN ('canceled', 'returned') THEN COALESCE(discount_amount, 0) + COALESCE(extra_discount, 0) ELSE 0 END), 0) AS discount_total,
            SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
            SUM(CASE WHEN order_status = 'on_review' THEN 1 ELSE 0 END) AS on_review_count,
            SUM(CASE WHEN order_status = 'schedule' THEN 1 ELSE 0 END) AS schedule_count,
            SUM(CASE WHEN order_status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_count,
            SUM(CASE WHEN order_status = 'out_for_delivery' THEN 1 ELSE 0 END) AS out_for_delivery_count,
            SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) AS delivered_count,
            SUM(CASE WHEN order_status = 'failed' THEN 1 ELSE 0 END) AS failed_count,
            SUM(CASE WHEN order_status = 'canceled' THEN 1 ELSE 0 END) AS canceled_count,
            SUM(CASE WHEN order_status = 'returned' THEN 1 ELSE 0 END) AS returned_count
        ")->first();

        $statuses = [];
        foreach (self::ORDER_STATUSES as $status => $metadata) {
            $statuses[] = [
                'key' => $status,
                'label' => $metadata['label'],
                'color' => $metadata['color'],
                'count' => (int) ($totals->{$status . '_count'} ?? 0),
            ];
        }

        return [
            'period' => $period,
            'period_label' => match ($period) {
                'today' => 'Today',
                'month' => 'This month',
                default => 'Overall',
            },
            'summary' => [
                'order_count' => (int) ($totals->order_count ?? 0),
                'sales_total' => (float) ($totals->sales_total ?? 0),
                'collected_total' => (float) ($totals->collected_total ?? 0),
                'outstanding_total' => (float) ($totals->outstanding_total ?? 0),
                'delivery_charges' => (float) ($totals->delivery_charges ?? 0),
                'discount_total' => (float) ($totals->discount_total ?? 0),
                'product_count' => Product::query()->where('status', 'active')->count(),
                'customer_count' => Customer::query()->where('status', 1)->count(),
            ],
            'statuses' => $statuses,
        ];
    }

    public function analytics(string $period): array
    {
        [$start, $end] = $this->analyticsRange($period);
        $bucketExpression = $this->bucketExpression($period);
        $channelExpression = "COALESCE(NULLIF(order_type, ''), 'web')";

        $rows = DB::table('orders')
            ->whereBetween('created_at', [$start, $end])
            ->whereNotIn('order_status', self::EXCLUDED_ORDER_STATUSES)
            ->selectRaw("
                {$bucketExpression} AS period_key,
                {$channelExpression} AS channel,
                COUNT(*) AS order_count,
                COALESCE(SUM(total), 0) AS sales_total,
                COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN total ELSE 0 END), 0) AS collected_total,
                COALESCE(SUM(shipping_cost), 0) AS delivery_charges
            ")
            ->groupByRaw("{$bucketExpression}, {$channelExpression}")
            ->get();

        $periods = $this->periods($period, $start, $end);
        $keys = array_column($periods, 'key');
        $series = [
            'web_orders' => array_fill(0, count($keys), 0),
            'pos_orders' => array_fill(0, count($keys), 0),
            'sales' => array_fill(0, count($keys), 0),
            'collected' => array_fill(0, count($keys), 0),
            'delivery' => array_fill(0, count($keys), 0),
        ];
        $positions = array_flip($keys);

        foreach ($rows as $row) {
            $key = (string) $row->period_key;
            if (!isset($positions[$key])) {
                continue;
            }

            $position = $positions[$key];
            $channel = $row->channel === 'pos' ? 'pos' : 'web';
            $series[$channel . '_orders'][$position] = (int) $row->order_count;
            $series['sales'][$position] += (float) $row->sales_total;
            $series['collected'][$position] += (float) $row->collected_total;
            $series['delivery'][$position] += (float) $row->delivery_charges;
        }

        $customers = DB::table('customers')
            ->selectRaw('
                SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS active_count,
                SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS inactive_count
            ')
            ->first();

        return [
            'period' => $period,
            'labels' => array_column($periods, 'label'),
            'order_counts' => [
                'web' => $series['web_orders'],
                'pos' => $series['pos_orders'],
            ],
            'earnings' => [
                'sales' => $series['sales'],
                'collected' => $series['collected'],
                'delivery' => $series['delivery'],
            ],
            'customer_overview' => [
                (int) ($customers->active_count ?? 0),
                (int) ($customers->inactive_count ?? 0),
            ],
            'top_customers' => $this->topCustomers($start, $end),
            'popular_products' => $this->popularProducts(),
            'top_selling_products' => $this->topSellingProducts($start, $end, 'units_sold'),
            'top_revenue_products' => $this->topSellingProducts($start, $end, 'revenue'),
            'top_categories' => $this->topCategories($start, $end),
        ];
    }

    private function summaryRange(string $period): ?array
    {
        $now = Carbon::now();

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            default => null,
        };
    }

    private function analyticsRange(string $period): array
    {
        $now = Carbon::now();

        return match ($period) {
            'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            default => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
        };
    }

    private function bucketExpression(string $period): string
    {
        $driver = DB::connection()->getDriverName();

        if ($period === 'year') {
            return match ($driver) {
                'mysql', 'mariadb' => "DATE_FORMAT(created_at, '%Y-%m')",
                'sqlite' => "strftime('%Y-%m', created_at)",
                'pgsql' => "TO_CHAR(created_at, 'YYYY-MM')",
                'sqlsrv' => "FORMAT(created_at, 'yyyy-MM')",
                default => throw new \LogicException("Dashboard analytics do not support the [{$driver}] database driver."),
            };
        }

        return match ($driver) {
            'mysql', 'mariadb' => 'DATE(created_at)',
            'sqlite' => 'date(created_at)',
            'pgsql' => 'CAST(created_at AS DATE)',
            'sqlsrv' => 'CONVERT(date, created_at)',
            default => throw new \LogicException("Dashboard analytics do not support the [{$driver}] database driver."),
        };
    }

    private function periods(string $period, Carbon $start, Carbon $end): array
    {
        $cursor = $period === 'year' ? $start->copy()->startOfMonth() : $start->copy()->startOfDay();
        $periods = [];

        while ($cursor <= $end) {
            $periods[] = [
                'key' => $period === 'year' ? $cursor->format('Y-m') : $cursor->format('Y-m-d'),
                'label' => match ($period) {
                    'year' => $cursor->format('M'),
                    'month' => $cursor->format('j M'),
                    default => $cursor->format('D'),
                },
            ];
            $period === 'year' ? $cursor->addMonth() : $cursor->addDay();
        }

        return $periods;
    }

    private function topCustomers(Carbon $start, Carbon $end): array
    {
        return DB::table('orders')
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.order_status', self::EXCLUDED_ORDER_STATUSES)
            ->selectRaw('customers.id, customers.name, COUNT(orders.id) AS order_count, COALESCE(SUM(orders.total), 0) AS spend')
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('spend')
            ->limit(6)
            ->get()
            ->map(fn ($customer) => [
                'name' => $customer->name ?: 'Customer',
                'order_count' => (int) $customer->order_count,
                'spend' => (float) $customer->spend,
            ])
            ->all();
    }

    private function popularProducts(): array
    {
        return Product::query()
            ->select(['id', 'name', 'image'])
            ->where('status', 'active')
            ->withReviewCount()
            ->orderByDesc('reviews_count')
            ->limit(6)
            ->get()
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'image_url' => $product->image ? asset($product->image) : null,
                'reviews_count' => (int) $product->reviews_count,
            ])
            ->all();
    }

    private function topSellingProducts(Carbon $start, Carbon $end, string $orderBy): array
    {
        $query = DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->whereNull('products.deleted_at')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.order_status', self::EXCLUDED_ORDER_STATUSES)
            ->selectRaw('
                products.id,
                products.name,
                products.image,
                COALESCE(SUM(order_details.qty), 0) AS units_sold,
                COALESCE(SUM(order_details.total), 0) AS revenue
            ')
            ->groupBy('products.id', 'products.name', 'products.image');

        $rows = $query
            ->orderByDesc($orderBy)
            ->limit(6)
            ->get();

        return $rows->map(fn ($product) => [
            'name' => $product->name,
            'image_url' => $product->image ? asset($product->image) : null,
            'units_sold' => (int) $product->units_sold,
            'revenue' => (float) $product->revenue,
        ])->all();
    }

    private function topCategories(Carbon $start, Carbon $end): array
    {
        return DB::table('order_details')
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->join('products', 'products.id', '=', 'order_details.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereNull('products.deleted_at')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.order_status', self::EXCLUDED_ORDER_STATUSES)
            ->selectRaw('categories.id, categories.name, COALESCE(SUM(order_details.qty), 0) AS units_sold, COALESCE(SUM(order_details.total), 0) AS revenue')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get()
            ->map(fn ($category) => [
                'name' => $category->name,
                'units_sold' => (int) $category->units_sold,
                'revenue' => (float) $category->revenue,
            ])
            ->all();
    }
}
