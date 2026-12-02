@extends('frontend.layouts.app')

@push('header_script')
    @include('frontend.customer.partials.panel-styles')
@endpush

@section('content')
    <div class="container customer-panel-container py-5">
        <div class="row g-4">
            @include('frontend.customer.partials.sidebar')

            <main class="col-lg-9 col-md-8">
                <div class="customer-content">
                    @include('frontend.customer.partials.flash')
                    @yield('customer-content')
                </div>
            </main>
        </div>
    </div>
@endsection
