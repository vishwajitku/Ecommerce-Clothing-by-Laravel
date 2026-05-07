<!DOCTYPE html>
<html lang="en">


<!-- molla/index-6.html  22 Nov 2019 09:56:18 GMT -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Molla - Bootstrap eCommerce Template</title>
    <meta name="keywords" content="HTML5 Template">
    <meta name="description" content="Molla - Bootstrap eCommerce Template">
    <meta name="author" content="p-themes">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/assets/images/icons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('frontend/assets/images/icons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('frontend/assets/images/icons/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('frontend/assets/images/icons/site.html') }}">
    <link rel="mask-icon" href="{{ asset('frontend/assets/images/icons/safari-pinned-tab.svg') }}" color="#666666">
    <link rel="shortcut icon" href="{{ asset('frontend/assets/images/icons/favicon.ico') }}">
    <meta name="apple-mobile-web-app-title" content="Molla">
    <meta name="application-name" content="Molla">
    <meta name="msapplication-TileColor" content="#cc9966">
    <meta name="msapplication-config" content="{{ asset('frontend/assets/images/icons/browserconfig.xml') }}">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="{{ asset('frontend/assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css') }}">
    <!-- Plugins CSS File -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/owl-carousel/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/magnific-popup/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/plugins/jquery.countdown.css') }}">
    <!-- <----Bootstrap icon---->
     <link rel="stylesheet" href="{{ asset('bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
     <!-- Main CSS File -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/skins/skin-demo-7.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/demos/demo-7.css') }}">
    <!-- custom css  -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/vishwa_style.css') }}">
</head>

<body>
    <div class="page-wrapper">
       
    @include('frontend.body.header')
     
       @yield('user')

    @include('frontend.body.footer')

    </div><!-- End .page-wrapper -->
    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay"></div><!-- End .mobil-menu-overlay -->

   @include('frontend.body.mobile_menu')


<a href="{{ route('user.chat') }}" class="chat-float">
     <i class="bi bi-chat-right-text"></i>
</a>


<!-- Modal -->
<div class="modal fade"  id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" >
  <div class="modal-dialog modal-dialog-centered" role="document" >
    <div class="modal-content vishwa-model" >
      <div class="modal-body product_model_view_p  product-details_vishwa parnt_for_model p-3 p-md-5">
                <button type="button" class="close " data-dismiss="modal" aria-label="Close"    style="font-size: 3rem;">
          <span aria-hidden="true">&times;</span>
        </button>

            <div class="left-image d-flex justify-content-center align-items-center vishwa_mode_img_fix">
               <img id="wagemodelbox"src="upload/no_image.jpg" alt="image desc" >               
            </div>
             <div class="right-sde pl-5 d-flex flex-column  justify-content-center">                                          
                       <div><span class="text-dark font-weight-normal mr-2"> Name: </span><span id="product_name_vis"></span></div>                       
                       <div><span class="text-dark font-weight-normal mr-2 mt-2" >Price: </span><span id="price_vishwa"></span></div>
                       <div><span class="text-dark font-weight-normal mr-2 mt-1" >Category: </span><span id="category_vishwa"></span></div>
                       <div><span class="text-dark font-weight-normal mr-2 mt-1" >Stock: </span><span class="badge bg-white text-dark border" id="stock_vishwa"></span></div>
                       <div class="attributes_vishwa"></div>
                         <input type="hidden" id="model_product_id" value="">
                         <input type="hidden" id="variation_id" name="variation_id" value="">
                       <div class="product-details-action mt-1">
                              <a href="#" class="btn-product btn-cart  add_to_cart_v  mt-auto">add to cart</a>
                        </div>
             </div>
      </div>

        <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button> -->

    </div>
  </div>
</div>





    @include('frontend.body.popup')


    <!-- Plugins JS File -->
    <script src="{{ asset('frontend/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.hoverIntent.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/superfish.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
      <script src="{{ asset('frontend/assets/js/jquery.elevateZoom.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-input-spinner.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.plugin.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.countdown.min.js') }}"></script>
    
    <!-- Main JS File -->
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/demos/demo-6.js') }}"></script>
    
 <!-- load SweetAlert2 -->


