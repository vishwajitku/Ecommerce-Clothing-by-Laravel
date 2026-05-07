@extends('frontend.main_master')
@section('user')

        <main class="main">
        	<div class="page-header text-center"
     style="background-image: url('{{ !empty($category_banner->image)
        ? asset($category_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">

        		<div class="container">
        			<h1 class="page-title">
                             @forelse( $products as $item)                               
                                          @if($loop->first)
                                             @if(!empty($subcategory_check))
                                                  {{ $item->subcategory->subcategory_name }}
                                             @else
                                                  {{ $item->category->category_name }}
                                             @endif                                                                                         
                                        @endif
                                @empty
                                <h4>No Product Found </h4>
                            @endforelse                                    
                    
                     <span>Shop</span></h1>        			
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2 px-1 px-md-4">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>                        
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
                <div class="container px-0">
                	<div class="row">
                		<div class="col-lg-9">
                			<div class="toolbox">
                				<div class="toolbox-left">
                					<div class="toolbox-info">
                                         Showing <span id="product-count"></span> of <span id="total-count"></span> Products
                					</div><!-- End .toolbox-info -->
                				</div><!-- End .toolbox-left -->

                				<div class="toolbox-right">
                					<div class="toolbox-sort">
                						<label for="sortby">Sort by:</label>
                						<div class="select-custom ">
											<select name="sortby" id="sortby" class="form-control sort_by_vishwa" onchange="fetchProducts()">
												<option value="" selected="selected">Sort</option>
												<option value="popular">Most Popular</option>
												<option value="latest">Latest</option>
												<option value="oldest">oldest</option>
											</select>
										</div>
                					</div><!-- End .toolbox-sort -->
                				
                				</div><!-- End .toolbox-right -->
                			</div><!-- End .toolbox -->

                            <div class="products mb-3">
                                <div class="row justify-content-center" id="product-list">
                            @forelse( $products as $item)                               
                                @include('frontend.partials.product-shop' , ['item' => $item ])
                                @empty
                                <h4>No Product Found </h4>
                            @endforelse                                    
                                </div><!-- End .row -->
                                
                            </div><!-- End .products -->

                		<!-- <-------------------------LOader------------------------  -->
                            <div id="product-loader" class="text-center my-4 d-none">
                                <div class="spinner-border text-dark" role="status">
                                    <span class="visually-hidden"></span>
                                </div>
                            </div>

                            



                      @if($products->hasMorePages())
                        <div class="load-more-container text-center">
                            <a href="#"  data-next-page="{{ $products->currentPage() + 1 }}" class="btn btn-outline-darker btn-load-more load-more-btn">More Products <i class="icon-refresh"></i></a>
                        </div><!-- End .load-more-container -->
                      @endif  


                		</div><!-- End .col-lg-9 -->
                		<aside class="col-lg-3 order-lg-first">
                			<div class="sidebar sidebar-shop">
                				<div class="widget widget-clean">
                					<label>Filters:</label>
                					<a href="#" class="clear_all_vishwa" >Clean All</a>
                				</div><!-- End .widget widget-clean -->

                				<div class="widget widget-collapsible">
    								<h3 class="widget-title">
									    <a data-toggle="collapse" href="#widget-1" role="button" aria-expanded="true" aria-controls="widget-1">
									        Category
									    </a>
									</h3><!-- End .widget-title -->

									<div class="collapse show" id="widget-1">
										<div class="widget-body">
											<div class="filter-items filter-items-count">
												@foreach($categories as $item)                             
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"  value="{{ $item->id }}" onclick="fetchProducts()" class="custom-control-input category-filter" id="cat-{{ $item->id}}">
                                                    <label class="custom-control-label" for="cat-{{ $item->id}}">{{ $item->category_name }}</label>
                                                </div><!-- End .custom-checkbox -->
                                                <span class="item-count">{{ $item->products_count }}</span>
                                            </div><!-- End .filter-item -->
                                            @endforeach
											
											</div><!-- End .filter-items -->
										</div><!-- End .widget-body -->
									</div><!-- End .collapse -->
        						</div><!-- End .widget -->

        						@foreach($attributes as $items)                              
                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-{{ $items->first()->attribute->name}}" role="button" aria-expanded="true" aria-controls="widget-{{ $items->first()->attribute->name}}">
                                        {{ $items->first()->attribute->name}}
                                    </a>
                                </h3><!-- End .widget-title -->
                      
                                <div class="collapse show" id="widget-{{ $items->first()->attribute->name}}">
                                    <div class="widget-body">
                                        <div class="filter-items">
                                            @foreach($items as $item)
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" value="{{ $item->id }}" onclick="fetchProducts()" class="custom-control-input attribute-filter" id="attri-{{ $item->id }}">
                                                    <label class="custom-control-label" for="attri-{{ $item->id }}">{{ $item->value }}</label>
                                                </div><!-- End .custom-checkbox -->
                                            </div><!-- End .filter-item -->                                         
                                            @endforeach  
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->                              
                        

                            </div><!-- End .widget -->
                         @endforeach

                            <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-4" role="button" aria-expanded="true" aria-controls="widget-4">
                                        Badges
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-4">
                                    <div class="widget-body">
                                        <div class="filter-items">
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input id="featured" type="checkbox" onclick="fetchProducts()" name="badge[]" value="featured" class="filter-badge custom-control-input" >
                                                    <label class="custom-control-label" for="featured">Featured</label>
                                                </div><!-- End .custom-checkbox -->
                                            </div><!-- End .filter-item -->
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input id="new_arrivals" type="checkbox" onclick="fetchProducts()" name="badge[]" value="new" class="filter-badge custom-control-input" >
                                                    <label class="custom-control-label" for="new_arrivals">New Arrival</label>
                                                </div><!-- End .custom-checkbox -->
                                            </div><!-- End .filter-item -->
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input id="best_seller" type="checkbox" onclick="fetchProducts()" name="badge[]" value="best_seller" class="filter-badge custom-control-input" >
                                                    <label class="custom-control-label" for="best_seller">Best Seller</label>
                                                </div><!-- End .custom-checkbox -->
                                            </div><!-- End .filter-item -->

                                         
                                        </div><!-- End .filter-items -->
                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->
        				    

        					 <div class="widget widget-collapsible">
                                <h3 class="widget-title">
                                    <a data-toggle="collapse" href="#widget-5" role="button" aria-expanded="true" aria-controls="widget-5">
                                        Price
                                    </a>
                                </h3><!-- End .widget-title -->

                                <div class="collapse show" id="widget-5">
                                    <div class="widget-body">
                                        <div class="price-filter">

                                            <h4>Price Range</h4>

                                            <div class="price-inputs">
                                                <div class="price-box">
                                                    <span>₹</span>
                                                    <input type="text" id="min-price" placeholder="Min">
                                                </div>

                                                <span class="dash">—</span>

                                                <div class="price-box">
                                                    <span>₹</span>
                                                    <input type="text" id="max-price" placeholder="Max">
                                                </div>
                                            </div>

                                            <button class="price-btn" onclick="fetchProducts()">Apply</button>
                                        </div>




                                    </div><!-- End .widget-body -->
                                </div><!-- End .collapse -->
                            </div><!-- End .widget -->

                			</div><!-- End .sidebar sidebar-shop -->
                		</aside><!-- End .col-lg-3 -->
                	</div><!-- End .row -->
                </div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->



        

<script>
// clear all  button on checkbox for filter
document.addEventListener('click' , function(e){
        btn = e.target.closest('.clear_all_vishwa');
        if(!btn) return;         
        e.preventDefault();

        document.querySelectorAll('.custom-control-input').forEach(function(item){
            item.checked = false;
        })

        const minInput = document.getElementById('min-price');
        const maxInput = document.getElementById('max-price');

        if (minInput) minInput.value = '';
        if (maxInput) maxInput.value = '';


      fetchProducts();

    })

//end


</script>




<!-- we are doing filtering by ajax not with with form this time ----->
<script>
function showLoader() {
    document.getElementById('product-loader')?.classList.remove('d-none');
}
function hideLoader() {
    document.getElementById('product-loader')?.classList.add('d-none');
}






function fetchProducts(page = 1){        

         let search = "{{ request('q') }}";
         
        //  let shop = 'shop';
         const category =  [];
         document.querySelectorAll('.category-filter:checked').forEach(
            el => { category.push(el.value);
          })

         const attributes =  [];
         document.querySelectorAll('.attribute-filter:checked').forEach(
            el => { attributes.push(el.value);
          })

         const badges =  [];
         document.querySelectorAll('.filter-badge:checked').forEach(
            el => { badges.push(el.value);
          })
         
        const minPrice = document.getElementById('min-price')?.value;
        const maxPrice = document.getElementById('max-price')?.value;           


        const sort = document.querySelector('.sort_by_vishwa')?.value ?? null;
            
          let url = `{{ route('search.ajax') }}?page=${page}`;

            if (search) url += `&q=${search}`;
            if (category.length > 0) url += `&category=${category}`;
            if (minPrice) url += `&min_price=${minPrice}`;
            if (maxPrice) url += `&max_price=${maxPrice}`;          
            if (badges.length > 0 )    url += `&badges=${badges}`;
            if (attributes.length > 0)    url += `&attributes=${attributes}`;
            // if (shop)    url += `&shop=${shop}`;
            if(sort)  url += `&sort=${sort}`;    
            // alert(attributes);

         fetch(url)
         .then(res => res.json())
         .then(data => {
               
              if (page === 1) {
                
                // 🔁 NEW SEARCH / FILTER
                document.getElementById('product-list').innerHTML = data.html;

                // ✅ RESET ONLY HERE
                const loadMore = document.querySelector('.load-more-btn');

                if(data.hasMorePages){
                      if (loadMore){
                        loadMore.classList.remove('d-none');
                        loadMore.dataset.nextPage = data.currentPage + 1;
                      } 
                }else{
                
                      if (loadMore) {
                        loadMore.classList.add('d-none');
                      };                
                }
                

            } else {

                //  LOAD MORE     
                    document.getElementById('product-list')
                    .insertAdjacentHTML('beforeend', data.html);

                    const loadMore = document.querySelector('.load-more-btn');

                    if(data.hasMorePages){
                        if (loadMore){
                            loadMore.classList.remove('d-none');
                            loadMore.dataset.nextPage = data.currentPage + 1;
                        } 
                    }else{
                    
                        if (loadMore) {
                            loadMore.classList.add('d-none');
                        };                
                    }
                    
            }


                        // 🧮 CALCULATE SHOWN COUNT
            let shown = data.currentPage * data.perPage;
            if (shown > data.total) shown = data.total;
                document.getElementById('product-count').innerText = shown;                                
                document.getElementById('total-count').innerText = data.total;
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

    fetchProducts(page);
    
    
    setTimeout(() => {
        button.disabled = false;
        hideLoader();
    }, 200); // smooth UX

});

</script>

@endsection