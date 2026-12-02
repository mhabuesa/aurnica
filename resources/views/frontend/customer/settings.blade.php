@extends('frontend.customer.layouts.panel')

@section('title', 'Account Settings')

@section('customer-content')
    <div class="customer-page-heading">
        <div>
            <h1>Account settings</h1>
            <p>Change your password to keep your account secure.</p>
        </div>
    </div>

    <section class="customer-card">
        <div class="customer-card-header">
            <h2>Change password</h2>
        </div>

        <form class="customer-form" method="POST" action="{{ route('customer.settings.password') }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="current_password">Current password</label>
                    <input id="current_password" name="current_password" type="password" class="form-control" required autocomplete="current-password">
                </div>
                <div class="col-md-7">
                    <label for="password">New password</label>
                    <input id="password" name="password" type="password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <div class="col-md-7">
                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn customer-primary-btn mt-4">Update password</button>
        </form>
    </section>
@endsection
