@extends('frontend.main_master')
@section('user')

<div class="container py-5">

    {{-- Success Header --}}
    <div class="text-center mb-5">
        <div class="mb-3">
            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                 style="width:90px;height:90px;">
                <i class="bi bi-check" style="font-size:80px; color:white"></i>
            </div>
        </div>

        <h2 class="fw-bold">Order Placed Successfully 🎉</h2>
        <p class="text-muted mb-1">
            Thank you for your purchase!
        </p>
        <p class="small text-secondary">
            Order ID: <strong>#{{ $order->order_number }}</strong>
        </p>




        <div class="mt-4">
    <a href="{{ route('dashboard') }}#tab-orders" 
       class="btn btn-success px-5  py-4 cursor-pointer">
        Go to order details
   </a>
</div>

    </div>


    

</div>

@endsection
