@extends('frontend.main_master')
@section('user')


    <main class="main px-7">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>                        
                        <li class="breadcrumb-item"><a >Details</a></li>                        
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container">
                    <figure class="entry-media">
                        <div class="owl-carousel owl-simple owl-light owl-nav-inside" data-toggle="owl">
                            @forelse( $multiImg as $item)
                            <img src="{{ asset($item->image ?? '') }}" alt="image desc">
                            @empty
                              <h6>No Image Found</h6>
                            @endforelse                            
                        </div><!-- End .owl-carousel -->
                    </figure><!-- End .entry-media -->
                	<div class="row">
                		<div class="col-lg-9">
                            <article class="entry single-entry">
                                <div class="entry-body">
                                    <div class="entry-meta">
                                        <span class="entry-author">
                                            by <a href="{{ route('blog.author', [$post->user->name, $post->user->id]) }}">
                                                 @if($post->user->role === 'admin')
                                                        {{ $post->user->name }}
                                                        @else
                                                         Admin
                                                        @endif 
                                                    </a>
                                        </span>
                                        <span class="meta-separator">|</span>
                                        
                                        
                                        <a href="#drop_comments_top">{{$comments_total }} Comments</a>
                                    </div><!-- End .entry-meta -->

                                    <h2 class="entry-title entry-title-big">
                                        {{ $post->post_title}}
                                    </h2><!-- End .entry-title -->

                                    <div class="entry-cats">
                                        in <a href="#">{{ $post->blog->category_name }}</a>,
                                        
                                    </div><!-- End .entry-cats -->

                                    <div class="entry-content editor-content">
                                        {!! $post->description  !!}
                                    </div><!-- End .entry-content -->

                                    <div class="entry-footer row no-gutters flex-column flex-md-row">                                        

                                     @php
                                        $shareUrl = url()->current();
                                        $encodedUrl = urlencode($shareUrl);
                                        $encodedTitle = urlencode($post->title);
                                    @endphp

                                        <div class="col-md-auto mt-2 mt-md-0">
<div class="social-icons social-icons-color">
    <span class="social-label">Share this post:</span>

        

   <div class="social-icons social-icons-color">
    <span class="social-label">Share this post:</span>

{{-- Copy Link --}}
    <a href="javascript:void(0)"
       onclick="copyPostLink('{{ $shareUrl }}')"
       class="social-icon social-link"
       title="Copy link">       
                   <i class="bi bi-link-45deg"></i>
    </a>


    {{-- Facebook --}}
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}"
       class="social-icon social-facebook"
       target="_blank">
        <i class="icon-facebook-f"></i>
    </a>

    {{-- Twitter --}}
    <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedTitle }}"
       class="social-icon social-twitter"
       target="_blank">
        <i class="icon-twitter"></i>
    </a>

    {{-- Pinterest --}}
    <a href="https://pinterest.com/pin/create/button/?url={{ $encodedUrl }}&description={{ $encodedTitle }}"
       class="social-icon social-pinterest"
       target="_blank">
        <i class="icon-pinterest"></i>
    </a>

    {{-- LinkedIn --}}
    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}"
       class="social-icon social-linkedin"
       target="_blank">
        <i class="icon-linkedin"></i>
    </a>

