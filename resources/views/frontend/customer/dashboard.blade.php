@extends('frontend.customer.layouts.panel')

@section('title', 'Customer Dashboard')

@section('customer-content')
    <div class="customer-page-heading">
        <div>
            <h1>Welcome back, {{ $customer->name }}</h1>
            <p>Track your orders and manage your account details.</p>
        </div>
        <a href="{{ route('customer.orders') }}" class="btn customer-primary-btn">View all orders</a>
    </div>

    <div class="customer-stats">
        <div class="customer-stat">
            <span>Total orders</span>
            <strong>{{ number_format((int) $orderCounts->total) }}</strong>
        </div>
        <div class="customer-stat">
            <span>Pending</span>
            <strong>{{ number_format((int) $orderCounts->pending) }}</strong>
        </div>
        <div class="customer-stat">
            <span>Delivered</span>
            <strong>{{ number_format((int) $orderCounts->delivered) }}</strong>
        </div>
        <div class="customer-stat">
            <span>Cancelled</span>
            <strong>{{ number_format((int) $orderCounts->canceled) }}</strong>
        </div>
    </div>

    <section class="customer-card">
        <div class="customer-card-header">
            <h2>Recent orders</h2>
            <a href="{{ route('customer.orders') }}">Order history <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>

        <div class="table-responsive">
            <table class="table customer-order-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Items</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="fw-semibold">#{{ $order->invoice_no }}</td>
                            <td>
                                @forelse ($order->orderDetails->take(2) as $detail)
                                    <div>{{ $detail->product?->name ?? 'Product' }} × {{ $detail->qty }}</div>
                                @empty
                                    <span class="text-muted">No items</span>
                                @endforelse
                                @if ($order->orderDetails->count() > 2)
                                    <small class="text-muted">+{{ $order->orderDetails->count() - 2 }} more</small>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td>
                                <span class="badge {{ $order->order_status === 'pending' ? 'bg-warning text-dark' : ($order->order_status === 'delivered' ? 'bg-success' : (in_array($order->order_status, ['canceled', 'cancelled'], true) ? 'bg-secondary' : 'bg-info text-dark')) }}">
                                    {{ ucwords(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </td>
                            <td>৳{{ number_format((float) $order->total) }}</td>
                            <td>
                                <a class="customer-link" href="{{ route('customer.orders.invoice', $order->id) }}">Invoice</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-muted">You have not placed any orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="customer-card">
        <div class="customer-card-header">
            <h2>Account details</h2>
            <a href="{{ route('customer.profile') }}">Edit profile</a>
        </div>
        <div class="row g-3">
            <div class="col-sm-6">
                <small class="text-muted d-block">Name</small>
                <strong>{{ $customer->name }}</strong>
            </div>
            <div class="col-sm-6">
                <small class="text-muted d-block">Phone</small>
                <strong>{{ $customer->phone }}</strong>
            </div>
            <div class="col-sm-6">
                <small class="text-muted d-block">Email</small>
                <strong>{{ $customer->email ?: 'Not provided' }}</strong>
            </div>
            <div class="col-sm-6">
                <small class="text-muted d-block">Address</small>
                <strong>{{ $customer->address ?: 'Not provided' }}</strong>
            </div>
        </div>
    </section>
@endsection
