@extends('frontend.main_master')
@section('user')

        <main class="main">
        	     	<div class="page-header text-center"
     style="background-image: url('{{ !empty($cart_banner->image)
        ? asset($cart_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">
   
        		<div class="container">
        			<h1 class="page-title">Shopping Cart<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
            	<div class="cart">
	                <div class="container">
	                	<div class="row">
	                		<div class="col-lg-9">
	                			<table class="table table-cart table-mobile">
									<thead>
										<tr>
											<th>Image</th>
											<th>Product name</th>
											<th>variaton</th>
											<th>Price</th>
											<th>Quantity</th>
											<th>Total</th>
											<th>Action</th>
										</tr>
									</thead>

									<tbody>
                                     @foreach($cartItems as $item)   
										<tr class="main_row_update">
											<td class="product-col">
												<div class="product">
													<figure class="product-media">
														<a href="{{ route('product.details.index' , [$item->product->id , $item->product->slug ] ) }}">
															<img src="{{ !empty($item->product->thumbnail) ? url($item->product->thumbnail)
                                                                            : url('upload/no_image.jpg')  }}" alt="Product image">
														</a>
													</figure>

													
												</div><!-- End .product -->
											</td>
											<td>
												<h3 class="product-title">
														<a class="product_info_vis" href="{{ route('product.details.index' , [$item->product->id , $item->product->slug ] ) }}"
														  data-product-id="{{ $item->product_id}}"
														>{{ $item->product->name }}</a>
													</h3><!-- End .product-title -->
											</td>
											<td class="var-col">
											@if($item->variation)
											   <input type="hidden" class="vari-id-vishwa" data-variation ="{{$item->variation->id}}">
											@foreach($item->variation->variationValues as $variationValue)
														  <span  class="badge bg-white text-dark border">
																	{{ optional($variationValue->attributeValue)->value }}
															</span>
											@endforeach
											@else
    												<span class="badge bg-white text-dark border">Default</span>										
                                            @endif
											</td>
											<td class="price-col">${{ $item->price }}</td>											
											<td class="quantity-col">
                                                <div class="cart-product-quantity">
                                                    <input type="number" class="form-control cart-qty" data-cart-id="{{ $item->id}}" value="{{ $item->qty}}" min="1"  step="1" data-decimals="0" required>
                                                </div><!-- End .cart-product-quantity -->
                                            </td>
											<td class="total-col">${{ $item->price * $item->qty }}</td>
											<td class="remove-col"><button   data-id="{{ $item->id }}" class="btn-remove remove_cart_item"><i class="icon-close"></i></button></td>
										</tr>
								     @endforeach		
									</tbody>
								</table><!-- End .table table-wishlist -->

	                			<div class="cart-bottom">
			            			<div class="cart-discount">
										@if(session()->has('coupon'))
                                            <div class="coupon-box">
												<div class="coupon-info">
													<span class="coupon-label">Coupon Applied</span>
													<strong class="coupon-code">{{ session('coupon')['code'] ?? ''}}</strong>
												</div>

												<button class="remove-coupon-btn" type="button">
													✕ Remove
												</button>
											</div>

										@else
			            				<form id="couponForm">
			            					<div class="input-group">
				        						<input type="text" name="code" class="form-control" required placeholder="coupon code">
				        						<div class="input-group-append">
													<button class="btn btn-outline-primary-2" type="submit"><i class="icon-long-arrow-right"></i></button>
												</div><!-- .End .input-group-append -->
			        						</div><!-- End .input-group -->
			            				</form>
										@endif
			            			</div><!-- End .cart-discount -->

			            			<a href="{{  route('cart.view') }}" class="btn btn-outline-dark-2"><span>UPDATE CART</span><i class="icon-refresh"></i></a>
		            			</div><!-- End .cart-bottom -->
	                		</div><!-- End .col-lg-9 -->
	                		<aside class="col-lg-3">
	                			<div class="summary summary-cart">
	                				<h3 class="summary-title">Cart Total</h3><!-- End .summary-title -->

	                				<table class="table table-summary">
	                					<tbody>

	                						<tr class="summary-subtotal">
	                							<td>Subtotal:</td>
	                							<td class="grand_subtotal">$0</td>
	                						</tr><!-- End .summary-subtotal -->
										
	                						<tr class="summary-subtotal coupon_discount_main">

	                							<td>Discount:</td>
	                							<td class="coupon_discount">${{ session('coupon')['discount'] ?? 0.00 }} </td>
	                						</tr><!-- End .summary-subtotal -->
										

	                						<tr class="summary-shipping">
	                							<td>Shipping:</td>
	                							<td>&nbsp;</td>
	                						</tr>

	                						<tr class="summary-shipping-row">
	                							<td>
													<div class="custom-control custom-radio">
														<input type="radio" id="free-shipping" name="shipping" class="custom-control-input" checked>
														<label class="custom-control-label shpping_chages_v_title" for="free-shipping">Shipping charges</label>
													</div><!-- End .custom-control -->
	                							</td>
	                							<td class="shpping_chages_v">$0</td>
	                						</tr><!-- End .summary-shipping-row -->


<!-- 
	                						<tr class="summary-shipping-estimate">
	                							<td>Estimate for Your Country<br> <a href="dashboard.html">Change address</a></td>
	                							<td>&nbsp;</td>
	                						</tr>End .summary-shipping-estimate -->

	                						<tr class="summary-total">
	                							<td>Total:</td>
	                							<td class="grand_total_calculation">$0</td>
	                						</tr><!-- End .summary-total -->
	                					</tbody>
	                				</table><!-- End .table table-summary -->

	                				<a href="{{ route('checkout') }}" class="btn btn-outline-primary-2 btn-order btn-block">PROCEED TO CHECKOUT</a>
	                			</div><!-- End .summary -->

		            			<a href="category.html" class="btn btn-outline-dark-2 btn-block mb-3"><span>CONTINUE SHOPPING</span><i class="icon-refresh"></i></a>
	                		</aside><!-- End .col-lg-3 -->
	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .cart -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->





@endsection