</div>
                                        </div><!-- End .col-auto -->
                                    </div><!-- End .entry-footer row no-gutters -->
                                </div><!-- End .entry-body -->

                                <div class="entry-author-details" style="align-items:center;">
                                    <figure class="author-media">
                                        <a href="#">
                                            <img src="{{asset('/upload/user_images/'.$post->user->image)  ??  asset('frontend/assets/images/blog/single/author.jpg') }}  " alt="User name">
                                        </a>
                                    </figure><!-- End .author-media -->

                                    <div class="author-body">
                                        <div class="author-header row no-gutters flex-column flex-md-row">
                                            <div class="col">
                                                <h4><a href="{{ route('blog.author', [$post->user->name, $post->user->id]) }}">
                                                     @if($post->user->role === 'admin')
                                                        {{ $post->user->name }}
                                                        @else
                                                         Admin
                                                        @endif 


                                                </a></h4>
                                            </div><!-- End .col -->
                                            <div class="col-auto mt-1 mt-md-0">
                                                <a href="{{ route('blog.author', [$post->user->name, $post->user->id]) }}" class="author-link">View all posts by                                                      @if($post->user->role === 'admin')
                                                        {{ $post->user->name }}
                                                        @else
                                                         Admin
                                                        @endif  <i class="icon-long-arrow-right"></i></a>
                                            </div><!-- End .col -->
                                        </div><!-- End .row -->

                                        
                                    </div><!-- End .author-body -->
                                </div><!-- End .entry-author-details-->
                            </article><!-- End .entry -->

                            <nav class="pager-nav" aria-label="Page navigation">
                                @if($prevBlog)
                                <a class="pager-link pager-link-prev" href="{{ url('blog/details/'.$prevBlog->post_slug.'/'.$prevBlog->id) }}" aria-label="Previous" tabindex="-1">
                                    Previous Post
                                    <span class="pager-link-title">{{ $prevBlog->post_title }}</span>
                                </a>
                                @endif
 
                                @if($nextBlog)
                                <a class="pager-link pager-link-next" href="{{ url('blog/details/'.$nextBlog->post_slug.'/'.$nextBlog->id) }}" aria-label="Next" tabindex="-1">
                                    Next Post
                                    <span class="pager-link-title">{{ $nextBlog->post_title }}</span>
                                </a>
                                @endif
                            </nav><!-- End .pager-nav -->

                            <div class="related-posts">
                                <h3 class="title">Related Posts</h3><!-- End .title -->
                                
                                <div class="owl-carousel owl-simple" data-toggle="owl" 
                                    data-owl-options='{
                                        "nav": false, 
                                        "dots": true,
                                        "margin": 20,
                                        "loop": false,
                                        "responsive": {
                                            "0": {
                                                "items":1
                                            },
                                            "480": {
                                                "items":2
                                            },
                                            "768": {
                                                "items":3
                                            }
                                        }
                                    }'>
                                    @foreach($related_post as $item)
                                    <article class="entry entry-grid">
                                        <figure class="entry-media">
                                            <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">
                                                <img src="{{ asset($item->thumbnail) }}" alt="image desc">
                                            </a>
                                        </figure><!-- End .entry-media -->

                                        <div class="entry-body">
                                            <div class="entry-meta">                                                
                                                <span class="entry-author">
                                                    by <a href="{{ route('blog.author', [$post->user->name, $post->user->id]) }}">
                                                        @if($post->user->role === 'admin')
                                                        {{ $post->user->name }}
                                                        @else
                                                         Admin
                                                        @endif 
                                                    </>
                                                </span>

                                                <span class="meta-separator">|</span>
                                                <a href="#">{{$comments_total }} Comments</a>
                                            </div><!-- End .entry-meta -->

                                            <h2 class="entry-title">
                                                <a href="{{ url('blog/details/'.$item->post_slug.'/'.$item->id) }}">{{ $item->post_title  }}</a>
                                            </h2><!-- End .entry-title -->

                                            <div class="entry-cats">
                                                in <a href="{{ route('category.blog' , [ $item->blog->category_name , $item->blog->id] ) }}">{{ $item->blog->category_name }}</a>
                                            </div><!-- End .entry-cats -->
                                        </div><!-- End .entry-body -->
                                    </article><!-- End .entry -->
                                    @endforeach
                                </div><!-- End .owl-carousel -->
                            </div><!-- End .related-posts -->

                            <div class="comments" id="drop_comments_top">
                                <h3 class="title">{{$comments_total }} Comments</h3><!-- End .title -->

                                <ul class="all_comments">
                                    @forelse($comments as $item)                                     
                                    <li class="pb-2 mb-2">
                                        <div class="comment">
                                            <figure class="comment-media">
                                                <a >
                                                    <img src="{{ asset('/upload/user_images/'.$item->user->image) ?? url('upload/cartoon.png')  }}" alt="User name">
                                                </a>
                                            </figure>

                                            <div class="comment-body">                                                
                                                <div class="comment-user">
                                                    <h4><a >{{ $item->user->name }}</a></h4>
                                                    <span class="comment-date">{{ $item->created_at->format('d M Y') }}</span>
                                                </div><!-- End .comment-user -->

                                                <div class="comment-content">
                                                    <p>{{ $item->comment }} </p>
                                                </div><!-- End .comment-content -->
                                            </div><!-- End .comment-body -->
                                        </div><!-- End .comment -->
                                          @foreach( $comments as $item_reply)  
                                           @if( $item_reply->reply_id === $item->id ) 
                                        <ul>
                                            <li class="pb-2 mb-2">
                                                <div class="comment">
                                                    <figure class="comment-media">
                                                        <a >
                                                            <img src="assets/images/blog/comments/2.jpg" alt="User name">
                                                        </a>
                                                    </figure>

                                                    <div class="comment-body">
                                                        
                                                        <div class="comment-user">
                                                            <h4><a href="#">Lena  Knight</a></h4>
                                                            <span class="comment-date">November 9, 2018 at 2:19 pm</span>
                                                        </div><!-- End .comment-user -->

                                                        <div class="comment-content">
                                                            <p>Morbi interdum mollis sapien. Sed ac risus.</p>
                                                        </div><!-- End .comment-content -->
                                                    </div><!-- End .comment-body -->
                                                </div><!-- End .comment -->
                                            </li>
                                        </ul>
                                         @endif
                                          @endforeach

                                    </li>
                                    @empty
                                    <h6> NO Comments</h6>
                                    @endforelse
		<!-- <-------------------------LOader------------------------  -->
                            <div id="product-loader" class="text-center my-4 d-none">
                                <div class="spinner-border text-dark" role="status">
                                    <span class="visually-hidden"></span>
                                </div>
                            </div>

                                

                                </ul>
                                    @if($comments->hasMorePages())
                                        <div class="load-more-container text-center">
                                            <input type="hidden" class ="post_d_main" data-id ="{{ $post->id }}" name="blog_id">
                                            <a href="#"  data-next-page="{{ $comments->currentPage() + 1 }}" class="btn btn-outline-darker btn-load-more load-more-btn">More Comments <i class="icon-refresh"></i></a>
                                        </div><!-- End .load-more-container -->
                                    @endif  

                            </div><!-- End .comments -->
                            <div class="reply">
                                <div class="heading">
                                    <h3 class="title">Leave A Reply</h3><!-- End .title -->
                                    <p class="title-desc">Your email address will not be published. Required fields are marked *</p>
                                </div><!-- End .heading -->

                                @auth
                                <form action="" class="comment_blog" >
                                    <input type="hidden" id="post_d_main" value="{{ $post->id }}" name="blog_id">
                                    <label for="reply-message" class="sr-only">Comment</label>
                                    <textarea name="comment" id="reply-message" cols="30" rows="4" class="form-control" required placeholder="Comment *"></textarea>
                               
                                    <button type="submit" class="btn btn-outline-primary-2">
                                        <span>POST COMMENT</span>
                                        <i class="icon-long-arrow-right"></i>
                                    </button>
                                </form>
                               @else
                                         <a href="{{ route('login') }}" class="btn btn-danger" ><p class="text-white">Please Login First</p> </a>
                               @endauth
                            </div><!-- End .reply -->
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





        