<script src="{{ asset('build/sweetalert2.all.min.js') }}"></script>
<script>
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true
});
</script>

@if(session('message'))
<script>
Toast.fire({
    icon: "{{ session('alert-type') ?? 'info' }}",
    title: "{{ session('message') }}"
});
</script>
@endif







<!-- <-------------------------------------------------------pop up but only once not every time----------------------------- -->
<script>
    document.addEventListener('DOMContentLoaded' , function(){

        // check if  popup was alredy shown
        // const now  = new Date().getTime();
        // localStorage.setItem("newsletterPopupTime" , now);


        const lastShown = localStorage.getItem("newsletterPopupTime");
            const oneHour = 60 * 60 * 1000; // 1 hour

        const now = Date.now();



        if(!lastShown || (now - lastShown > oneHour)){
            setTimeout(function () {

                $.magnificPopup.open({
                    items: {
                        src: '#newsletter-popup-form'
                    },
                    type: 'inline'
                });      

            }, 2000);             

        
        localStorage.setItem("newsletterPopupTime" , now);


        }


    })


</script>












 <!-- <--------------------------------------------------search box ------------------------------------------- -->
<!-- <------------------------------------------------------ open close seach / seach full screen--------------------  -->

<script>
function openSearch() {
  document.getElementById("myOverlay").classList.add("show");
  const input = document.querySelector('.searchInput');

  document.body.style.overflow = "hidden";
      // focus after overlay becomes visible
    setTimeout(() => {
        input.focus();
    }, 100);

}

function closeSearch() {
  document.getElementById("myOverlay").classList.remove("show");
  document.body.style.overflow = "auto";
  document.getElementsByClassName("viswa_best")[0].value = "";
  document.getElementById("inner-div").innerHTML = "";

}
</script>




<script>

// When mouse enters .vishwa_header
$('.vishwa_header').on('mouseover', function() {
  $('.dropdown-toggle').css('color','#666');
  $('.header-center').css('background','black');
  $('.wishlist-link').css('color','#666');
    $('.header-11 .menu > li > a').css('color', 'black');
});

// When mouse leaves .vishwa_header
$('.vishwa_header').on('mouseout', function() {
  $('.dropdown-toggle').css('color','white');
  $('.wishlist-link').css('color','white');
  $('.header-center').css('background','#ffffff38');
    $('.header-11 .menu > li > a').css('color', 'white'); // back to default
});

</script>


<script  type="text/javascript">
  $(document).on('keyup' , '#search' , debounce);

  let debounceTimer;

  function debounce(){

            // If user presses Enter → submit form normally (simple search)
    if (event.key === "Enter") {
        return; // form will be submitted automatically
    }
    
    clearTimeout(debounceTimer)


    let query  = $(this).val().trim(); 

     debounceTimer =  setTimeout( function(){
        if(query.length > 0){

            seachbar(query);

        }else{
            $('#inner-div').empty(); // Clear when input is empty
        }
        console.log('working');
    }, 300);

  }

function seachbar(query){
    $('#inner-div').html('<li>Loading...</li>');

    $.ajax({
        url: "{{ route('searchbar') }}",
        type:'GET',
        data: {
            query: query
        },
        success:function(data){
            $('#inner-div').empty();
              console.log(data);
            if(data.length > 0){
      
                data.forEach(function(item){
                $('#inner-div').append(
                `
                    <div class="col-6 col-md-4 col-lg-2 mb-3">
                        <div class="item text-center">
                            <a href="/product/${item.id}/${item.slug}">
                            <img src="/${item.thumbnail}">
                            <p style="color:black;">${item.name}</p>
                            </a>
                        </div> 
                    </div>
                    `
                );
              })
            }else{
                $('#inner-div').append('<li>No results found</li>');

            }          
        },
        error:function(){
            $('#inner-div').html('<li style="color:red;">Error fetching results</li>');
        }
    })

}

</script>


<!-- <=======================================wishlist=========================================== -->
<script>
document.addEventListener('click', function (e) {
    const wishlistBtn = e.target.closest('.wishlist_fetch');
    if (!wishlistBtn) return;

    e.preventDefault();

    const product_id = wishlistBtn.dataset.productId;
    Addwishlist(product_id);
});



