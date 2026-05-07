@extends('frontend.main_master')
@section('user')


<main class="main">
        	<div class="page-header text-center"  style="background-image: url('{{ !empty($product_category_banner->image)
        ? asset($product_category_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">
        		<div class="container">
        			<h1 class="page-title">Product Category<span>Elements</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav px-1 px-md-4">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>                        
                        <li class="breadcrumb-item active"><a href="{{ route('categories.view') }}">Product Category</a></li>                        
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
                <div class="container">
                	<h2 class="title text-center mb-3">Category</h2><!-- End .title mb-2 -->

                	<div class="row">
                        @foreach($categories as $item)
                		<div class="col-md-6">
                			<div class="banner banner-cat">
	                			<a href="{{ route('shop.category', [$item->category_slug , $item->id ]) }}">
	                				<img src="{{ asset($item->image ?? 'no_image') }}" style="max-height:250px; object-fit:cover;" alt="Banner">
	                			</a>

	                			<div class="banner-content">
	                				<h3 class="banner-title">{{ $item->category_name }}</h3><!-- End .banner-title -->
	                				<h4 class="banner-subtitle">{{$item->products_count }} Products</h4><!-- End .banner-subtitle -->
	                				<a href="{{ route('shop.category', [$item->category_slug , $item->id ]) }}" class="banner-link">Shop Now</a>
	                			</div><!-- End .banner-content -->
                			</div><!-- End .banner -->
                		</div><!-- End .col-md-6 --> 
                       @endforeach                		
                	</div><!-- End .row -->

                	<hr class="mb-4">
                  @foreach($subcategories as $item)
                	<h2 class="title text-center mb-3">{{ $item->first()->category->category_name }}</h2><!-- End .title mb-2 -->

                                  <div class="owl-carousel owl-simple" data-toggle="owl" 
                        data-owl-options='{
                            "nav": false, 
                            "dots": true,
                            "margin": 20,
                            "loop": false,
                            "responsive": {
                                "0": {
                                    "items":2
                                },
                                "480": {
                                    "items":2
                                },
                                "768": {
                                    "items":3
                                },
                                "992": {
                                    "items":4
                                },
                                "1200": {
                                    "items":5,
                                    "nav": true,
                                    "dots": false
                                }
                            }
                        }'>
                     @foreach($item as $Inneritem)
            			<div class="banner banner-cat">
                			<a href="{{ route('shop.subcategory', [$Inneritem->subcategory_slug , $Inneritem->id ]) }}">
                				<img src="{{ $Inneritem->image ? asset($Inneritem->image) : asset('frontend/assets/images/category/4cols/banner-1.jpg') }}" alt="Banner">
                			</a>

                			<div class="banner-content banner-content-static text-center">
                				<h3 class="banner-title">{{ $Inneritem->subcategory_name}}</h3><!-- End .banner-title -->
                				<h4 class="banner-subtitle">{{ $Inneritem->products_count}} Products</h4><!-- End .banner-subtitle -->
                				<a href="{{ route('shop.subcategory', [$Inneritem->subcategory_slug , $Inneritem->id ]) }}" class="banner-link">Shop Now</a>
                			</div><!-- End .banner-content -->
            			</div><!-- End .banner -->
            		   @endforeach
        			</div><!-- End .banners-carousel owl-carousel owl-simple -->
                 @endforeach

                </div><!-- End .container -->

				

            </div><!-- End .page-content -->
 </main><!-- End .main -->



@endsection