<script>
function copyPostLink(link) {
    navigator.clipboard.writeText(link).then(() => {
        Toast.fire({
            icon: 'success',
            title: 'Link copied!'
        });
    });
}
</script>


<!-- <------------------------------- blog comments by ajax--------------  -->
<script>
  document.addEventListener('submit' , function(e){
     if(!e.target.classList.contains('comment_blog')) return;
     
     e.preventDefault(); 
    
     const form = e.target;
     const formData = new FormData(form);

     fetch('/comment/save' , {
        method:'POST',
        headers:{
            'X-CSRF-TOKEN' : '{{ csrf_token() }}'
        },
        body: formData
     })
     .then(res=> res.json())
     .then(data => {        
        Toast.fire({
            icon: 'success',
            title: 'comment added successfully'
     });

        form.querySelector('#reply-message').value = '';
                         html = `        
                                   <li>
                                        <div class="comment">
                                            <figure class="comment-media">
                                                <a >
                                                    ${data.user.image ? 
                                                `<img src="/upload/user_images/${data.user.image}" alt="User name">`
                                                
                                                  :
                                                `<img src="/upload/cartoon.png" class="bg-secondary" alt="User name">`
                                                }
                                                    
                                                </a>
                                            </figure>

                                            <div class="comment-body">
                                                
                                                <div class="comment-user">
                                                    <h4><a >${data.user.name}</a></h4>
                                                    <span class="comment-date">${data.created_at}</span>
                                                </div><!-- End .comment-user -->

                                                <div class="comment-content">
                                                    <p>${data.comment.comment} </p>
                                                </div><!-- End .comment-content -->
                                            </div><!-- End .comment-body -->
                                        </div><!-- End .comment -->
                                
                                    </li>
        
                       `
       document.querySelector('.all_comments').insertAdjacentHTML('afterbegin' , html);
       const commentsList = document.querySelector('.all_comments');
            if (commentsList.lastElementChild) {
                commentsList.lastElementChild.remove();                                
            }


     })
     .catch(err => console.log(err));
     

  })


