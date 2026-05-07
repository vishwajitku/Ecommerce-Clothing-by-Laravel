@extends('frontend.main_master')
@section('user')

   <main class="main ">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>                        
                        <li class="breadcrumb-item active" aria-current="page">Contact us</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->
            <div class="container">
	        	<div class="page-header page-header-big text-center" style="background-image: url('{{ !empty($banner_for_contact->image) ? asset($banner_for_contact->image) : url('upload/no_image.jpg')  }}')">
        			<h1 class="page-title text-white">Contact us<span class="text-white">keep in touch with us</span></h1>
	        	</div><!-- End .page-header -->
            </div><!-- End .container -->

            <div class="page-content pb-0 px-1 px-md-4">
                <div class="container">
                	<div class="row">
                		<div class="col-lg-6 mb-2 mb-lg-0">
                			<h2 class="title mb-1">Contact Information</h2><!-- End .title mb-2 -->
                			<p class="mb-3">When you help others feel important, you help yourself feel important too.</p>
                			<div class="row">
                				<div class="col-sm-7">
                					<div class="contact-info">
                						<h3>The Office</h3>

                						<ul class="contact-list">
                							<li>
                								<i class="icon-map-marker"></i>
	                							{{ $our_address->title }}
	                						</li>
                							<li>
                								<i class="icon-phone"></i>
                								<a href="tel:{{ $our_phone->title }}">{{ $our_phone->title }}</a>
                							</li>
                							<li>
                								<i class="icon-envelope"></i>
                								<a href="mailto:{{ $our_email->title }}">{{ $our_email->title }}</a>
                							</li>
                						</ul><!-- End .contact-list -->
                					</div><!-- End .contact-info -->
                				</div><!-- End .col-sm-7 -->

                				<div class="col-sm-5">
                					<div class="contact-info">
                						<h3>The Office</h3>

                						<ul class="contact-list">
                							<li>
                								<i class="icon-clock-o"></i>
	                							{!! $our_timing->title !!}
	                						</li>
                							
                						</ul><!-- End .contact-list -->
                					</div><!-- End .contact-info -->
                				</div><!-- End .col-sm-5 -->
                			</div><!-- End .row -->
                		</div><!-- End .col-lg-6 -->
                		<div class="col-lg-6">
                			<h2 class="title mb-1">Got Any Questions?</h2><!-- End .title mb-2 -->
                			<p class="mb-2">Use the form below to get in touch with the sales team</p>

							@php
                                  $user = auth()->user();
							@endphp
                			<form action="{{ route('contact.message.store') }}"  method="post" class="contact-form mb-3">
								@csrf
                				<div class="row">
                					<div class="col-sm-12">
                                        <label for="cname" class="sr-only">Name</label>
                						<input type="text" value="{{ $user->name  ?? '' }}"  name="name" class="form-control" id="cname" placeholder="Name *" required>
                					</div><!-- End .col-sm-6 -->

                				</div><!-- End .row -->

                				<div class="row">
                					<div class="col-sm-6">
                                        <label for="cphone" class="sr-only">Phone</label>
                						<input type="tel" value="{{ $user->phone ?? '' }}" name="phone" class="form-control" id="cphone" placeholder="Phone">
                					</div><!-- End .col-sm-6 -->

									
									<div class="col-sm-6">
                                        <label for="cemail" class="sr-only">Email</label>
                						<input type="email" value="{{ $user->email ?? '' }}" name="email" class="form-control" id="cemail" placeholder="Email *" required>
                					</div><!-- End .col-sm-6 -->

                				</div><!-- End .row -->

                                <label for="cmessage" class="sr-only">Message</label>
                				<textarea class="form-control" name="message" cols="30" rows="4" id="cmessage" required placeholder="Message *"></textarea>

                				<button type="submit" class="btn btn-outline-primary-2 btn-minwidth-sm">
                					<span>SUBMIT</span>
            						<i class="icon-long-arrow-right"></i>
                				</button>
                			</form><!-- End .contact-form -->
                		</div><!-- End .col-lg-6 -->
                	</div><!-- End .row -->

                	<hr class="mt-4 mb-5">

                	<div class="stores mb-4 mb-lg-5">
	                	<h2 class="title text-center mb-3">Our Stores</h2><!-- End .title text-center mb-2 -->

	                	<div class="row">
	                		<div class="col-lg-6">
	                			<div class="store">
	                				<div class="row">
	                					<div class="col-sm-5 col-xl-6">
	                						<figure class="store-media mb-2 mb-lg-0 d-flex justify-content-center">
	                							<img src="{{ !empty($our_store_one->image) ? asset($our_store_one->image) : url('upload/no_image.jpg')  }}" alt="image">
	                						</figure><!-- End .store-media -->
	                					</div><!-- End .col-xl-6 -->
	                					<div class="col-sm-7 col-xl-6">
	                						<div class="store-content">
	                							<h3 class="store-title">{{ $our_store_one->title }}</h3><!-- End .store-title -->
	                							<address>{!! $our_store_one->content !!}</address>
	                							

	                							
                								<a href="{{ $our_store_one->link }}" class="btn btn-link" target="_blank"><span>View Map</span><i class="icon-long-arrow-right"></i></a>
	                						</div><!-- End .store-content -->
	                					</div><!-- End .col-xl-6 -->
	                				</div><!-- End .row -->
	                			</div><!-- End .store -->
	                		</div><!-- End .col-lg-6 -->

	                		<div class="col-lg-6">
	                			<div class="store">
	                				<div class="row">
	                					<div class="col-sm-5 col-xl-6">
	                						<figure class="store-media mb-2 mb-lg-0 d-flex justify-content-center">
	                							<img src="{{ !empty($our_store_two->image) ? asset($our_store_two->image) : url('upload/no_image.jpg')  }}" alt="image">
	                						</figure><!-- End .store-media -->
	                					</div><!-- End .col-xl-6 -->

	                					<div class="col-sm-7 col-xl-6">
	                						<div class="store-content">
	                							<h3 class="store-title">{{ $our_store_two->title }}</h3><!-- End .store-title -->
	                							<address>{!! $our_store_two->content !!}</address>
	                							
                								<a href="{{ $our_store_two->link }}" class="btn btn-link" target="_blank"><span>View Map</span><i class="icon-long-arrow-right"></i></a>
	                						</div><!-- End .store-content -->
	                					</div><!-- End .col-xl-6 -->
	                				</div><!-- End .row -->
	                			</div><!-- End .store -->
	                		</div><!-- End .col-lg-6 -->
	                	</div><!-- End .row -->
                	</div><!-- End .stores -->
                </div><!-- End .container -->
            	
				</div><!-- End #map -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->
<div id="map">
@php
    $map = trim(strip_tags($our_map->content ?? ''));
@endphp
				<iframe src="{{ $map }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>


@endsection