@extends('frontend.layouts.app')

@section('title', 'Order Invoice')

@push('header_script')
    @include('frontend.customer.partials.panel-styles')
@endpush

@section('content')
    <article class="customer-invoice">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <h1>Order invoice</h1>
                <p class="text-muted mb-0">{{ config('app.name') }}</p>
            </div>
            <div class="customer-invoice-actions d-flex gap-2">
                <a href="{{ route('customer.orders') }}" class="btn btn-outline-secondary">Back to orders</a>
                <button type="button" class="btn customer-primary-btn" onclick="window.print()">Print invoice</button>
            </div>
        </div>

        <div class="customer-invoice-meta">
            <div>
                <small class="text-muted d-block">Invoice number</small>
                <strong>#{{ $order->invoice_no }}</strong>
            </div>
            <div>
                <small class="text-muted d-block">Order date</small>
                <strong>{{ $order->created_at->format('M d, Y') }}</strong>
            </div>
            <div>
                <small class="text-muted d-block">Order status</small>
                <strong>{{ ucwords(str_replace('_', ' ', $order->order_status)) }}</strong>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <h2 class="h6 fw-bold">Customer</h2>
                <div>{{ auth('customer')->user()->name }}</div>
                <div>{{ auth('customer')->user()->phone }}</div>
                @if (auth('customer')->user()->email)
                    <div>{{ auth('customer')->user()->email }}</div>
                @endif
            </div>
            <div class="col-md-6">
                <h2 class="h6 fw-bold">Delivery address</h2>
                <div>{{ $order->shipping_address ?: auth('customer')->user()->address ?: 'Not provided' }}</div>
                <div>Payment: {{ ucwords(str_replace('_', ' ', $order->payment_method ?: 'Not specified')) }}</div>
                <div>Payment status: {{ ucwords(str_replace('_', ' ', $order->payment_status ?: 'Unpaid')) }}</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table customer-order-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variation</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderDetails as $detail)
                        <tr>
                            <td>{{ $detail->product?->name ?? 'Product' }}</td>
                            <td>{{ $detail->variant ?: '—' }}</td>
                            <td>৳{{ number_format((float) $detail->price, 2) }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td class="text-end">৳{{ number_format((float) $detail->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-3">
            <div class="col-sm-7 col-md-5">
                <div class="d-flex justify-content-between py-1">
                    <span>Subtotal</span>
                    <strong>৳{{ number_format((float) ($order->subtotal ?? $order->orderDetails->sum('total')), 2) }}</strong>
                </div>
                @if ((float) $order->discount_amount > 0)
                    <div class="d-flex justify-content-between py-1">
                        <span>Discount</span>
                        <strong>- ৳{{ number_format((float) $order->discount_amount, 2) }}</strong>
                    </div>
                @endif
                @if ((float) $order->shipping_cost > 0)
                    <div class="d-flex justify-content-between py-1">
                        <span>Delivery</span>
                        <strong>৳{{ number_format((float) $order->shipping_cost, 2) }}</strong>
                    </div>
                @endif
                <div class="d-flex justify-content-between mt-2 border-top pt-3 fs-5">
                    <strong>Total</strong>
                    <strong>৳{{ number_format((float) $order->total, 2) }}</strong>
                </div>
            </div>
        </div>
    </article>
@endsection
