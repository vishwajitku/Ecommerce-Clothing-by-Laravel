@extends('frontend.main_master')
@section('title', 'Payment Successful')
@section('user')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm p-4 text-center">
                <h2 class="text-success mb-3">
                    <i class="icon-check-circle"></i> Payment Successful!
                </h2>

                 <p>Your payment of 
                    <strong>₹{{ number_format($session->amount_total / 100, 2) }}</strong> has been received.
                </p>

                <ul class="list-group my-3 text-left">
                    <li class="list-group-item">
                        <p><strong>Email:</strong> {{ $customerEmail }}</p>
                    </li>
                    <li class="list-group-item">
                        <strong>Payment ID:</strong> {{ $session->payment_intent }}
                    </li>
                    <li class="list-group-item">
                        <strong>Payment Method:</strong> {{ $session->payment_method_types[0] ?? 'Stripe' }}
                    </li>
                    {{-- Optional: Show order metadata if saved --}}
                    {{-- <li class="list-group-item">
                        <strong>Order ID:</strong> {{ $order->id ?? 'N/A' }}
                    </li> --}}
                </ul>

                <a href="{{ route('index') }}" class="btn btn-primary mt-3">
                    Continue Shopping
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