</script>









<!-- -----------------------------------------------load more for comments---------------------------  -->
 

<!-- we are doing filtering by ajax not with with form this time ----->
<script>
function showLoader() {
    document.getElementById('product-loader')?.classList.remove('d-none');
}
function hideLoader() {
    document.getElementById('product-loader')?.classList.add('d-none');
}



function fetchComments(page = 1){                          

         
         
        const post_id = document.querySelector('.post_d_main')?.dataset.id;        
          
          let url = `{{ route('coments.ajax') }}?page=${page}`;

            if (post_id)    url += `&post_id=${post_id}`;
            
            // alert(attributes);

         fetch(url)
         .then(res => res.json())
         .then(data => {
                                 

              const comments = data.comments.data ?? [];

                html = comments.map(item => `
                    <li class="pb-2 mb-2" >
                                        <div class="comment">
                                            <figure class="comment-media">
                                                <a >
                                                    <img src=" ${ item.image ? '/upload/user_images/'+ item.image : url('upload/cartoon.png') }"  alt="${item.name}">
                                                </a>
                                            </figure>

                                            <div class="comment-body">                                                
                                                <div class="comment-user">
                                                    <h4><a > ${item.name }</a></h4>
                                                    <span class="comment-date">${item.created_at}</span>
                                                </div><!-- End .comment-user -->

                                                <div class="comment-content">
                                                    <p> ${item.comment } </p>
                                                </div><!-- End .comment-content -->
                                            </div><!-- End .comment-body -->
                                        </div><!-- End .comment -->
                                     





                                    </li>
                           
                `).join('');

                       
           document.querySelector('.all_comments').insertAdjacentHTML('beforeend' , html);                   
                // ✅ RESET ONLY HERE
                const loadMore = document.querySelector('.load-more-btn');
             

                // ✅ HIDE when all comments are loaded
                if (!data.next_page_url) {
                    loadMore.style.display = 'none';
                } else {
                    loadMore.style.display = 'inline-block';
                    loadMore.dataset.nextPage = data.current_page + 1;
                }
     

                        // 🧮 CALCULATE SHOWN COUNT
        
        });

}


</script>



<script>
    document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('load-more-btn')) return;

    e.preventDefault();

    const button = e.target;
    showLoader();

    const page   = button.dataset.nextPage;

    fetchComments(page);

    button.dataset.nextPage = parseInt(page) + 1;
    
    setTimeout(() => {
        button.disabled = false;
        hideLoader();
    }, 200); // smooth UX

});

</script>



@endsection