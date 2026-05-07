@extends('frontend.main_master')
@section('user')


    <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            background:#f9f9f9;
        }

        .page-header{
            background:#111;
            color:#fff;            
            text-align:center;
        }

        .page-header h1{
            margin:0;
            font-size:42px;
        }

        .testimonials{
            max-width:1200px;
            margin:60px auto;
            padding:0 20px;
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap:30px;
        }

        .testimonial-card{
            background:#fff;
            padding:30px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .testimonial-card p{
            font-size:16px;
            line-height:1.6;
            color:#555;
        }

        .client{
            display:flex;
            align-items:center;
            margin-top:25px;
        }

        .client img{
            width:60px;
            height:60px;
            border-radius:50%;
            object-fit:cover;
            margin-right:15px;
        }

        .client h4{
            margin:0;
            font-size:16px;
        }

        .client span{
            font-size:14px;
            color:#888;
        }

        .stars{
            color:#f5b50a;
            margin-bottom:15px;
            font-size:18px;
        }
    </style>
<main class="main">
        <div class="page-header text-center"
     style="background-image: url('{{ !empty($testimonial_banner->image)
        ? asset($testimonial_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">

        		<div class="container">

        			<h1 class="page-title text-white">What Our Customers Say<span>Real reviews from real customers</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav px-7">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">FAQ</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->
    <!-- Testimonials Section -->
    <div class="testimonials">

       @foreach($reviews as $item)
        <!-- Testimonial 1 -->
        <div class="testimonial-card">
                                  @if($item->review >  0)
                                                     @for($i=1; $i<=5; $i++)
                                                          @if($i <= $item->review )
                                                             <span class="star filled" style="font-size:2rem; color:#ffa534">★</span>
                                                          @else
                                                             <span class="star-filled" style="font-size:2rem;color:#e9e9e9" >★</span>
                                                          @endif
                                                     @endfor

                                @endif
            <p>
                    {{ $item->content  }}
            </p>
            <div class="client">
              <img src="{{ asset($item->user?->image
                        ? 'upload/user_images/'.$item->user->image
                        : 'upload/human.png') }}" alt="client">


                <div>
                    <h4>{{  $item->user->name  }}</h4>
                    <span>{{ $item->user->role === 'admin' ? 'admin' : 'Customer' }} </span>
                </div>
            </div>
        </div>
      @endforeach  
    </div>


  <div class="mb-2 d-flex justify-content-center">
            {{ $reviews->links('vendor.pagination.custom') }}
      </div>

</main>

@endsection