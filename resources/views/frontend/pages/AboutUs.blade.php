@extends('frontend.main_master')
@section('user')
 <div class="page-wrapper">
   <main class="main">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About us</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->
            <div class="container">
	        	<div class="page-header page-header-big text-center"
     style="background-image: url('{{ !empty($banner_aboutus->image) 
        ? asset($banner_aboutus->image) 
        : asset('upload/no_image.jpg') }}');">

        			<h1 class="page-title text-white">About us<span class="text-white">Who we are</span></h1>
	        	</div><!-- End .page-header -->
            </div><!-- End .container -->

            <div class="page-content pb-0 px-1 px-md-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 mb-3 mb-lg-0">
                            <h2 class="title">{{ $our_vision->title }}</h2><!-- End .title -->
                            <p>{!! $our_vision->content !!}</p>
                        </div><!-- End .col-lg-6 -->
                        
                        <div class="col-lg-6">
                            <h2 class="title">{{ $our_mission->title }}</h2><!-- End .title -->
                            <p>{!! $our_mission->content !!}</p>
                        </div><!-- End .col-lg-6 -->
                    </div><!-- End .row -->

                    <div class="mb-5"></div><!-- End .mb-4 -->
                </div><!-- End .container -->

                <div class="bg-light-2 pt-6 pb-5 mb-6 mb-lg-8">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5 mb-3 mb-lg-0">
                                <h2 class="title">{{ $who_we_are->title }}</h2><!-- End .title -->
                                <p class="lead text-primary mb-3">{{ $who_we_are->subtitle }}</p><!-- End .lead text-primary -->
                                <p class="mb-2">{!! $who_we_are->content !!}</p>

                                <a href="{{ $who_we_are->link }}" class="btn btn-sm btn-minwidth btn-outline-primary-2">
                                    <span>VIEW OUR NEWS</span>
                                    <i class="icon-long-arrow-right"></i>
                                </a>
                            </div><!-- End .col-lg-5 -->

                            <div class="col-lg-6 offset-lg-1">
                                <div class="about-images">
                                    <img src="{{ !empty($who_we_are->image) ? asset($who_we_are->image) : url('upload/no_image.jpg')  }}" alt="" class="about-img-front">
                                    <img src="{{ asset('frontend/assets/images/about/img-2.jpg') }}" alt="" class="about-img-back">
                                </div><!-- End .about-images -->
                            </div><!-- End .col-lg-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .container -->
                </div><!-- End .bg-light-2 pt-6 pb-6 -->

                <div class="container">
                  <div class="row">
                            <div class="col-lg-5 mb-3 mb-lg-0">
                                <h2 class="title">{{ $our_owner->title }}</h2><!-- End .title -->
                                <p class="lead text-primary mb-3">{{ $our_owner->subtitle }}</p><!-- End .lead text-primary -->
                                <p class="mb-2">{!! $our_owner->content !!}</p>

                              
                            </div><!-- End .col-lg-5 -->

                            <div class="col-lg-6 offset-lg-1">
                                <div class="about-images">
                                    <img src="{{ !empty($our_owner->image) ? asset($our_owner->image) : url('upload/no_image.jpg')  }}" alt="" class="about-img-front" style="border-radius:0% 100% 82% 100% / 78% 89% 0% 100% ">
                              
                                </div><!-- End .about-images -->
                            </div><!-- End .col-lg-6 -->
                        </div><!-- End .row -->
                    <hr class="mt-4 mb-6">

                    <h2 class="title text-center mb-4">Meet Our Team</h2><!-- End .title text-center mb-2 -->

                    <div class="row">
                        <div class="col-md-4">
                            <div class="member member-anim text-center">
                                <figure class="member-media">
                                    <img src="{{ !empty($our_team_one->image) ? asset($our_team_one->image) : url('upload/no_image.jpg')  }}" alt="member photo">

                                    <figcaption class="member-overlay">
                                        <div class="member-overlay-content">
                                            <h3 class="member-title">{{$our_team_one->title }}<span>{{$our_team_one->subtitle }}</span></h3><!-- End .member-title -->
                                            <p>{!! $our_team_one->content ?? '' !!}</p>                                          
                                        </div><!-- End .member-overlay-content -->
                                    </figcaption><!-- End .member-overlay -->
                                </figure><!-- End .member-media -->
                                <div class="member-content">
                                            <h3 class="member-title">{{$our_team_one->title }}<span>{{$our_team_one->subtitle }}</span></h3><!-- End .member-title -->
                                </div><!-- End .member-content -->
                            </div><!-- End .member -->
                        </div><!-- End .col-md-4 -->
                        <div class="col-md-4">
                            <div class="member member-anim text-center">
                                <figure class="member-media">
                                    <img src="{{ !empty($our_team_two->image) ? asset($our_team_two->image) : url('upload/no_image.jpg')  }}" alt="member photo">

                                    <figcaption class="member-overlay">
                                        <div class="member-overlay-content">
                                            <h3 class="member-title">{{$our_team_two->title }}<span>{{$our_team_two->subtitle }}</span></h3><!-- End .member-title -->
                                            <p>{!! $our_team_two->content ?? '' !!}</p>                                          
                                        </div><!-- End .member-overlay-content -->
                                    </figcaption><!-- End .member-overlay -->
                                </figure><!-- End .member-media -->
                                <div class="member-content">
                                            <h3 class="member-title">{{$our_team_two->title }}<span>{{$our_team_two->subtitle }}</span></h3><!-- End .member-title -->
                                </div><!-- End .member-content -->
                            </div><!-- End .member -->
                        </div><!-- End .col-md-4 -->
                        <div class="col-md-4">
                            <div class="member member-anim text-center">
                                <figure class="member-media">
                                    <img src="{{ !empty($our_team_three->image) ? asset($our_team_three->image) : url('upload/no_image.jpg')  }}" alt="member photo">

                                    <figcaption class="member-overlay">
                                        <div class="member-overlay-content">
                                            <h3 class="member-title">{{$our_team_three->title }}<span>{{$our_team_three->subtitle }}</span></h3><!-- End .member-title -->
                                            <p>{!! $our_team_three->content ?? '' !!}</p>                                          
                                        </div><!-- End .member-overlay-content -->
                                    </figcaption><!-- End .member-overlay -->
                                </figure><!-- End .member-media -->
                                <div class="member-content">
                                            <h3 class="member-title">{{$our_team_three->title }}<span>{{$our_team_three->subtitle }}</span></h3><!-- End .member-title -->
                                </div><!-- End .member-content -->
                            </div><!-- End .member -->
                        </div><!-- End .col-md-4 -->

                    </div><!-- End .row -->
                </div><!-- End .container -->

                <div class="mb-2"></div><!-- End .mb-2 -->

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
            </div><!-- End .page-content -->
        </main><!-- End .main -->
</div>
@endsection