@extends('frontend.layouts.app')

@section('title', 'Payment verification pending')

@section('content')
    <section class="container py-5 text-center">
        <h1>Payment verification pending</h1>
        <p>Order invoice: <strong>{{ $invoiceNumber }}</strong></p>
        <p>We could not confirm your bKash payment yet. Please do not place another order or pay again.</p>
        <p>Refresh this page to check again, or contact support with your order details.</p>
        <a href="{{ route('index') }}" class="btn btn-primary">Return to home</a>
    </section>
@endsection
