@extends('frontend.main_master')
@section('user')

        <main class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="banner banner-big banner-overlay">
                            <a href="#">
                                <img src="{{ isset($banners[0]->image) ?  asset($banners[0]->image) :  url('/upload/no_image.jpg')  }}" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-center">
                                <h3 class="banner-subtitle text-white"><a href="{{ $banners[0]->link ?? '' }}">{{ $banners[0]->subtitle ?? ''}}</a></h3><!-- End .banner-subtitle -->
                                <h2 class="banner-title text-white"><a href="{{ $banners[0]->link ?? ''}}">{{ $banners[0]->title ?? ''}}</a></h2><!-- End .banner-title -->
                                <a href="{{ $banners[0]->link ?? ''}}" class="btn underline"><span>Discover Now</span></a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-lg-6 -->

                    <div class="col-lg-6">
                        <div class="banner banner-big banner-overlay">
                            <a href="#">
                                <img src="{{ isset($banners[1]->image) ?  asset($banners[1]->image) :  url('/upload/no_image.jpg')  }}" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-center">
                                <h3 class="banner-subtitle text-white"><a href="{{ $banners[1]->link ?? '' }}">{{ $banners[1]->subtitle ?? '' }}</a></h3><!-- End .banner-subtitle -->
                                <h2 class="banner-title text-white"><a href="{{ $banners[1]->link ?? '' }}">{{ $banners[1]->title ?? '' }}</a></h2><!-- End .banner-title -->
                                <a href="{{ $banners[1]->link ?? ''}}" class="btn underline"><span>Discover Now</span></a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-lg-6 -->
                </div><!-- End .row -->

                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-4">
                        <div class="banner banner-overlay text-white">
                            <a href="#">
                                <img src="{{ isset($banners[2]->image) ?  asset($banners[2]->image) :  url('/upload/no_image.jpg')  }}" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-right">
                                <h4 class="banner-subtitle"><a href="{{ $banners[2]->link ?? ''}}">{{ $banners[2]->subtitle  ?? ''}}</a></h4><!-- End .banner-subtitle -->
                                <h3 class="banner-title" style="max-width:200px;"><a href="{{ $banners[2]->link ?? '' }}">{{ $banners[2]->title ?? ''}}</h3><!-- End .banner-title -->
                                <a href="{{ $banners[2]->link ?? '' }}" class="btn underline btn-outline-white-3 banner-link">Shop Now</a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="banner banner-overlay color-grey">
                            <a href="#">
                                <img src="{{ isset($banners[3]->image) ?  asset($banners[3]->image) :  url('/upload/no_image.jpg')  }}" alt="Banner">
                            </a>

                            <div class="banner-content">
                                <h4 class="banner-subtitle"><a href="{{ $banners[3]->link ?? ''}}">{{ $banners[3]->subtitle ?? ''}}</a></h4><!-- End .banner-subtitle -->
                                <h3 class="banner-title" style="max-width:200px;><a href="{{ $banners[3]->link ?? ''}}">{{ $banners[3]->title ?? ''}}</a></h3><!-- End .banner-title -->
                                <a href="{{ $banners[3]->link ?? ''}}" class="btn underline banner-link">Shop Now</a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-lg-4 -->

                    <div class="col-md-6 col-lg-4">
                        <div class="banner banner-overlay text-white">
                            <a href="#">
                                <img src="{{ isset($banners[4]->image) ?  asset($banners[4]->image) :  url('/upload/no_image.jpg')  }}" alt="Banner">
                            </a>

                            <div class="banner-content banner-content-right mr">
                                <h4 class="banner-subtitle"><a href="{{ $banners[4]->link ?? ''}}">{{ $banners[4]->subtitle ?? ''}}</a></h4><!-- End .banner-subtitle -->
                                <h3 class="banner-title" style="max-width:200px;><a href="{{ $banners[4]->link ?? ''}}">{{ $banners[4]->title ?? ''}}</a></h3><!-- End .banner-title -->
                                <a href="{{ $banners[4]->link ?? ''}}" class="btn underline btn-outline-white-3 banner-link">Shop Now</a>
                            </div><!-- End .banner-content -->
                        </div><!-- End .banner -->
                    </div><!-- End .col-lg-4 -->
                </div><!-- End .row -->
            </div><!-- End .container-fluid -->

            <div class="icon-boxes-container bg-transparent">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-12 icon-boxes">
                            <div class="col-sm-6 col-lg-4">
                                <div class="icon-box icon-box-side">
                                    <span class="icon-box-icon">
                                        <i class="icon-truck"></i>
                                    </span>

                                    <div class="icon-box-content">
                                        <h3 class="icon-box-title">Payment & Delivery</h3><!-- End .icon-box-title -->
                                        <p>Free shipping for orders over $50</p>
                                    </div><!-- End .icon-box-content -->
                                </div><!-- End .icon-box -->
                            </div><!-- End .col-sm-6 col-lg-4 -->
                            
                            <div class="col-sm-6 col-lg-4">
                                <div class="icon-box icon-box-side">
                                    <span class="icon-box-icon">
                                        <i class="icon-rotate-left"></i>
                                    </span>

                                    <div class="icon-box-content">
                                        <h3 class="icon-box-title">Return & Refund</h3><!-- End .icon-box-title -->
                                        <p>Free 100% money back guarantee</p>
                                    </div><!-- End .icon-box-content -->
                                </div><!-- End .icon-box -->
                            </div><!-- End .col-sm-6 col-lg-4 -->

                            <div class="col-sm-6 col-lg-4">
                                <div class="icon-box icon-box-side">
                                    <span class="icon-box-icon">
                                        <i class="icon-headphones"></i>
                                    </span>

                                    <div class="icon-box-content">
                                        <h3 class="icon-box-title">Quality Support</h3><!-- End .icon-box-title -->
                                        <p>Alway online feedback 24/7</p>
                                    </div><!-- End .icon-box-content -->
                                </div><!-- End .icon-box -->
                            </div><!-- End .col-sm-6 col-lg-4 -->
                        </div>
                    </div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .icon-boxes-container -->

            <div class="bg-light-2 pt-6 pb-6 featured">
           
                <div class="container-fluid">
                    <div class="heading heading-center mb-3">
                        <h2 class="title">FEATURED PRODUCTS</h2><!-- End .title -->

                        <ul class="nav nav-pills justify-content-center" role="tablist">
                @foreach($featuredByCategory as $key => $items)          
                            <li class="nav-item ">
                                <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="featured-{{$key}}-link" data-toggle="tab" href="#featured-{{$key }}-tab" role="tab" aria-controls="featured-{{$key }}-tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}"> {{ $items->first()->category->category_name }}</a>
                            </li>
                @endforeach            
                        </ul>
                    </div><!-- End .heading -->
                  
                    <div class="tab-content tab-content-carousel">
                    @foreach($featuredByCategory as $key => $items)    
                        <div class="tab-pane p-0 fade {{ $loop->first ? 'show active' : '' }}" id="featured-{{$key }}-tab" role="tabpanel" aria-labelledby="featured-{{$key}}-link">
                            
                            <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl" 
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
                                            "nav": true
                                        }
                                    }
                                }'>
                                
                                   @foreach($items as $item)
                                      @include('frontend.partials.product-index' , ['item' => $item])                                  
                                   @endforeach
                              
                            </div><!-- End .owl-carousel -->
                         </div><!-- .End .tab-pane -->
                     @endforeach  
                    </div><!-- End .tab-content -->
                 
                </div><!-- End .container-fluid -->
            
            </div><!-- End .bg-light-2 pt-4 pb-4 -->

            <div class="mb-6"></div><!-- End .mb-6 -->

            <div class="container-fluid">
                <div class="heading heading-center mb-3">
                    <h2 class="title">NEW ARRIVALS</h2><!-- End .title -->

                    <ul class="nav nav-pills justify-content-center" role="tablist">
                        @foreach($newArrivalByCategory as $key => $items)
                        <li class="nav-item">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="new-{{$key}}-link" data-toggle="tab" href="#new-{{$key}}-tab" role="tab" aria-controls="new-{{$key}}-tab" aria-selected="true">{{ $items->first()->category->category_name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div><!-- End .heading -->

                <div class="tab-content">
                    @foreach($newArrivalByCategory as $key => $items)    
                    <div class="tab-pane p-0 fade {{ $loop->first ? 'active show' : '' }}" id="new-{{$key}}-tab" role="tabpanel" aria-labelledby="new-{{$key}}-link">
                        <div class="products">
                            <div class="row justify-content-center">
                               @foreach($items as $item)
                                <div class="col-6 col-md-4 col-lg-3 col-xl-5col">
                                      @include('frontend.partials.product-index' , ['item' => $item])                                  
                                </div><!-- End .col-sm-6 col-md-4 col-lg-3 -->
                               @endforeach
                            </div><!-- End .row -->
                        </div><!-- End .products -->
                    </div><!-- .End .tab-pane -->                    
                    @endforeach
                </div><!-- End .tab-content -->

                <div class="more-container text-center mt-2">
                    <a href="{{ route('shop') }}" class="btn btn-outline-dark-3 btn-more"><span>Load more</span><i class="icon-long-arrow-right"></i></a>
                </div><!-- End .more-container -->

                <hr class="mt-0 mb-6">
                
                <div class="blog-posts mb-4">
                    <h2 class="title text-center mb-3">From Our Blog</h2><!-- End .title text-center -->

                    <div class="owl-carousel owl-simple mb-2" data-toggle="owl" 
                        data-owl-options='{
                            "nav": false, 
                            "dots": true,
                            "items": 3,
                            "margin": 20,
                            "loop": false,
                            "responsive": {
                                "0": {
                                    "items":1
                                },
                                "520": {
                                    "items":2
                                },
                                "768": {
                                    "items":3
                                },
                                "992": {
                                    "items":4
                                },
                                "1200": {
                                    "items":4                               
                                }

                            }
                        }'>
                        @foreach($posts as $item)
                        <article class="entry">
                            <figure class="entry-media">
                                <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">
                                    <img src="{{ isset($item->thumbnail) ? asset($item->thumbnail) : asset('upload/no_image.jpg')  }}" alt="image desc">
                                </a>
                            </figure><!-- End .entry-media -->

                            <div class="entry-body text-center">
                                <div class="entry-meta">
                                     {{ $item->comments_count }} Comments
                                </div><!-- End .entry-meta -->

                                <h3 class="entry-title">
                                    <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">{{ $item->post_title }}</a>
                                </h3><!-- End .entry-title -->

                                
                                <div class="entry-content">
                                    <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}" class="read-more">Read More</a>
                                </div><!-- End .entry-content -->
                            </div><!-- End .entry-body -->
                        </article><!-- End .entry -->
                        @endforeach
                    </div><!-- End .owl-carousel -->
                </div><!-- End .blog-posts -->
            </div><!-- End .container-fluid -->

           <div class="about-testimonials bg-light-2 pt-6 pb-6">
                    <div class="container">
                        <h2 class="title text-center mb-3">What Customer Say About Us</h2><!-- End .title text-center -->

                        <div class="owl-carousel owl-simple owl-testimonials-photo" data-toggle="owl" 
                            data-owl-options='{
                                "nav": false, 
                                "dots": true,
                                "margin": 20,
                                "loop": false,
                                "responsive": {
                                    "1200": {
                                        "nav": true
                                    }
                                }
                            }'>
                            @foreach($testimonials as $item)
                            <blockquote class="testimonial text-center">
                                <img src="{{ !empty($item->image) ? url($item->image)
                                                : url('upload/no_image.jpg')  }}" alt="user">
                                <p>“{{ $item->content }} ”</p>
                                <cite>
                                    {{ $item->name }}
                                    <span>{{ $item->position }}</span>
                                </cite>
                            </blockquote><!-- End .testimonial -->                  
                            @endforeach
                        </div><!-- End .testimonials-slider owl-carousel -->
                    </div><!-- End .container -->
                </div><!-- End .bg-light-2 pt-5 pb-6 -->
            <div class="brands-border owl-carousel owl-simple" data-toggle="owl" 
                data-owl-options='{
                    "nav": false, 
                    "dots": false,
                    "margin": 0,
                    "loop": false,
                    "responsive": {
                        "0": {
                            "items":2
                        },
                        "420": {
                            "items":3
                        },
                        "600": {
                            "items":4
                        },
                        "900": {
                            "items":5
                        },
                        "1024": {
                            "items":6
                        },
                        "1360": {
                            "items":7
                        }
                    }
                }'>
                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/1.png') }}" alt="Brand Name">
                </a>

                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/2.png') }}" alt="Brand Name">
                </a>

                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/3.png') }}" alt="Brand Name">
                </a>

                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/4.png') }}" alt="Brand Name">
                </a>

                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/5.png') }}" alt="Brand Name">
                </a>

                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/6.png') }}" alt="Brand Name">
                </a>

                <a href="#" class="brand">
                    <img src="{{ asset('frontend/assets/images/brands/7.png') }}" alt="Brand Name">
                </a>
            </div><!-- End .owl-carousel -->
        </main><!-- End .main -->





@endsection