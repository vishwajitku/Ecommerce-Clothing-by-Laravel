@extends('frontend.main_master')
@section('user')




 <main class="main px-3 px-md-4">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container d-flex align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a >Product Details</a></li>
                        
                    </ol>

                    <nav class="product-pager ml-auto" aria-label="Product">
                        @if($prev)
                        <a class="product-pager-link product-pager-prev" href="{{ route('product.details.index' , [$prev->id , $prev->slug ] ) }}" aria-label="Previous" tabindex="-1">
                            <i class="icon-angle-left"></i>
                            <span>Prev</span>
                        </a>
                        @endif
                        @if($next)
                        <a class="product-pager-link product-pager-next" href="{{ route('product.details.index' , [$next->id , $next->slug ] ) }}" aria-label="Next" tabindex="-1">
                            <span>Next</span>
                            <i class="icon-angle-right"></i>
                        </a>
                        @endif
                    </nav><!-- End .pager-nav -->
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                <div class="container">
                    <div class="product-details-top">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="product-gallery product-gallery-vertical">
                                    <div class="row">
                                        <figure class="product-main-image">
                                            <img id="product-zoom" src="{{ asset($product->multiImage->first()->image ?? 'upload/no_image.jpg') }}" data-zoom-image="{{ asset($product->multiImage->first()->image ?? 'upload/no_image.jpg') }}" alt="product image">

                                            <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                                <i class="icon-arrows"></i>
                                            </a>
                                        </figure><!-- End .product-main-image -->

                                        <div id="product-zoom-gallery" class="product-image-gallery">
                                        @foreach($product->multiImage as $multi)
                                        <a class="product-gallery-item" href="#" data-image="{{ asset($multi->image ?? 'upload/no_image.jpg') }}" data-zoom-image="{{ asset($multi->image ??  'upload/no_image.jpg') }}">
                                            <img src="{{ asset($multi->image ?? 'upload/no_image.jpg') }}" alt="product side">
                                        </a>
                                        @endforeach

                                        </div><!-- End .product-image-gallery -->
                                    </div><!-- End .row -->
                                </div><!-- End .product-gallery -->
                            </div><!-- End .col-md-6 -->

                            <div class="col-md-6 product-details_vishwa">
                                <div class="product-details">
                                    <h1 class="product-title">{{ $product->name }}</h1><!-- End .product-title -->

                                    <div class="ratings-container" >
                                                @if($product->reviews_avg_review !== null)
                                                     @for($i=1; $i<=5; $i++)
                                                          @if($i <= round($product->reviews_avg_review))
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

                                                <span class="ratings-text">( {{$product->reviews_count }} Reviews )</span>
                                    </div><!-- End .rating-container -->

                                    @if(isset($product->discount_price))
                                           <div id="price" class="product-price">
                                                <span class="mr-2">${{ $product->discount_price}}</span>
                                                <span class="old-price">${{ $product->price}}</span>
                                            </div>
                                    @else
                                       <div id="price" class="product-price">
                                            ${{ $product->price}}
                                       </div><!-- End .product-price -->
                                    @endif
                                    

                                         
                                    <div class="product-content">
                                        <p>{{ Str::limit($product->short_description , '150' , '..')}}</p>
                                    </div><!-- End .product-content -->

                                  @php 

$groupedAttribute = [];

foreach($product->variations as $variation) {
       foreach($variation->variationValues as $variationValue) {

           
            $attr = $variationValue->attributeValue;
            if(!$attr) continue;

            $attrName  = $attr->attribute->name;
            $attrId    = $attr->id;   
            $attValue =  $attr->value;

            if(!isset($groupedAttribute[$attrName])){
                  $groupedAttribute[$attrName] =[];
            }

            $groupedAttribute[$attrName][$attrId] = $attValue;
       }
}


// for remove duplicate values
foreach ($groupedAttribute as $key => $values) {
    $groupedAttribute[$key] = array_unique($values);
}

ksort($groupedAttribute, SORT_NATURAL | SORT_FLAG_CASE);

@endphp




<div class="attributes_vishwa">
@foreach($groupedAttribute as $attrName => $attrValues)
    <div class="product-attribute" >        
        <p  class="attr-title">{{ $attrName }}</p>

        <div class="attr-options">
            @foreach($attrValues as $valueId => $value)
                <label class="attr-option">
                    <input 
                        class="attr-radio" 
                        type="radio" 
                        name="attribute[{{ $attrName }}]" 
                        value="{{ $valueId }}"                        
                    >
                    <span class="attr-label">{{ $value }}</span>
                </label>
            @endforeach
        </div>
    </div>
