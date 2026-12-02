<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\OrderStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $customer = auth('customer')->user();
        $orders = $customer->orders();
        $orderCounts = (clone $orders)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered")
            ->selectRaw("SUM(CASE WHEN order_status IN ('canceled', 'cancelled') THEN 1 ELSE 0 END) as canceled")
            ->first();

        $recentOrders = (clone $orders)
            ->with('orderDetails.product')
            ->latest()
            ->limit(5)
            ->get();

        return view('frontend.customer.dashboard', compact('customer', 'orderCounts', 'recentOrders'));
    }

    public function orders(Request $request)
    {
        $status = $request->query('status', 'all');
        abort_unless(in_array($status, ['all', 'pending', 'delivered', 'canceled'], true), 404);

        $customerOrders = auth('customer')->user()->orders();
        $orderCounts = (clone $customerOrders)
            ->selectRaw("SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN order_status = 'delivered' THEN 1 ELSE 0 END) as delivered")
            ->selectRaw("SUM(CASE WHEN order_status IN ('canceled', 'cancelled') THEN 1 ELSE 0 END) as canceled")
            ->first();
        $orderCounts = [
            'all' => (clone $customerOrders)->count(),
            'pending' => (int) $orderCounts->pending,
            'delivered' => (int) $orderCounts->delivered,
            'canceled' => (int) $orderCounts->canceled,
        ];

        $orders = (clone $customerOrders)
            ->with('orderDetails.product')
            ->when($status !== 'all', function ($query) use ($status) {
                if ($status === 'canceled') {
                    $query->whereIn('order_status', ['canceled', 'cancelled']);
                } else {
                    $query->where('order_status', $status);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('frontend.customer.order', compact('orders', 'status', 'orderCounts'));
    }

    public function invoice(int $orderId)
    {
        $order = auth('customer')->user()->orders()
            ->with('orderDetails.product')
            ->whereKey($orderId)
            ->firstOrFail();

        return view('frontend.customer.invoice', compact('order'));
    }

    public function cancelOrder(int $orderId)
    {
        $customer = auth('customer')->user();
        $result = DB::transaction(function () use ($customer, $orderId) {
            $ownedOrder = $customer->orders()->whereKey($orderId)->firstOrFail();
            $transactions = Transaction::where('payment_type', 'product')
                ->where('payable_id', $ownedOrder->id)
                ->whereIn('status', ['pending', 'paid'])
                ->lockForUpdate()
                ->get();
            $order = $customer->orders()->whereKey($ownedOrder->id)->lockForUpdate()->firstOrFail();

            if ($order->order_status !== 'pending') {
                return 'not_pending';
            }

            if ($order->payment_status === 'paid' || $transactions->contains('status', 'paid')) {
                return 'paid';
            }

            if ($transactions->contains('status', 'pending')) {
                return 'processing';
            }

            if (
                $order->payment_method !== 'cod'
                && !in_array($order->payment_status, ['failed', 'cancelled', 'canceled'], true)
            ) {
                return 'processing';
            }

            if (!in_array($order->payment_status, ['failed', 'cancelled', 'canceled'], true)) {
                OrderStockService::restore($order);
            }

            $order->update(['order_status' => 'canceled']);

            return 'cancelled';
        });

        if ($result === 'paid') {
            return back()->with('error', 'Paid orders cannot be cancelled online. Please contact customer support for a refund or cancellation.');
        }

        if ($result === 'processing') {
            return back()->with('error', 'This payment is still processing or requires support. Please contact customer support before cancelling.');
        }

        if ($result !== 'cancelled') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        return back()->with('success', 'Your order has been cancelled.');
    }

    public function profile()
    {
        return view('frontend.customer.profile', [
            'customer' => auth('customer')->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $customer = auth('customer')->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
        ]);

        $customer->update($validated);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function address()
    {
        return view('frontend.customer.address', [
            'customer' => auth('customer')->user(),
        ]);
    }

    public function updateAddress(Request $request)
    {
        $validated = $request->validate([
            'address' => ['required', 'string', 'max:255'],
        ]);

        auth('customer')->user()->update($validated);

        return back()->with('success', 'Your address has been updated.');
    }

    public function settings()
    {
        return view('frontend.customer.settings', [
            'customer' => auth('customer')->user(),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:customer'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        auth('customer')->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Your password has been updated.');
    }
}
