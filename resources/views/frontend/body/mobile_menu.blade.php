 <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close"><i class="icon-close"></i></span>

            
            <nav class="mobile-nav">
                <ul class="mobile-menu">
                    <li class="active">
                        <a href="{{ route('index') }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('shop') }}">Shop</a>
                        <ul>
                             @foreach($categories as $item)
                            <li>
                                <a href="{{ route('shop.category', [$item->category_slug , $item->id ]) }}">{{ $item->category_name }}</a>

                                    
                                            <ul>
                                              @foreach($item->subcategories as $itemInner)
                                                <li><a href="{{ route('shop.subcategory', [$itemInner->subcategory_slug , $itemInner->id ]) }}">{{ $itemInner->subcategory_name }}</a></li>                                                
                                                @endforeach
                                            </ul>
                                    
                            </li>
                            @endforeach
                          
                            <li>
                                <a >shop pages</a>                                    
                                     <ul>                                             
                                        <li><a href="{{route('cart.view')}}">Cart</a></li>
                                        <li><a href="{{route('checkout')}}">Checkout</a></li>
                                        <li><a href="{{route('dashboard')}}">My account</a></li>
                                        <li><a href="{{route('wishlist.view' )}}">Wishlist</a></li>
                                    </ul>                                    
                            </li>
                            
                            <li>
                                <a >Shop with sidebar</a>                                    
                                     <ul>                                             
                                            <li><a href="{{route('shop.view' , 'featured' )}}">Featured</a></li>
                                            <li><a href="{{route('shop.view' , 'new' )}}">New Arrival</a></li>
                                            <li><a href="{{route('shop.view' , 'sale' )}}">SALE</a></li>
                                            <li><a href="{{route('shop.view' , 'limitded_edition' )}}">Limited Edition</a></li>
                                    </ul>                                    
                            </li>
                            


                           
                        </ul>                            
                    </li>
                    <li>
                        <a href="{{route('product.view' )}}" class="sf-with-ul">Product</a>
                        <ul>                             
                            <li>
                                <a href="{{ route('product.view')  }}">New Arrivals</a>                                    
                                            <ul>
                                              @foreach($new as $item)
                                                <li><a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">{{ $item->name  }}</a></li>                                                
                                                @endforeach
                                            </ul>                                    
                            </li>                

                            <li>
                                <a href="{{ route('product.view')  }}">Featured</a>                                    
                                            <ul>
                                              @foreach($featured as $item)
                                                <li><a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">{{ $item->name  }}</a></li>                                                
                                                @endforeach
                                            </ul>                                    
                            </li>                
                            <li>
                                <a href="{{ route('product.view')  }}">Sale</a>                                    
                                            <ul>
                                              @foreach($sale as $item)
                                                <li><a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">{{ $item->name  }}</a></li>                                                
                                                @endforeach
                                            </ul>                                    
                            </li>                

                        </ul>
                    </li>


                    <li>
                        <a href="{{ route('categories.view') }}">Categories</a>
                        <ul>
                            @foreach($categories as $item)  
                            <li>
                                <a href="{{ route('shop.category', [$item->category_slug , $item->id ]) }}">{{ $item->category_name }}</a>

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
                        <a href="{{ route('blog') }}">Blog</a>

                        <ul>
                            <li><a href="{{ route('custom.blog' , 'popular' ) }}">Popular</a></li>
                            <li><a href="{{ route('custom.blog' , 'featured' ) }}">Featured</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('testimonials') }}">Testimonials</a>                                                                                                    
                    </li>


                <li>
                    <a href="{{ route('about.us')}}" >About Us</a>
                </li>
                    <li>
                    <a href="{{ route('contact.us')}}" >Contact Us</a>
                </li>
                <li>
                    <a href="{{ route('faq')}}">FAQ</a>
                </li>
                </ul>
            </nav><!-- End .mobile-nav -->

            <div class="social-icons">
                @if(isset($data->facebook_link))
                  <a href="{{ $data->facebook_link }}" class="social-icon" target="_blank" title="Facebook"><i class="icon-facebook-f"></i></a>
                @endif
                @if(isset($data->instagram_link))                
                <a href="{{ $data->instagram_link }}" class="social-icon" target="_blank" title="Instagram"><i class="icon-instagram"></i></a>
                @endif
                @if(isset($data->other_link))
                <a href="{{ $data->other_link }}" class="social-icon" target="_blank" title="Twitter"><i class="icon-pinterest-p"></i></a>
                @endif
                @if(isset($data->youtube_link))
                <a href="{{ $data->youtube_link }}" class="social-icon" target="_blank" title="Youtube"><i class="icon-youtube"></i></a>
                @endif
            </div><!-- End .social-icons -->
        </div><!-- End .mobile-menu-wrapper -->
    </div><!-- End .mobile-menu-container -->
