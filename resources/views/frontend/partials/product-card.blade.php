

<div class="col-6 col-md-4 col-lg-3 col-xl-5col">
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                   

                                            <a href="{{ route('product.details.index' , [$item->id , $item->slug ] ) }}">
                                                <img src="{{ asset($item->thumbnail) }}" alt="Product image" class="product-image">                                                
                                            </a>

                                            <div class="product-action-vertical">
                                               <a  href="#"  data-product-id ="{{$item->id}}" class="btn-product-icon btn-wishlist btn-expandable wishlist_fetch"><span>add to wishlist</span></a>                                                
                                            </div><!-- End .product-action-vertical -->

                                            <div class="product-action">
                                                                                               <a href="#" data-product="{{ $item->id }}"  data-toggle="modal" data-target="#exampleModalCenter" class="btn-product btn-cart add_to_cart_vm"><span>add to cart</span></a>
                                            </div><!-- End .product-action -->
                                        </figure><!-- End .product-media -->

                                        <div class="product-body">
                                            <h3 class="product-title"><a href="product.html">{{ $item->name }}</a></h3><!-- End .product-title -->
                                            <div class="product-price">
                                                @if(isset($item->discount_price))
                                                <span class="new-price">${{ $item->discount_price}}</span>
                                                <span class="old-price">${{ $item->price }}</span>
                                                @else
                                                   <div class="product-price">${{ $item->price }}</div>
                                                @endif
                                            </div><!-- End .product-price -->
                                              <div class="ratings-container">
                                                @if($item->reviews_avg_review !== null)
                                                     @for($i=1; $i<=5; $i++)
                                                          @if($i <= round($item->reviews_avg_review))
                                                             <span class="star filled" style="font-size:2rem; color:#ffa534">★</span>
                                                          @else
                                                             <span class="star-filled" style="font-size:2rem;color:#e9e9e9" >★</span>
                                                          @endif
                                                     @endfor

                                                @else
                                                
                                                @for($i=1; $i<=5; $i++)                                                        
                                                             <span class="star-filled" style="font-size:2rem;color:#e9e9e9" >★</span>                                                        
                                                     @endfor
                                                @endif
                                                <span class="ratings-text">( {{$item->reviews_count }} Reviews )</span>
                                            </div><!-- End .rating-container -->

                                        </div><!-- End .product-body -->
                                    </div><!-- End .product -->
                            </div><!-- End .col-sm-6 col-lg-4 col-xl-3 -->                       








                            