@endforeach



</div>
 <input type="hidden" id="variation_id" name="variation_id">
 <input type="hidden" id="model_product_id" value="{{ $product->id }}">
 <input type="hidden" id="stock" value="">
 



                    
                    

                                  <p class="attr-title">Qty</p>
                                    <div class="details-filter-row details-row-size">                                                                                    
                                        <div class="product-details-quantity">
                                            <input type="number" id="qty" class="form-control" value="1" min="1" max="10" step="1" data-decimals="0" required>
                                        </div><!-- End .product-details-quantity -->
                                    </div><!-- End .details-filter-row -->


                                        <!-- <a href="#" class="size-guide"><i class="icon-th-list"></i>size guide</a> -->
                                    </div><!-- End .details-filter-row -->

                       
                                    <div class="product-details-action">
                                        <a href="#" class="btn-product btn-cart add_to_cart_v">add to cart</a>

                                        <div class="details-action-wrapper">
                                            <a href="#" data-product-id ="{{$product->id}}" class="btn-product btn-wishlist wishlist_fetch" title="Wishlist"><span>Add to Wishlist</span></a>                                            
                                        </div><!-- End .details-action-wrapper -->
                                    </div><!-- End .product-details-action -->

                                    <div class="product-details-footer">
                                        <div class="product-cat">
                                            <span>Category:</span>

                                            <a href="#">{{ $product->category->category_name }}</a>                                            
                                        </div><!-- End .product-cat -->
@php
    $shareUrl   = urlencode(url()->current());
    $shareTitle = urlencode($product->product_name ?? config('app.name'));
    $shareImage = urlencode(asset('upload/product/'.$product->image ?? ''));
@endphp

<div class="social-icons social-icons-sm">
    <span class="social-label">Share:</span>

    <a href="javascript:void(0)"
        onclick="copyShareLink()"
        class="social-icon"
        title="Copy link">
            <i class="bi bi-link-45deg"></i>
    </a>
    <!-- Facebook -->
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
       class="social-icon"
       title="Facebook"
       target="_blank">
        <i class="icon-facebook-f"></i>
    </a>

    <!-- Twitter (X) -->
    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
       class="social-icon"
       title="Twitter"
       target="_blank">
        <i class="bi bi-twitter-x"></i>
    </a>

    <!-- Pinterest -->
    <a href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&media={{ $shareImage }}&description={{ $shareTitle }}"
       class="social-icon"
       title="Pinterest"
       target="_blank">
        <i class="icon-pinterest"></i>
    </a>

    <!-- WhatsApp -->
    <a href="https://api.whatsapp.com/send?text={{ $shareTitle }}%20{{ $shareUrl }}"
       class="social-icon"
       title="WhatsApp"
       target="_blank">
        <i class="icon-whatsapp"></i>
    </a>
