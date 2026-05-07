@extends('frontend.main_master')
@section('user')


<style>
 .card-img-top {
    height: 80%;
    width: 80%;
    object-fit: cover;
    margin: auto;
    border-top-left-radius: calc(.25rem - 1px);
    border-top-right-radius: calc(.25rem - 1px);
}

.form-control{
  margin-bottom:0rem;
}





</style>

        <main class="main">
        	<div class="page-header text-center" style="background-image: url('{{ asset('frontend/assets/images/page-header-bg.jpg') }}')">
        		<div class="container">
        			<h1 class="page-title">Wishlist<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>                        
                        <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content">
                 <div class="container" >
                    <div class="products">
                       <div id="wishlist-container" class="row">

                                
                        </div> 
                    </div> 
            	</div><!-- End .container -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->


<!-- Modal -->
<div class="modal fade " id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered " role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"  id="closeModel">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body " style="display:flex; gap:2rem;">
                    <div class="card" style="width: 18rem;">
                        <img id="pimage" class="card-img-top" src="" alt="Card image cap">
                    </div>
        
                    <div class="card" style="width: 18rem;">
                        <ul class="list-group list-group-flush">
                            <li  class="list-group-item">Product <span id="pname"></span></li>
                            <li  class="list-group-item">Price <span id="pprice"></span> </li>
                            <li  class="list-group-item">Code <span id="pcode"></span></li>
                            <li  class="list-group-item">Category <span id="pcategory"></span></li>
                            <li  class="list-group-item">Brand <span id="pbrand"></span></li>
                              <li class="list-group-item">Stock: <span  id="aviable"></span> 
                                <span  id="stockout" ></span> 
                        </ul>
                    </div>

                               <div style="display:flex; flex-direction:column; width:25%; justify-content:center;">
                                       <div class="">
                                            <label for="exampleFormControlSelect1">Color</label>
                                            <select class="form-control pcolor" required id="exampleFormControlSelect1" name="color">
                                            
                                            </select>
                                        </div>  <!-- // end form group -->
                                          <div class="" id="sizeArea">
                                            <label for="exampleFormControlSelect1">Size</label>
                                            <select class="form-control psize"  required id="exampleFormControlSelect1" name="size">
                                            
                                            
                                            </select>
                                        </div>  <!-- // end form group -->

                                               <div class="">
                                                <label for="exampleFormControlInput1">Quantity</label>
                                                <input type="number" class="form-control pqty" id="exampleFormControlInput1" value="1" min="1" >
                                            </div> <!-- // end form group -->
                                  </div>           
                    </div>
     <input type="hidden" id="product_id">
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary"  onclick="addToCart()" >Add to Cart</button>
      </div>
    </div>
  </div>
</div>








@endsection