@extends('frontend.customer.layouts.panel')

@section('title', 'My Orders')

@section('customer-content')
    <div class="customer-page-heading">
        <div>
            <h1>My orders</h1>
            <p>Review your order history, download invoices, and manage pending orders.</p>
        </div>
    </div>

    <section class="customer-card">
        <div class="customer-order-tabs">
            @foreach ([
                'all' => 'All',
                'pending' => 'Pending',
                'delivered' => 'Delivered',
                'canceled' => 'Cancelled',
            ] as $key => $label)
                <a class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline-secondary' }}"
                    href="{{ route('customer.orders', ['status' => $key]) }}">
                    {{ $label }} <span class="ms-1">{{ $orderCounts[$key] }}</span>
                </a>
            @endforeach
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-semibold">#{{ $order->invoice_no }}</td>
                            <td>
                                @forelse ($order->orderDetails->take(2) as $detail)
                                    <div>
                                        {{ $detail->product?->name ?? 'Product' }}
                                        @if ($detail->variant)
                                            <small class="text-muted">({{ $detail->variant }})</small>
                                        @endif
                                        × {{ $detail->qty }}
                                    </div>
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
                                <div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="{{ route('customer.orders.invoice', $order->id) }}">Invoice</a>
                                    @if ($order->order_status === 'pending' && ($order->payment_method === 'cod' || in_array($order->payment_status, ['failed', 'cancelled', 'canceled'], true)))
                                        <form method="POST" action="{{ route('customer.orders.cancel', $order->id) }}"
                                            onsubmit="return confirm('Cancel this pending order?')">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button>
                                        </form>
                                    @elseif ($order->order_status === 'pending')
                                        <small class="text-muted">Contact support to cancel this order.</small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-muted">
                                No {{ $status === 'all' ? '' : $status . ' ' }}orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </section>
@endsection