</div>



                                    </div><!-- End .product-details-footer -->
                                </div><!-- End .product-details -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .product-details-top -->

                    <div class="product-details-tab">
                        <ul class="nav nav-pills justify-content-center" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-info-link" data-toggle="tab" href="#product-info-tab" role="tab" aria-controls="product-info-tab" aria-selected="false">Additional information</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-shipping-link" data-toggle="tab" href="#product-shipping-tab" role="tab" aria-controls="product-shipping-tab" aria-selected="false">Shipping & Returns</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="product-review-link" data-toggle="tab" href="#product-review-tab" role="tab" aria-controls="product-review-tab" aria-selected="false">Reviews (2)</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
                                <div class="product-desc-content">
                                    {!! $product->long_description !!}
                                </div><!-- End .product-desc-content -->
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="product-info-tab" role="tabpanel" aria-labelledby="product-info-link">
                                <div class="product-desc-content">
                                     {!! $product->additional_information !!}
                                </div><!-- End .product-desc-content -->
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="product-shipping-tab" role="tabpanel" aria-labelledby="product-shipping-link">
                                <div class="product-desc-content">
                                    {!! $product->shipping_and_returns !!}
                                </div><!-- End .product-desc-content -->
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="product-review-tab" role="tabpanel" aria-labelledby="product-review-link">
                                <h5>Reviews (2)</h5>
                                <div class="reviews" id="reviews_show_vishwa">                                    
                                
                                </div><!-- End .reviews -->
                          		<!-- <-------------------------LOader------------------------  -->
                            <div id="product-loader" class="text-center my-4 d-none">
                                <div class="spinner-border text-dark" role="status">
                                    <span class="visually-hidden"></span>
                                </div>
                            </div>
                         

                        <div class="load-more-container text-center">
                            <input class="product_d_main" data-id="{{ $product->id }}" hidden>
                            <a href="#"  data-next-page="" class="btn btn-outline-darker btn-load-more load-more-btn">More Products <i class="icon-refresh"></i></a>
                        </div><!-- End .load-more-container -->



                  
                               <div class="review-form" style="background-color:#fafafa">                                       
                                         <h3 class="title">Leave A Review</h3><!-- End .title -->
                                    
                                    
                                            @auth
                                               <form  class="review_submit">                                                
                                                    <input type="text" value="{{ $product->id }}" name="product_id" hidden> 
                                                <div class="form-group mb-0">

                                                    <label for="rating">Your Rating</label>
                                                    <div class="stars">
                                                        <label for="rating-5">
                                                        <input type="radio" name="rating" id="rating-5" value="5" hidden>
                                                        <span>★</span>
                                                        </label>
                                                        <label for="rating-4">
                                                        <input type="radio" name="rating" id="rating-4" value="4" hidden>
                                                        <span>★</span>
                                                        </label>
                                                        <label for="rating-3">
                                                        <input type="radio" name="rating" id="rating-3" value="3" hidden>
                                                        <span>★</span>
                                                        </label>
                                                        <label for="rating-2">
                                                        <input type="radio" name="rating" id="rating-2" value="2" hidden>
                                                        <span>★</span>
                                                        </label>
                                                        <label for="rating-1">
                                                        <input type="radio" name="rating" id="rating-1" value="1" hidden>
                                                        <span>★</span>
                                                        </label>
                                                    </div>
                                                    </div>





                                                <div class="form-group">
                                                    <label for="review">Your Review</label>
                                                    <textarea id="review" name="review_text" rows="4" required></textarea>
                                                </div>

                                                <button class="btn btn-primary " type="submit">Submit Review</button>
                                                </form>
                                               @else
                                               <a href="{{ route('login') }}" class="btn btn-danger" ><p class="text-white">Please Login First</p> </a> 
                                           @endauth

                                            </div>





                            </div><!-- .End .tab-pane -->
                        </div><!-- End .tab-content --> 
                    </div><!-- End .product-details-tab -->



                    <h2 class="title text-center mb-4">You May Also Like</h2><!-- End .title text-center -->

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
                                    "items":5
                                },
                                "1200": {
                                    "items":5,
                                    "nav": true,
                                    "dots": false
                                }
                            }
                        }'>
                        
                        @foreach($relatedProducts as $item)
                                      @include('frontend.partials.product-index' , ['item' => $item])                                  
                        @endforeach
                        
                    </div><!-- End .owl-carousel -->
                </div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->





<!-- <---------------------------------------change in stock and price-------------------------------------  -->

<script>
   document.addEventListener('DOMContentLoaded' , function(){
          const radios = document.querySelectorAll('.attr-radio')

          radios.forEach(radio => {
              radio.addEventListener('change' , fetchVariation)
          });

          function fetchVariation(){
               let selectedAttributes = {}

               document.querySelectorAll('.attr-radio:checked').forEach(el =>{
                 let attrName = el.name.match(/\[(.*?)]/)[1];
                  selectedAttributes[attrName] = parseInt(el.value);
               });


            //    console.log(selectedAttributes);

            fetch("{{ route('product.get.variation') }}" , {
               method: "POST",
               headers:{
                  "Content-type" : "application/json",
                  "X-CSRF-TOKEN" : "{{ csrf_token()}}"
               },
               body: JSON.stringify({
                  product_id: {{ $product->id }},
                  attributes: selectedAttributes
               })
            })
            .then(res => res.json())
            .then(data =>{
                if(data.success == true){
                           document.getElementById('price').innerText = '$'+ data.price;
                           document.getElementById('stock').innerText = data.stock;
                           document.getElementById('variation_id').value = data.variation_id;
                           
                }else{
                    console.log('error in Fetch by vishwa')
                }
            })
          }


   });
</script> 


<!-- <--------------------- for share to anyone---------------------------------------  -->
<script>
function copyShareLink() {
    navigator.clipboard.writeText("{{ url()->current() }}");
    Toast.fire({
        icon: 'success',
        title: 'Link copied!'
    });
}
</script>