function Addwishlist(product_id){
    fetch("{{ route('add.wishlist') }}",{
       method: "POST",
       headers: {
          "Content-type" : "application/json",
          "X-CSRF-TOKEN" : "{{ csrf_token() }}"
       } ,
       body: JSON.stringify({
            product_id : product_id 
       })    
    })
    .then(res => res.json())
    .then( data => {           

       const messages = {
            login:   { icon: 'error',   title: 'Login first' },
            exists:  { icon: 'warning', title: 'Product already in wishlist' },
            added:   { icon: 'success', title: 'Added to wishlist' }
        };

        if (messages[data.status]) {
            Toast.fire(messages[data.status]);
        } else {
            console.log('not working');
        }

        
    })   
}
</script>


<!-- <---------- show all wishlist-------------------->
<script>
 // Get current path dynamically from Laravel
    window.currentPath = "{{ request()->path() }}";

    document.addEventListener('DOMContentLoaded' , function(e){
          e.preventDefault();  
          if(window.location.pathname === '/view/wishlist'){
              WishlistView();
          }              


    function WishlistView(){
         fetch("{{ route('wishlist.view.fetch')  }}")
         .then(res => res.json())
         .then(data => {
             let container  =  document.getElementById('wishlist-container');
             
             container.innerHTML = '';
             
             data.forEach(item => {
                 container.innerHTML += `
                        <div class="col-6 col-md-4 col-lg-3 col-xl-5col">

                            <div class="product product-7 text-center">
                                <figure class="product-media">
                                    
                                    <a href= "/product/${item.product.id}/${item.product.slug}">
                                        <img src="${item.product.thumbnail 
                                            ? '/' + item.product.thumbnail 
                                            : '/upload/no_image.jpg'}"
                                            class="product-image">
                                    </a>

                                  <button
                                      class="wishlist-remove"
                                      data-product="${item.product.id}"
                                      aria-label="Remove from wishlist">
                                      &times;
                                  </button>

                                    <div class="product-action">
                                        <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                    </div><!-- End .product-action -->
                                </figure><!-- End .product-media -->

                                <div class="product-body">
                                    <div class="product-cat">
                                        <a href="#">Clothing</a>
                                    </div><!-- End .product-cat -->
                                    <h3 class="product-title"><a href="product.html">${ item.product.name}</a></h3><!-- End .product-title -->
                                    <div class="product-price">
                                        <span class="new-price">${item.product.discount_price }</span>
                                        <span class="old-price">Was ${item.product.price }</span>
                                    </div><!-- End .product-price -->
                                </div><!-- End .product-body -->
                            </div><!-- End .product -->
                        </div><!-- End .col-sm-6 col-md-4 col-lg-3 -->
                 `
             })

         });  
    }          
    });
</script>


<!-- <----------------------------REMOVE WISHLIST ----------------------  -->

<script>
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.wishlist-remove');
    if (!btn) return;

    e.preventDefault();

    const productId = btn.dataset.product;

    fetch(`/wishlist/remove/${productId}`)
        .then(res => res.json())
        .then(data => {
          
            if (data.status === 'removed') {
                // Remove the card from DOM
                const card = btn.closest('.col-6');
                card.style.opacity = '0';
                setTimeout(() => card.remove(), 300);

                Toast.fire({
                    icon: 'success',
                    title: 'Removed from wishlist'
                });
            }
        })
        .catch(err => console.error(err));
});

</script>


