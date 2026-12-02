@extends('frontend.customer.layouts.panel')

@section('title', 'My Address')

@section('customer-content')
    <div class="customer-page-heading">
        <div>
            <h1>Delivery address</h1>
            <p>Save your usual delivery address for future orders.</p>
        </div>
    </div>

    <section class="customer-card">
        <form class="customer-form" method="POST" action="{{ route('customer.address.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="5" maxlength="1000" required autocomplete="street-address">{{ old('address', $customer->address) }}</textarea>
            </div>

            <button type="submit" class="btn customer-primary-btn">Save address</button>
        </form>
    </section>
@endsection