<!-- <-------------------------------review by ajax--------------  -->
<script>
  document.addEventListener('submit' , function(e){
     if(!e.target.classList.contains('review_submit')) return;
     
     e.preventDefault(); 
    
     
     const form = e.target;
     const formData = new FormData(form);

     fetch('/review/save' , {
        method:'POST',
        headers:{
            'X-CSRF-TOKEN' : '{{ csrf_token() }}'
        },
        body: formData
     })
     .then(res=> res.json())
     .then(data => {  

          form.reset();

     
             function renderStar(rating){
                    let stars = '';

                    for(let i=1; i <= 5; i++ ){
                        if(i <=  rating){
                            stars = stars + `<span class="star filled" style="font-size:2rem; color:#ffa534">★</span>`
                        }else{
                            stars = stars + `<span class="star-filled" style="font-size:2rem;color:#e9e9e9" >★</span>`
                        }
                    }

                return stars
            }


        let item = data.review;
        let  html =                                                               
                       `
                              <div class="review">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a href="#">${item.user.name  }</a></h4>
                                                <input class="review_id_vishwa" value="${item.id}" hidden>
                                                <div class="ratings-container">
       
                                                          ${ renderStar(item.rating) }                                                         
       
       
                                                </div><!-- End .rating-container -->
                                                <span class="review-date">${item.created_at}</span>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4></h4>

                                                <div class="review-content">
                                                    <p>${item.content }</p>
                                                </div><!-- End .review-content -->

                                                <div class="review-action">
                                                     <a href="#"   data-name = "helpful" class="helpful_click"><i class="icon-thumbs-up"></i>Helpful (<span class="innerhelpful">${item.checkedlike}</span>)</a>
                                                     <a href="#"  data-name = "unhelpful" class="unhelpful_click" ><i class="icon-thumbs-down"></i>Unhelpful (<span class="innerunhelpful" >${item.checkeddislike}</span>)</a>                                               </div><!-- End .review-action -->
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->                                                
                       
                      `
                      
           document.querySelector('#reviews_show_vishwa').insertAdjacentHTML('beforebegin' , html);                   
           
    
    Toast.fire({
            icon: 'success',
            title: 'comment added successfully'
     });

     })
     .catch(err => console.log(err));
     
  })






  function showReview(){
    const product_id = document.querySelector('.product_d_main')?.dataset.id;
     
      fetch(`/show/reviews/${product_id}`)
      .then( res => res.json())
      .then(data => {

      console.log(data);
      function renderStar(rating){
            let stars = '';

            for(let i=1; i <= 5; i++ ){
                if(i <=  rating){
                    stars = stars + `<span class="star filled" style="font-size:2rem; color:#ffa534">★</span>`
                }else{
                    stars = stars + `<span class="star-filled" style="font-size:2rem;color:#e9e9e9" >★</span>`
                }
            }

           return stars
      }
             
             document.querySelector('#reviews_show_vishwa').innerHTML =             
             ` 
              ${data.reviews ? 
                  data.reviews.data.map(item =>                         
                       `
                              <div class="review">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a href="#">${item.user.name  }</a></h4>
                                                <input class="review_id_vishwa" value="${item.id}" hidden>
                                                <div class="ratings-container">
       
                                                          ${ renderStar(item.rating) }                                                         
       
       
                                                </div><!-- End .rating-container -->
                                                <span class="review-date">${item.created_at}</span>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4></h4>

                                                <div class="review-content">
                                                    <p>${item.content }</p>
                                                </div><!-- End .review-content -->

                                                <div class="review-action">
                                                    <a href="#"   data-name = "helpful" class="helpful_click"><i class="icon-thumbs-up"></i>Helpful (<span class="innerhelpful" >${item.checkedlike}</span>)</a>
                                                    <a href="#"  data-name = "unhelpful" class="unhelpful_click" ><i class="icon-thumbs-down"></i>Unhelpful (<span class="innerunhelpful" >${item.checkeddislike}</span>)</a>
                                                </div><!-- End .review-action -->
                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->                                                
                       
                       `
                  ).join('')                                     

              :''}                           
             `

             const loadMoreContainer = document.querySelector('.load-more-container');
             const loadMoreBtn = document.querySelector('.load-more-btn');


            if (data.has_more_pages) {
                loadMoreContainer.style.display = 'block';
                loadMoreBtn.dataset.nextPage = data.current_page + 1 ;
            } else {
                loadMoreContainer.style.display = 'none';
            }

             
      })
      .catch(err => console.log(err));   


  }

  showReview();


</script>

