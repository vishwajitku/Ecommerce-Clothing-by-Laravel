@extends('frontend.main_master')
@section('user')

<main class="main">
        	<div class="page-header text-center"
     style="background-image: url('{{ !empty($checkout_banner->image)
        ? asset($checkout_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">

        		<div class="container">
        			<h1 class="page-title">Checkout<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav px-1 px-md-4">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>                        
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
            	<div class="checkout">
	                <div class="container">
            			<div class="checkout-discount">
            				<form action="#">
            				</form>
            			</div><!-- End .checkout-discount -->
        @php
            $user = auth()->user();
        @endphp
            			<form id="checkoutForm" action="{{ route('checkout.payment')}}" method="POST">
							@csrf
		                	<div class="row">
		                		<div class="col-lg-9">
		                			<h2 class="checkout-title">Billing Details</h2><!-- End .checkout-title -->
		                						                					
                                        <label>Full Name *</label>
                                        <input type="text" value="{{ $user->name }}" name="name" class="form-control" required>
	            						
	            						<label>Country *</label>
	            						<input type="text" value="{{ $user->country }}" name="country" class="form-control" required>

	            						<label>Street address 1*</label>
	            						<input type="text" value="{{ $user->address }}" name="address1" class="form-control" placeholder="House number and Street name" required>
	            						
                                        <label>Street address 2*</label>
                                        <input type="text" name="address2" class="form-control" placeholder="optional">

	            						<div class="row">
		                					<div class="col-sm-6">
		                						<label>Town / City *</label>
		                						<input type="text" value="{{ $user->city }}" name="city" class="form-control" required>
		                					</div><!-- End .col-sm-6 -->

		                					<div class="col-sm-6">
		                						<label>State / County *</label>
		                						<input type="text" value="{{ $user->country }}" name="state" class="form-control" required>
		                					</div><!-- End .col-sm-6 -->
		                				</div><!-- End .row -->

		                				<div class="row">
		                					<div class="col-sm-6">
		                						<label>Postcode / ZIP *</label>
		                						<input type="text" value="{{ $user->pincode }}" name="pincode" class="form-control" required>
		                					</div><!-- End .col-sm-6 -->

		                					<div class="col-sm-6">
		                						<label>Phone *</label>
		                						<input type="tel" value="{{ $user->phone }}" name="phone" class="form-control" required>
		                					</div><!-- End .col-sm-6 -->
		                				</div><!-- End .row -->

	                					<!-- <label>Email address *</label>
	        							<input type="email" class="form-control" required> -->

	        							<!-- <div class="custom-control custom-checkbox">
											<input type="checkbox" class="custom-control-input" id="checkout-create-acc">
											<label class="custom-control-label" for="checkout-create-acc">Create an account?</label>
										</div> -->

										<!-- <div class="custom-control custom-checkbox">
											<input type="checkbox" class="custom-control-input" id="checkout-diff-address">
											<label class="custom-control-label" for="checkout-diff-address">Ship to a different address?</label>
										</div> -->

	                					<label>Order notes (optional)</label>
	        							<textarea class="form-control" name="notes" cols="30" rows="4" placeholder="Notes about your order, e.g. special notes for delivery"></textarea>
		                		</div><!-- End .col-lg-9 -->
		                		<aside class="col-lg-3">
		                			<div class="summary">
		                				<h3 class="summary-title">Your Order</h3><!-- End .summary-title -->

		                				<table class="table table-summary">
		                					<thead>
		                						<tr>
		                							<th>Product</th>
		                							<th>Total</th>
		                						</tr>
		                					</thead>

		                					<tbody>
                                                @foreach( $cartItems as $item) 
		                						<tr>
		                							<td><a href="{{ route('product.details.index' , [$item->product->id , $item->product->slug ] ) }}">{{ $item->product->name}}</a>
                                                
                                                @if($item->variation)
                                                                <input type="hidden" class="vari-id-vishwa" data-variation ="{{$item->variation->id}}">
                                                                @foreach($item->variation->variationValues as $variationValue)
                                                                            <span  class="badge bg-white text-dark border">
                                                                                        {{ optional($variationValue->attributeValue)->value }}
                                                                                </span>
                                                                @endforeach
                                                                @else
                                                                  
                                                                @endif
                                                
                                                </td>
                                                    			
		                							<td>${{ $item->price }} × {{ $item->qty }}</td>
		                						</tr>
                                                @endforeach
		                						
		                						<tr class="summary-subtotal">
		                							<td>Subtotal:</td>                                                    
                                                    <td class="grand_subtotal">$0</td>  
		                						</tr><!-- End .summary-subtotal -->
		                						<tr>
		                							<td class="shpping_chages_v_title">Shipping:</td>
		                							<td class="shpping_chages_v">$0</td>
		                						</tr>
		                						<tr class="summary-total">
		                							<td>Total:</td>
		                							<td class="grand_total_calculation">$0</td>
		                						</tr><!-- End .summary-total -->
		                					</tbody>
		                				</table><!-- End .table table-summary -->

		                				<div class="accordion-summary" id="accordion-payment">
							
									

										    <div class="card">
										        <div class="card-header" id="heading-3">
										            <h2 class="card-title">
														<input type="hidden" name="payment_method" id="payment_method">
                                                  
														<a class="collapsed" role="button" data-toggle="collapse" href="#collapse-3" aria-expanded="false" aria-controls="collapse-3" onclick="selectPayment('cash_on_delivery')">Cash on Delivery</a>

										                <!-- <a class="collapsed" role="button" data-toggle="collapse" href="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
										                    Cash on delivery
										                </a> -->
										            </h2>
										        </div><!-- End .card-header -->
										        <div id="collapse-3" class="collapse" aria-labelledby="heading-3" data-parent="#accordion-payment">
										            <div class="card-body">Quisque volutpat mattis eros. Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Donec odio. Quisque volutpat mattis eros. 
										            </div><!-- End .card-body -->
										        </div><!-- End .collapse -->
										    </div><!-- End .card -->

										    <div class="card">
										        <div class="card-header" id="heading-4">
										            <h2 class="card-title">

													    <a class="collapsed"  role="button" data-toggle="collapse" href="#collapse-4" aria-expanded="false" aria-controls="collapse-4" onclick="selectPayment('paypal')">PayPal</a>

										                <!-- <a class="collapsed"  role="button" data-toggle="collapse" href="#collapse-4" aria-expanded="false" aria-controls="collapse-4">
										                    PayPal <small class="float-right paypal-link">What is PayPal?</small>
										                </a> -->
										            </h2>
										        </div><!-- End .card-header -->
										        <div id="collapse-4" class="collapse" aria-labelledby="heading-4" data-parent="#accordion-payment">
										            <div class="card-body">
										                Nullam malesuada erat ut turpis. Suspendisse urna nibh, viverra non, semper suscipit, posuere a, pede. Donec nec justo eget felis facilisis fermentum.
										            </div><!-- End .card-body -->
										        </div><!-- End .collapse -->
										    </div><!-- End .card -->

										    <div class="card">
										        <div class="card-header" id="heading-5">
										            <h2 class="card-title">
										                <a class="collapsed"  role="button" data-toggle="collapse" href="#collapse-5" aria-expanded="false" aria-controls="collapse-5" onclick="selectPayment('stripe')">Card
													     <img src="{{ asset('frontend/assets/images/payments-summary.png')}}" alt="payments cards">
										                </a>
										            </h2>
										        </div><!-- End .card-header -->
										        <div id="collapse-5" class="collapse" aria-labelledby="heading-5" data-parent="#accordion-payment">
										            <div class="card-body"> Donec nec justo eget felis facilisis fermentum.Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Donec odio. Quisque volutpat mattis eros. Lorem ipsum dolor sit ame.
										            </div><!-- End .card-body -->
										        </div><!-- End .collapse -->
										    </div><!-- End .card -->
										</div><!-- End .accordion -->

		                				<button type="submit" class="btn btn-outline-primary-2 btn-order btn-block">
		                					<span class="btn-text">Place Order</span>
		                					<span class="btn-hover-text">Proceed to Checkout</span>
		                				</button>
		                			</div><!-- End .summary -->
		                		</aside><!-- End .col-lg-3 -->
		                	</div><!-- End .row -->
            			</form>
	                </div><!-- End .container -->
                </div><!-- End .checkout -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->



@endsection