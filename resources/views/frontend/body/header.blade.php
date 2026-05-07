@php
 $data =  App\Models\Pages::first();
@endphp

  <header class="header header-7">
            <div class="header-top">
                <div class="container-fluid py-2">
                    <div class="header-left mt-1 mb-1">
                          <div class="social-icons social-icons-color">
                            @if(isset($data->facebook_link))
                            <a href="{{ $data->facebook_link }}" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>                            
                            @endif

                            @if(isset($data->instagram_link))
                             <a href="{{ $data->instagram_link }}" class="social-icon" title="Pinterest" target="_blank"><i class="icon-instagram"></i></a>
                            @endif

                            @if(isset($data->other_link))
                            <a href="{{ $data->other_link }}" class="social-icon" title="Instagram" target="_blank"><i class="icon-pinterest-p"></i></a>
                            @endif

                            @if(isset($data->youtube_link))
                            <a href="{{ $data->youtube_link }}" class="social-icon"  target="_blank"><i class="bi bi-youtube"></i></a>
                            @endif
    
                            @if(isset($data->twitter_link))
                            <a href="{{ $data->twitter_link }}" class="social-icon"  target="_blank"><i class="bi bi-twitter-x"></i></a>
                            @endif
    
                                                        
                        </div><!-- End .soial-icons -->
                    </div><!-- End .header-left -->

                    <div class="header-right">
                        <ul class="top-menu">
                            <li>
                                <a href="#">Links</a>
                                <ul>
                                    <li><a href="tel:{{$data->phone}}"><i class="icon-phone"></i>Call: {{$data->phone}}</a></li>                                   
                                    <li><a href="{{ route('about.us')}}">About Us</a></li>
                                    <li><a href="{{ route('contact.us')}}">Contact Us</a></li>
                                    @if(Auth::check())
                                    <li><a href="{{ route('dashboard') }}" ><i class="icon-user"></i>Dashboard</a></li>
                                    @else
                                    <li><a href="{{ route('login' , ['redirect_to' => url()->current()] ) }}" ><i class="icon-user"></i>Login</a></li>
                                    @endif
                                </ul>
                            </li>
                        </ul><!-- End .top-menu -->
                    </div><!-- End .header-right -->
                </div><!-- End .container-fluid -->
            </div><!-- End .header-top -->

            <div class="header-middle sticky-header">
                <div class="container-fluid">
                    <div class="header-left">
                        <button class="mobile-menu-toggler">
                            <span class="sr-only">Toggle mobile menu</span>
                            <i class="icon-bars"></i>
                        </button>
                        
                        <a href="{{ route('index') }}" class="">
                            <img src="{{ isset($data->logo) ? asset($data->logo) : url('/uplaod/no_image.jpg') }}" alt="Molla Logo" width="105" height="25">
                        </a>

                        <nav class="main-nav">
                            <ul class="menu sf-arrows">
                                <li class="megamenu-container active">
                                    <a href="{{ route('index') }}" style="padding-left:3rem; padding-right:1rem">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('shop') }}" class="sf-with-ul">Shop</a>

                                    <div class="megamenu megamenu-md">
                                        <div class="row no-gutters">
                                            <div class="col-md-8">
                                                <div class="menu-col">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="menu-title">Shop with sidebar</div><!-- End .menu-title -->
                                                            <ul>
                                                                <li><a href="{{route('shop.view' , 'featured' )}}">Featured</a></li>
                                                                <li><a href="{{route('shop.view' , 'new' )}}">New Arrival</a></li>
                                                                <li><a href="{{route('shop.view' , 'sale' )}}">SALE</a></li>
                                                                <li><a href="{{route('shop.view' , 'limitded_edition' )}}">Limited Edition</a></li>
                                                            </ul>
                                                        
                                                        </div><!-- End .col-md-6 -->

                                                        <div class="col-md-4">
                                                            <div class="menu-title">Product Category</div><!-- End .menu-title -->
                                                            <ul >
                                                                
                                                                @foreach($categories as $item)
                                                                 <li ><a href="{{ route('shop.category', [$item->category_slug , $item->id ]) }}">{{ $item->category_name  }}</a></li>     
                                                                      @foreach($item->subcategories->take(3) as $itemInner)
                                                                         <li><a href="{{ route('shop.subcategory', [$itemInner->subcategory_slug , $itemInner->id ]) }}">-{{ $itemInner->subcategory_name }}</a></li>
                                                                      @endforeach                                                                    
                                                               @endforeach

                                                               <a href="{{ route('shop') }}"><strong>view all</strong></a>
                                                            </ul>
                                                            
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="menu-title">shop pages</div><!-- End .menu-title -->
                                                            <ul >
                                                                
                                                                 <li><a href="{{route('cart.view')}}">Cart</a></li>
                                                                <li><a href="{{route('checkout')}}">Checkout</a></li>
                                                                <li><a href="{{route('dashboard')}}">My account</a></li>
                                                                <li><a href="{{route('wishlist.view' )}}">Wishlist</a></li>

                                                            </ul>
                                                            
                                                        </div>
                                                    </div><!-- End .row -->
                                                </div><!-- End .menu-col -->
                                            </div><!-- End .col-md-8 -->

                                            <div class="col-md-4">
                                                <div class="banner banner-overlay">
                                                    <a href="{{ route('shop.view' , 'sale') }}" class="banner banner-menu">
                                                        <img src="{{ asset('frontend/assets/images/menu/banner-1.jpg')}}" alt="Banner">

                                                        <div class="banner-content banner-content-top">
                                                            <div class="banner-title text-white">Last <br>Chance<br><span><strong>Sale</strong></span></div><!-- End .banner-title -->
                                                        </div><!-- End .banner-content -->
                                                    </a>
                                                </div><!-- End .banner banner-overlay -->
                                            </div><!-- End .col-md-4 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .megamenu megamenu-md -->
                                </li>
                                <li>
                                    <a href="{{ route('product.view') }}" class="sf-with-ul">Product</a>


                                    <div class="megamenu megamenu-md">
                                        <div class="row no-gutters">
                                            <div class="col-md-8">
                                                <div class="menu-col">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="menu-title">New Arrivals</div><!-- End .menu-title -->
                                                          <ul>
                                                            @foreach($new as $item)
                                                             <li><a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">{{ $item->name  }}</a></li>                                                       
                                                            @endforeach
                                                             <a href="{{ route('shop.view' , 'new') }}">view all</a>
                                                        </ul>
                                                                       
                                                        </div><!-- End .col-md-6 -->

                                                        <div class="col-md-4">
                                                          <div class="menu-title">Featured</div><!-- End .menu-title -->
                                                                 <ul>
                                                                        @foreach($featured as $item)
                                                                        <li><a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">{{ $item->name  }}</a></li>                                                       
                                                                        @endforeach
                                                                        <a href="{{ route('shop.view' , 'featured') }}">view all</a>
                                                                </ul>                                                            
                                                        </div>
                                                        <div class="col-md-4">
                                                          <div class="menu-title">Sale</div><!-- End .menu-title -->
                                                    <ul>
                                                        @foreach($sale as $item)
                                                        <li><a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">{{ $item->name  }}</a></li>                                                       
                                                        @endforeach
                                                        <a href="{{ route('shop.view' , 'sale') }}">view all</a>
                                                </ul>

                                                            
                                                        </div>
                                                    </div><!-- End .row -->
                                                </div><!-- End .menu-col -->
                                            </div><!-- End .col-md-8 -->

                                            <div class="col-md-4 " >
                                                <div class="banner banner-overlay">
                                                    <a href="{{ route('shop') }}" class="banner banner-menu bg-white">
                                                        
                                                            <img src="{{ asset('frontend/assets/images/menu/banner-2.jpg')}}" alt="Banner">
                                                        
                                                        <div class="banner-content banner-content-top">
                                                            <div class="banner-title text-white">Last <br>Chance<br><span><strong>Sale</strong></span></div><!-- End .banner-title -->
                                                        </div><!-- End .banner-content -->
                                                    </a>
                                                </div><!-- End .banner banner-overlay -->
                                            </div><!-- End .col-md-4 -->
                                        </div><!-- End .row -->
                                    </div><!-- End .megamenu megamenu-md -->



                                </li>


                                 <li>
                                    <a href="{{ route('categories.view') }}" class="sf-with-ul">Categories</a>

                                    <ul>
                                        @foreach($categories as $item)
                                        <li>
                                            <a href="{{ route('shop.category', [$item->category_slug , $item->id ]) }}" class="sf-with-ul">{{ $item->category_name }}</a>
  
                                            @if( $item->subcategories)                                            
                                            <ul>
                                                @foreach( $item->subcategories as $itemInner)
                                                <li><a href="{{ route('shop.subcategory', [$itemInner->subcategory_slug , $itemInner->id ]) }}">{{ $itemInner->subcategory_name }}</a></li>                                                
                                                @endforeach
                                            </ul>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                </li>


                                <li>
                                    <a href="{{ route('blog') }}" style="padding-left:3rem; padding-right:1rem">Blog</a>                                                                                                    
                                </li>

                                <li>
                                    <a href="{{ route('testimonials') }}" style="padding-left:3rem; padding-right:1rem">Testimonials</a>                                                                                                    
                                </li>


                                  <li>
                                    <a href="{{ route('about.us')}}" style="padding-left:3rem; padding-right:1rem">About Us</a>
                                </li>
                                  <li>
                                    <a href="{{ route('contact.us')}}" style="padding-left:3rem; padding-right:1rem">Contact Us</a>
                                </li>
                                  <li>
                                    <a href="{{ route('faq')}}" style="padding-left:3rem; padding-right:1rem">FAQ</a>
                                </li>







                              
                             
                            </ul><!-- End .menu -->
                        </nav><!-- End .main-nav -->
                    </div><!-- End .header-left -->

                    <div class="header-right">
                        <div class="header-search">
                            	<a href="#"  onclick="openSearch()" class="search-toggle" role="button" title="Search"><i class="icon-search"></i></a>
	                    </div><!-- End .header-search -->



                        <!-- <div class="header-search header-search-extended header-search-visible">
                            <a href="#" class="search-toggle" role="button"><i class="icon-search"></i></a>
                            <form action="#" method="get">
                                <div class="header-search-wrapper search-wrapper-wide">
                                    <label for="q" class="sr-only">Search</label>
                                    <input type="search" class="form-control" name="q" id="q" placeholder="Search product ..." required>
                                    <button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
                                </div>
                            </form>
                        </div> -->

                           <a href="{{  route('wishlist.view') }}" class="pl-4 wishlist-vishwa" >
                                <i class="bi bi-heart" style="font-size:20px; color:black;"></i>
                            </a>
                        
                        <div class="dropdown cart-dropdown pl-4">



                            <a href="{{  route('cart.view') }}" id="cart-icon" class="dropdown-toggle" >
                                <i class="icon-shopping-cart"></i>
                                
                                   <span class="cart-count d-none"></span>
                                
                            </a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="dropdown-cart-products " id="cart-mini">
                                       	<!-- <-------------------------LOader------------------------  -->
                    <div id="product-loader" class="text-center my-4 d-none">
                        <div class="spinner-border text-dark" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>


                                    
                                </div><!-- End .cart-product -->

                                <div class="dropdown-cart-total">
                                    <span>Total</span>

                                    <span class="cart-total-price">$0</span>
                                </div><!-- End .dropdown-cart-total -->

                                <div class="dropdown-cart-action">
                                    <a href="{{ route('cart.view')}}" class="btn btn-primary">View Cart</a>
                                    <a href="{{ route('checkout')}}" class="btn btn-outline-primary-2"><span>Checkout</span><i class="icon-long-arrow-right"></i></a>
                                </div><!-- End .dropdown-cart-total -->
                            </div><!-- End .dropdown-menu -->
                        </div><!-- End .cart-dropdown -->
                    </div><!-- End .header-right -->
                </div><!-- End .container-fluid -->
            </div><!-- End .header-middle -->

<!-- <-------------------------seach -----------------------  -->
                <div id="myOverlay" class="overlay" style="z-index:20;">
               <div class="overlay-content">
                    <div class="over-over-above">
                        <form action="{{ route('search')}}" method="GET">
                        
                          <button type="submit"><i class="bi bi-search"></i></button>
                          <input type="text" class="viswa_best searchInput" id="search" placeholder="What are you looking for ?" name="q" >
                          <span class="closebtn" onclick="closeSearch()" title="Close Overlay">×</span>
                        </form>
                    </div>
                    <div class="over-over-see">
                      <div id="inner-div" class="row pt-2">



                      </div> 
                    </div>
                </div>     



        </header><!-- End .header -->


