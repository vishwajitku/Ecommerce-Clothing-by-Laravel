@extends('frontend.main_master')
@section('user')

<main class="main">
                	<div class="page-header text-center"
     style="background-image: url('{{ !empty($shop_banner->image)
        ? asset($shop_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">


        		<div class="container-fluid">
        			<h1 class="page-title">Product<span>Shop</span></h1>
        		</div><!-- End .container-fluid -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2 px-1 px-md-4">
                <div class="container-fluid">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Product</a></li>                        
                    </ol>
                </div><!-- End .container-fluid -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
                <div class="container-fluid">
        			<div class="toolbox">
        		
                
        			
        			</div><!-- End .toolbox -->

 
                    <div class="products product_vishwa_for_insert">
                        <h2 class="title text-center">NEW ARRIVALS</h2>
                        <div class="row" id="product-list">
                            
                            @foreach( $newArrival as $item)                               
                                @include('frontend.partials.product-card' , ['item' => $item ])
                            @endforeach
                        </div><!-- End .row -->
                        
<!-- <-------------------------LOader------------------------  -->
                            <div id="product-loader" class="text-center my-4 d-none">
                                <div class="spinner-border text-dark" role="status">
                                    <span class="visually-hidden"></span>
                                </div>
                            </div>

                        
                        <div class="load-more-container text-center">
                            <a href="#"    data-type="" data-next-page="2" class="btn btn-outline-darker btn-load-more load-more-btn">More Products <i class="icon-refresh"></i>                             
                        </a>
                        </div><!-- End .load-more-container -->

                    </div><!-- End .products -->


                    <div class="products product_vishwa_for_insert">
                        <h2 class="title text-center">Featured</h2>
                        <div class="row" id="product-list">
                            
                            @foreach( $featured as $item)                               
                                @include('frontend.partials.product-card' , ['item' => $item ])
                            @endforeach
                        </div><!-- End .row -->
                        
<!-- <-------------------------LOader------------------------  -->
                            <div id="product-loader" class="text-center my-4 d-none">
                                <div class="spinner-border text-dark" role="status">
                                    <span class="visually-hidden"></span>
                                </div>
                            </div>

                        

                        <div class="load-more-container text-center">
                            <a href="#"    data-type="featured" data-next-page="2" class="btn btn-outline-darker btn-load-more load-more-btn">More Products <i class="icon-refresh"></i>                             
                        </a>
                        </div><!-- End .load-more-container -->

                    </div><!-- End .products -->




                        <div class="products product_vishwa_for_insert">
                        <h2 class="title text-center">SALE</h2>
                        <div class="row" id="product-list">
                            
                            @foreach( $sale as $item)                               
                                @include('frontend.partials.product-card' , ['item' => $item ])
                            @endforeach
                        </div><!-- End .row -->
                        
<!-- <-------------------------LOader------------------------  -->
                            <div id="product-loader" class="text-center my-4 d-none">
                                <div class="spinner-border text-dark" role="status">
                                    <span class="visually-hidden"></span>
                                </div>
                            </div>

                        
                        <div class="load-more-container text-center">
                            <a href="#"    data-type="sale" data-next-page="2" class="btn btn-outline-darker btn-load-more load-more-btn">More Products <i class="icon-refresh"></i>                             
                        </a>
                        </div><!-- End .load-more-container -->

                    </div><!-- End .products -->




                    
                    <div class="sidebar-filter-overlay"></div><!-- End .sidebar-filter-overlay -->

             

                </div><!-- End .container-fluid -->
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






function fetchProducts(page , type , parent){        
         
        const type_p = 'product_page'
         
        const badges =  type ? [type] : [];

        const sort = document.querySelector('.sort_by_vishwa')?.value ?? null;
            
          let url = `{{ route('search.ajax') }}?page=${page}`;

            if (badges.length > 0 )    url += `&badges=${badges}`;         
            // if (shop)    url += `&shop=${shop}`;
            if(sort)  url += `&sort=${sort}`;    
            if(type_p)  url += `&type_p=${type_p}`;    
            // alert(attributes);

         fetch(url)
         .then(res => res.json())
         .then(data => {
               
                    let son =  parent.querySelector('#product-list');  
                //  LOAD MORE     
                    son.insertAdjacentHTML('beforeend', data.html);

                    const loadMore = parent.querySelector('.load-more-btn');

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
    const button = e.target.closest('.load-more-btn');
    if (!button) return;

    e.preventDefault();

    showLoader();

    const type   = button.dataset.type;
    const page   = button.dataset.nextPage;
    const parent = button.closest('.product_vishwa_for_insert');

    console.log(parent); // ✅ will NOT be null

    fetchProducts(page, type, parent);

    setTimeout(() => {
        hideLoader();
    }, 200);
});

</script>

@endsection