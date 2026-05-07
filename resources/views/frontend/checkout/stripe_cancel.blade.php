@extends('frontend.main_master')
@section('title', 'Payment Canceled')
@section('user')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm p-4 text-center">
                <h2 class="text-danger mb-3">
                    <i class="icon-x-circle"></i> Payment Canceled
                </h2>

                <p class="lead">
                    Your payment was not completed. <br>
                    No charges were made to your account.
                </p>

                <p>
                    You can try again or return to your cart.
                </p>

                <div class="mt-4">
                    <a href="{{ route('checkout') }}" class="btn btn-warning mr-2">
                        Retry Payment
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-secondary">
                        Go to Home
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
