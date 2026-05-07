@extends('frontend.main_master')
@section('user')


<main class="main">
        	<div class="page-header text-center"    style="background-image: url('{{ !empty($blog_banner->image)
        ? asset($blog_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">
        		<div class="container">
        			<h1 class="page-title">
                     @if(isset($author))
                        {{ $author->name }}
                        @else
                        Blog
                     @endif   
                    
                     <span>Blog</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>                        
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-5">
                <div class="container">
                	<div class="row">
                		<div class="col-lg-9">
                            <div class="entry-container max-col-3">
                       @forelse( $posts as $item) 
                                <div class="entry-item col-sm-6 col-md-4">
                                    <article class="entry entry-grid">
                                        <figure class="entry-media">
                                            <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">
                                                <img src="{{ asset($item->thumbnail ?? '') }}" alt="image desc">
                                            </a>
                                        </figure><!-- End .entry-media -->

                                        <div class="entry-body">
                                            <div class="entry-meta">
                                                <span class="entry-author">
                                                    by <a href="{{ route('blog.author', [$item->user->name, $item->user->id]) }}">
                                                        @if($item->user->role === 'admin')
                                                        {{ $item->user->name }}
                                                        @else
                                                         Admin
                                                        @endif 
</a>
                                                </span>
                                                
                                                <span class="meta-separator">|</span>
                                                <a >{{ $item->comments_count }} Comments</a>
                                            </div><!-- End .entry-meta -->

                                            <h2 class="entry-title">
                                                <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">{{ $item->post_title }}</a>
                                            </h2><!-- End .entry-title -->

                                            <div class="entry-cats">
                                                in <a href="{{ route('category.blog' , [ $item->blog->category_name , $item->blog->id] ) }}">{{ $item->blog->category_name}}</a>,                                                
                                            </div><!-- End .entry-cats -->

                                            <div class="entry-content">
                                                <p>{!! Str::limit($item->description, 180, '...')  !!}</p>
                                                <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}" class="read-more">Continue Reading</a>
                                            </div><!-- End .entry-content -->
                                        </div><!-- End .entry-body -->
                                    </article><!-- End .entry -->
                                </div><!-- End .entry-item -->

                                @empty
<div class="text-center py-5">
    <h5 class="text-muted mb-2">No blogs found</h5>
</div>
                               @endforelse

                            </div><!-- End .entry-container -->

           
                           {{ $posts->links('vendor.pagination.custom') }}


                        </div><!-- End .col-lg-9 -->

                        @include('frontend.blog.partials.sidebar' , [
                        'blogcat' => $blogcat,
                        'featured' => $featured,
                        'most_popular' => $most_popular
                        ])
             
                	</div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->



@endsection