<!-- >==================================================CART ==================================================  -->
<!-- <-------------------------------------------------showing mini cart----------------------------------------------  -->
<script>
    function showLoader() {
    document.getElementById('product-loader')?.classList.remove('d-none');
    }
    function hideLoader() {
        document.getElementById('product-loader')?.classList.add('d-none');
    }
    
    function showCart(){
        
        showLoader()

        fetch('/get/cart')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            
              if(data.status && data.status == 'fail'){
                  
                  hideLoader()   
                     document.querySelector('#cart-mini').innerHTML = `
                     <div class="text-center py-5">
                            <div class="card shadow-sm border-0 mx-auto" style="max-width: 400px;">
                                <div class="card-body" style="width: 100%;">
                                    <div class="mb-3">
                                        <i class="fas fa-shopping-cart fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="fw-bold mb-2">Your Cart is Waiting 🛒</h5>
                                    <p class="text-muted mb-3">
                                        Please login to view your cart items and continue shopping.
                                    </p>
                                    <a href="/login" class="btn btn-primary px-4">
                                        Login Now
                                    </a>
                                </div>
                            </div>
                        </div>
                     
                     `;
                  return;
              }
              
             hideLoader()   
             html = 
             ` 
                ${  data.cartItems.map(item => 
                       `                            
                          <div class="main_row_update">
                               <div class="product">
                                        <div class="product-cart-details">
                                            <h4 class="product-title">
                                                <a href="/product/${item.product.id}/${item.product.slug}">${item.product.name}</a>
                                                         ${item.variation ? 
                                                                 item.variation.variation_values.map(itemInner =>
                                                                       `
                                                                        <span class="badge bg-white text-dark border">
                                                                             ${itemInner.attribute_value.value}
                                                                        </span>
                                                                       `
                                                                ).join('')
                                                        : ''}
                                            </h4>

                                            <span class="cart-product-info">
                                                <span class="cart-product-qty">${item.qty}</span>
                                                x ${item.discount_price ? item.discount_price : item.price}
                                            </span>
                                        </div><!-- End .product-cart-details -->

                                        <figure class="product-image-container">
                                            <a href="product.html" class="product-image">
                                                <img src="/${item.product.thumbnail}" alt="product">
                                            </a>
                                        </figure>
                                            <div class="product-cart-details">                                            
                                                <button data-id="${item.id}" class="btn-remove remove_cart_item">
                                                    <i class="icon-close"></i>
                                                </button>
                                            </div>
                                   </div>

                            </div>
                            `

             ).join('')}
                    
             `

             //console.log(data);
             
              document.querySelector('#cart-mini').innerHTML = html;
              document.querySelector('.cart-total-price').innerHTML = '$'+data.cartTotal;

              if(data.count <= 0){
                      document.querySelector('.cart-count').classList.add('d-none');
              }else{
                     document.querySelector('.cart-count').classList.remove('d-none');
                     document.querySelector('.cart-count').innerHTML = data.count;
              }
              
        

             


           // console.log(data); // use your data here
        })
        .catch(error => {
            console.error('Fetch error:', error);
        });


    }

    showCart();
    // document.querySelector('#cart-icon').addEventListener('mouseenter', showCart);

</script>



<!-- <--------------------------------------------------Add to cart ---------------------------------------------  -->
<script>
  
document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (e) {

        const btn = e.target.closest('.add_to_cart_v');
        if (!btn) return; // not our button

        e.preventDefault();

        
        let parent  =  btn.closest('.product-details_vishwa');
            
        // console.log(parent);


        let product_id   = parent.querySelector('#model_product_id')?.value || null;

        
        let variation_id = parent.querySelector('#variation_id')?.value || null;

        let check_attribute = parent.querySelector('.attributes_vishwa');

        if (check_attribute && check_attribute.innerHTML.trim() !== '') {
            if (product_id !== null && variation_id === null) {
                Toast.fire({
                    icon: 'warning',
                    title: 'please select attributes'
                });
                return;
            }
        }

        AddToCart(product_id, variation_id);
    });

});


function AddToCart(product_id , variation_id){
    fetch("{{ route('add.cart') }}",{
       method: "POST",
       headers: {
          "Content-type" : "application/json",
          "X-CSRF-TOKEN" : "{{ csrf_token() }}"
       } ,
       body: JSON.stringify({
            product_id : product_id,
            variation_id : variation_id,
            qty : 1 
       })    
    })
    .then(res => res.json())
    .then( data => {
         //reseting cart           
         showCart();
        $('#exampleModalCenter').modal('hide');

       const messages = {
            login:   { icon: 'error',   title: 'Login first' },
            added:   { icon: 'success', title: 'Added to Cart' }
        };

        if (messages[data.status]) {        
            Toast.fire(messages[data.status]);
        } else {
            console.log('not working');
        }

        
    })   
}
</script>