<script>
    document.addEventListener('click' , function(e){
          const btn = e.target.closest('.helpful_click , .unhelpful_click');
          if(!btn) return;
                
          e.preventDefault();
          

        let variable = btn.dataset.name; 
        let parent  = btn.closest('.review');
        let review_id = parent.querySelector('.review_id_vishwa').value;              
        


        fetch(`/like/dislike/${variable}/${review_id}`)
        .then(res=> res.json())
        .then(data => {
             console.log(data);  

            if(data.status === 'changed' || data.status === 'added'){
                const helpfulEl = parent.querySelector('.innerhelpful');
                const unhelpfulEl = parent.querySelector('.innerunhelpful');

                if (helpfulEl) helpfulEl.innerText = data.checkedlike_count;
                if (unhelpfulEl) unhelpfulEl.innerText = data.checkeddislike_count;

            } 

            const messages = {
            login:   { icon: 'error',   title: 'Login first' },
            exists:  { icon: 'warning', title: 'you have already checked' },
            added:   { icon: 'success', title: 'done!' },
            changed:   { icon: 'success', title: 'done!' }
            };

            if (messages[data.status]) {
                Toast.fire(messages[data.status]);
            } else {
                console.log('not working');
            }


        })
        .catch(err => console.log(err));

    });    
</script>








<!-- <--------------------------------------------------------------LoadMore for reviews---------------------------------------------  -->


<!-- we are doing filtering by ajax not with with form this time ----->
<script>
function showLoader() {
    document.getElementById('product-loader')?.classList.remove('d-none');
}
function hideLoader() {
    document.getElementById('product-loader')?.classList.add('d-none');
}



function fetchReviews(page = 1){                          
         
        const product_id = document.querySelector('.product_d_main')?.dataset.id;                  
          let url = `{{ route('review.ajax') }}?page=${page}`;

        if (product_id)    url += `&product_id=${product_id}`;                        

         fetch(url)
         .then(res => res.json())
         .then(data => {
           
            function renderStar(rating){
                    let stars = '';

                    for(let i=1; i <= 5; i++ ){
                        if(i <=  rating){
                            stars = stars + `<span class="star filled" style="font-size:2rem; color:#ffa534">★</span>`
                        }else{
                            stars = stars + `<span class="star-filled" style="font-size:2rem;color:#e9e9e9" >★</span>`
                        }
                    }

                return stars
            }

         

           let  html =             
             ` 
              ${data.reviews ? 
                  data.reviews.data.map(item =>                         
                       `
                              <div class="review">
                                        <div class="row no-gutters">
                                            <div class="col-auto">
                                                <h4><a href="#">${item.user.name  }</a></h4>
                                                <input class="review_id_vishwa" value="${item.id}" hidden>
                                                <div class="ratings-container">
       
                                                          ${ renderStar(item.rating) }                                                         
       
       
                                                </div><!-- End .rating-container -->
                                                <span class="review-date">${item.created_at}</span>
                                            </div><!-- End .col -->
                                            <div class="col">
                                                <h4></h4>

                                                <div class="review-content">
                                                    <p>${item.content }</p>
                                                </div><!-- End .review-content -->

                                                <div class="review-action">
                                                     <a href="#"   data-name = "helpful" class="helpful_click"><i class="icon-thumbs-up"></i>Helpful (<span class="innerhelpful">${item.checkedlike}</span>)</a>
                                                     <a href="#"  data-name = "unhelpful" class="unhelpful_click" ><i class="icon-thumbs-down"></i>Unhelpful (<span class="innerunhelpful" >${item.checkeddislike}</span>)</a>                                               </div><!-- End .review-action -->                                            </div><!-- End .col-auto -->
                                        </div><!-- End .row -->
                                    </div><!-- End .review -->                                                                       
                       `
                  ).join('')                                     

              :''}                           
             `
                      
           document.querySelector('#reviews_show_vishwa').insertAdjacentHTML('beforeend' , html);                   
                // ✅ RESET ONLY HERE
                const loadMore = document.querySelector('.load-more-btn');
             

                // ✅ HIDE when all comments are loaded
                if (!data.has_more_pages) {
                    loadMore.style.display = 'none';
                } else {
                    loadMore.style.display = 'inline-block';
                    loadMore.dataset.nextPage = data.current_page + 1;
                }
     

                        // 🧮 CALCULATE SHOWN COUNT
        
        });

}



 document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('load-more-btn')) return;
    
    e.preventDefault();

    const button = e.target;
    showLoader();

    const page   = button.dataset.nextPage;

    fetchReviews(page);
        
    setTimeout(() => {
        button.disabled = false;
        hideLoader();
    }, 200); // smooth UX

});

</script>




@endsection