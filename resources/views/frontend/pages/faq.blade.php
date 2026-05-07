@extends('frontend.main_master')
@section('user')

   <main class="main">
        	<div class="page-header text-center" style="background-image: url({{asset('frontend/assets/images/backgrounds/cta/bg-7.jpg')}});">
        		<div class="container">
        			<h1 class="page-title text-white">F.A.Q<span>Pages</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav px-1 px-md-4">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">FAQ</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
                <div class="container">
                    @php $i = 1; @endphp

                    @foreach($faqs as $key => $item)
                	<h2 class="title text-center mb-3">{{ $key}}</h2><!-- End .title -->
        			<div class="accordion accordion-rounded" id="accordion-{{ $i}}">
					    
                         @foreach($item as $inneritem)
					    <div class="card card-box card-sm bg-light">
					        <div class="card-header" id="heading-{{$inneritem->id}}">
					            <h2 class="card-title">
					                <a class="collapsed" role="button" data-toggle="collapse" href="#collapse-{{$inneritem->id}}" aria-expanded="false" aria-controls="collapse-{{$inneritem->id}}">
					                    {{ $inneritem->question }}
					                </a>
					            </h2>
					        </div><!-- End .card-header -->
					        <div id="collapse-{{$inneritem->id}}" class="collapse" aria-labelledby="heading-{{$inneritem->id}}" data-parent="#accordion-{{ $i }}">
					            <div class="card-body">
					                {!! $inneritem->answer !!}
					            </div><!-- End .card-body -->
					        </div><!-- End .collapse -->
					    </div><!-- End .card -->
                        @endforeach					    
					</div><!-- End .accordion -->
                       @php $i++; @endphp 
                    @endforeach

                
                </div><!-- End .container -->
            </div><!-- End .page-content -->

            <div class="cta cta-display bg-image pt-4 pb-4" style="background-image: url({{asset('frontend/assets/images/backgrounds/cta/bg-7.jpg')}});">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-10 col-lg-9 col-xl-7">
                            <div class="row no-gutters flex-column flex-sm-row align-items-sm-center">
                                <div class="col">
                                    <h3 class="cta-title text-white">If You Have More Questions</h3><!-- End .cta-title -->
                                    <p class="cta-desc text-white">if you have queries feel free to ask</p><!-- End .cta-desc -->
                                </div><!-- End .col -->

                                <div class="col-auto">
                                    <a href="{{ route('contact.us')}}" class="btn btn-outline-white"><span>CONTACT US</span><i class="icon-long-arrow-right"></i></a>
                                </div><!-- End .col-auto -->
                            </div><!-- End .row no-gutters -->
                        </div><!-- End .col-md-10 col-lg-9 -->
                    </div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .cta -->
        </main><!-- End .main -->




@endsection