<!-- <------------------------ showing product model for cart ------------------------------------>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (e) {

        const btn = e.target.closest('.add_to_cart_vm');
        if (!btn) return; // not our button → exit

        e.preventDefault();

        // parent container (modal / wrapper)
        const parent = document.querySelector('.parnt_for_model');
        if (!parent) return;

        // empty previous data
        parent.querySelector('#product_name_vis').innerText = '';
        parent.querySelector('#price_vishwa').innerText = '';
        parent.querySelector('#category_vishwa').innerText = '';
        parent.querySelector('#variation_id').value = '';

        // get product id from clicked button
        const product_id = btn.dataset.product;

        // call your function
        VariationModel(product_id);
    });

});



function VariationModel(product_id){
    fetch("{{ route('variation.product.model') }}",{
       method: "POST",
       headers: {
          "Content-type" : "application/json",
          "X-CSRF-TOKEN" : "{{ csrf_token() }}"
       } ,
       body: JSON.stringify({
            product_id : product_id,
       })    
    })
    .then(res => res.json())
    .then( data => {           
        console.log(data);
           let parent = document.querySelector('.parnt_for_model'); // parent class / id
           parent.querySelector('#product_name_vis').innerText = data.product.name;          
           parent.querySelector('#price_vishwa').innerText = '$'+data.product.discount_price ?? '$'+data.product.price;
           parent.querySelector('#category_vishwa').innerText = data.product.category;                   
           

           
           if(data.product.stock   > 0){
                const stockEl = parent.querySelector('#stock_vishwa');
                stockEl.innerText = 'In stock';               
           }else{               
                const stockEl = parent.querySelector('#stock_vishwa');
                stockEl.innerText = 'Out of stock';
               

           }           
           parent.querySelector('#wagemodelbox').src = '/'+data.product.thumbnail;        
           parent.querySelector('#model_product_id').value = data.product.id;        
        
           let html = '';
           const attrs = data.groupedAttribute;
           for(let attr in attrs){
              html += `<span class="text-dark font-weight-normal mr-2 mt-2" >${attr}: </span>`
                for(let id  in attrs[attr]){
                    html +=`
                    
                    <label>
                       <input class="attr-radio" type="radio" name="attribute[${attr}]" value="${id}">
                        <span class="attr-label mt-1">${attrs[attr][id]}</span>                        
                    </label>
                    
                    `;
                }
              html += `<br>`  
           }

            parent.querySelector('.attributes_vishwa').innerHTML = html;
   
    })   
}
</script>



<!-- <----------------------changing price and stock in model product ---------  -->
<script>
   document.addEventListener('DOMContentLoaded' , function(){
                document.addEventListener('change', function(e){
                  
                        if (!e.target.classList.contains('attr-radio')) return;

                        fetchVariation();
                });

          function fetchVariation(){
               let selectedAttributes = {}

               document.querySelectorAll('.attr-radio:checked').forEach(el =>{
                 let attrName = el.name.match(/\[(.*?)]/)[1];
                  selectedAttributes[attrName] = parseInt(el.value);
               });
           
               let parent = document.querySelector('.parnt_for_model'); // parent class / id

               let product_id = parent.querySelector('#model_product_id').value;
              
            //    console.log(selectedAttributes);

            fetch("{{ route('product.get.variation') }}" , {
               method: "POST",
               headers:{
                  "Content-type" : "application/json",
                  "X-CSRF-TOKEN" : "{{ csrf_token()}}"
               },
               body: JSON.stringify({
                  product_id: product_id,
                  attributes: selectedAttributes
               })
            })
            .then(res => res.json())
            .then(data =>{
                if(data.success == true){
                          console.log(data);
                           parent.querySelector('#price_vishwa').innerText = '$'+data.price;                          
                           parent.querySelector('#variation_id').value = data.variation_id;
                           if(data.stock > 0){
                                    const stockEl = parent.querySelector('#stock_vishwa');
                                    stockEl.innerText = 'In stock';                                
                            }else{                                
                                    const stockEl = parent.querySelector('#stock_vishwa');
                                    stockEl.innerText = 'Out of stock';                        
                            }                                      
                           
                }else{
                    console.log('error in Fetch by vishwa')
                }
            })
          }


   });
