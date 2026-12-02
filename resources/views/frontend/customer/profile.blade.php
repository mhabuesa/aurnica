@extends('frontend.customer.layouts.panel')

@section('title', 'My Profile')

@section('customer-content')
    <div class="customer-page-heading">
        <div>
            <h1>My profile</h1>
            <p>Keep your contact details up to date.</p>
        </div>
    </div>

    <section class="customer-card">
        <form class="customer-form" method="POST" action="{{ route('customer.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name">Full name</label>
                    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $customer->name) }}" required maxlength="255" autocomplete="name">
                </div>
                <div class="col-md-6">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $customer->email) }}" maxlength="255" autocomplete="email">
                </div>
                <div class="col-md-6">
                    <label for="phone">Phone number</label>
                    <input id="phone" type="text" class="form-control" value="{{ $customer->phone }}" readonly>
                    <small class="form-text text-muted">Contact support if you need to change your phone number.</small>
                </div>
            </div>

            <button type="submit" class="btn customer-primary-btn mt-4">Save changes</button>
        </form>
    </section>
@endsection