</script>

<!-- <-------------------------------- delete cart ----------------------------------  -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove_cart_item');
        if (!btn) return;

        e.preventDefault();

        const cartItemId = btn.dataset.id;
        if (!cartItemId) return;

        fetch(`/cart/remove/${cartItemId}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // remove cart row from DOM
                btn.closest('.main_row_update').remove();
                
                grand_total_calculation();
                showCart()

                Toast.fire({
                    'icon' : 'success',
                    'title' : data.message
                })
                      
            } 
        })
        .catch(err => {
            console.error(err);
            
        });
    });

});
</script>

<!-- <----------------------------------------  increment and decrement quantity -------------------------------  -->
<script>
    document.addEventListener('DOMContentLoaded' , function(){
         document.querySelectorAll('.cart-qty').forEach(function(input){
               input.addEventListener('change' , function(){
                   
                  let qty = this.value;
                  let cart_id = this.dataset.cartId;
                  let row  =  this.closest('.main_row_update');
                let variation_id = row.querySelector('.vari-id-vishwa')?.dataset?.variation ?? null;
                let product_id = row.querySelector('.product_info_vis')?.dataset?.productId ?? null;
                
                

                  if(qty < 1){
                       this.value = 1;
                       return;
                  }

                  updateCartQty(cart_id , qty , input ,variation_id , product_id)

               })
         })

         function updateCartQty(cart_id , qty , input , variation_id , product_id){
            
               fetch("{{route('cart.update.qty') }}" , {
                method : 'POST',
                headers: {
                    'X-CSRF-TOKEN' : "{{ csrf_token() }}",
                    'Content-type' :  "application/json"
                 },
                body : JSON.stringify({
                    cart_id: cart_id,
                    qty: qty,
                    variation_id : variation_id,
                    product_id:   product_id
                })
               })
               .then( res => res.json())
               .then(data => {
                  if(data.success){

                   grand_total_calculation();             
                        let row  =  input.closest('.main_row_update');
                        if(row){
                             let subtotal =  row.querySelector('.total-col')                        
                              subtotal.innerText = '$'+ data.cartItem.subtotal;

                                Toast.fire({
                                    icon: 'success',
                                    title : data.message
                                })
                        }
                 
                        
                  }
                  if(!data.success){    
                    
                    Toast.fire({
                        icon: 'error',
                        title : data.message
                    })
                    
                    }
                  
               })
               .catch(err => {
                 console.log(err);
               })
         }
    })

</script>

<!-- // <------------------------------- Coupon---------------------------------------------  -->
<script>
  document.addEventListener('DOMContentLoaded' ,  function(){

    
        // let coupon  = document.querySelector('#couponForm');
        let coupon_append  = document.querySelector('.cart-discount');
       

        document.addEventListener('submit' , function(e){

            if (e.target && e.target.id === 'couponForm') {
               e.preventDefault();
 
                const coupon = e.target;
   
                const formData = new FormData(coupon); 
            

            fetch("{{ route('coupon.availabilty') }}" , {
                method: 'POST',
                headers :{
                    'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {         
                if(data.status){
                   coupon.style.display = 'none'; 

                   coupon_append.innerHTML =`
                         <div class="coupon-box">
												<div class="coupon-info">
													<span class="coupon-label">Coupon Applied</span>
													<strong class="coupon-code">${data.code}</strong>
												</div>

												<button class="remove-coupon-btn" type="button">
													✕ Remove
												</button>
						</div>
                   `
                 
                   

                   grand_total_calculation();
                   Toast.fire({
                    icon: 'success',
                    title: data.message
                   })
                   
                }

                if(!data.status){

                   Toast.fire({
                    icon: 'error',
                    title: data.message
                   })

                }
               
            })
            .catch(err =>{
                console.log(err);
            })
        }

        })
    
  });
</script>
    
<!-- <--------------------------------------- grad total each time-----------------  -->
 <script>

         function grand_total_calculation(){
            fetch("{{ route('total.calculation') }}")
            .then( res => res.json())
            .then( data => {
                console.log(data);

                // Coupon discount handling
                if (data.discount !== undefined && data.discount !== null) {

                    let discountCharge = '';

                    if (data.discount == 0) {
                        discountCharge = '$' + data.discount;
                    } else {
                        discountCharge = '-$' + data.discount;
                    }

                    let couponDiscountElem = document.querySelector('.coupon_discount');
                    if (couponDiscountElem) {
                        couponDiscountElem.innerHTML = discountCharge;
                    }
                }

                // Remove coupon (last coupon removed)
                if (data.status === 'remove_last_coupone') {
                    let removeCouponBtn = document.querySelector('.remove-coupon-btn');
                    if (removeCouponBtn) {
                        removeCouponBtn.click();
                    }
                }

                // Minimum cart value not met
                if (data.status === 'min_value') {

                    let removeCouponBtn = document.querySelector('.remove-coupon-btn');
                    if (removeCouponBtn) {
                        removeCouponBtn.click();
                    }

                    Toast.fire({
                        icon: 'error',
                        title: data.message
                    });

                    return;
                }


                   // Get all elements once
                        let shippingTitle = document.querySelector('.shpping_chages_v_title');
                        let shippingValue = document.querySelector('.shpping_chages_v');
                        let grandTotalElem = document.querySelector('.grand_total_calculation');
                        // let couponDiscountElem = document.querySelector('.coupon_discount');                    
                        let grandSubtotalElem = document.querySelector('.grand_subtotal');

                        // Update shipping safely
                        if (shippingTitle && shippingValue) {
                            if (data.shipping_charges == 0) {
                                shippingTitle.innerText = 'Free shipping';
                                shippingValue.innerText = '$' + data.shipping_charges;
                            } else {
                                shippingTitle.innerText = 'Shipping charges';
                                shippingValue.innerText = '+$' + data.shipping_charges;
                            }
                        }

                        // Update grand total safely
                        if (grandTotalElem) {
                            grandTotalElem.innerText = '$' + data.total;
                        }

                        // Update coupon discount safely
                        // if (couponDiscountElem) {
                        //     couponDiscountElem.innerHTML = '$' + data.discount_charge; // use innerHTML if needed
                        // }

                        // Update grand subtotal safely
                        if (grandSubtotalElem) {
                            grandSubtotalElem.innerText = '$' + data.subtotal;
                        }
        
                
                })
         }


         document.addEventListener('DOMContentLoaded', function () {
            grand_total_calculation(); // initial load
          });


 </script>

<!-- <------------------------------------- remove coupon ----------------------------->
 <script>
    document.addEventListener('click' , RemoveCoupon);
    function RemoveCoupon(e){
        $input  =  e.target.classList.contains('remove-coupon-btn');
        if(!$input) return;

        fetch("{{ route('remove.coupon') }}")
        .then(res => res.json())
        .then( data => {
            if( data.status ){
                 grand_total_calculation();
                document.querySelector('.cart-discount').innerHTML = `
                                <form id="couponForm">
			            					<div class="input-group">
				        						<input type="text" name="code" class="form-control" required placeholder="coupon code">
				        						<div class="input-group-append">
													<button class="btn btn-outline-primary-2" type="submit"><i class="icon-long-arrow-right"></i></button>
												</div><!-- .End .input-group-append -->
			        						</div><!-- End .input-group -->
			            				</form>
                `
              
                Toast.fire({
                    icon: 'success',
                    title: data.message
                })
            }
        })
    }
 </script>

 
<!-- <--------------------------------------------- Checkout page -------------------------------  -->
 
<script>

function selectPayment(method){
           	document.querySelector('#payment_method').value = method;
}

document.getElementById('checkoutForm').addEventListener('submit' , function(e){
  
	let method =  document.querySelector('#payment_method').value;

	if(!method){
		e.preventDefault();  // stps form here
		Toast.fire({
			icon: 'warning',
			title: 'Please select payment method'
		});
	}
});

</script>



</body>
</html>