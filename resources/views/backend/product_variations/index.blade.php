@extends('backend.admin_master')
@section('admin')

@push('datatable_css')
       @include('backend.scripts.datatable_css')
@endpush

@push('datatable_script')
       @include('backend.scripts.data-scripts')
@endpush




<div class="content">
  
    <div class="container-xxl">
        <!-- Datatables  -->
                                 <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('product.variaition.add')}}" class="btn btn-secondary" >
                                                Add Variation
                                            </a>
                                        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        
 @error('price')
<div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
    {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@enderror

@error('stock')
<div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
    {{ $message }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@enderror

                        <h5 class="card-title mb-0"></h5>
                    </div>
                    <!-- end card header -->

                    <div class="card-body">
                        <table
                            id="datatable"
                            class="table table-bordered dt-responsive table-responsive nowrap"
                        >
                            <thead>
                                <tr>
                                   <th>SI</th>
                                    <th>Product</th>
                                    <th>Attributes</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($variations as $key => $variation)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $variation->product->name }}</td>
                                        <td>
                                            @foreach($variation->values as $val)
                                                <span class="badge bg-info"> {{ $val->value }}</span>
                                            @endforeach
                                        </td>
                                        <td>₹{{ $variation->price }}</td>
                                        <td>{{ $variation->stock }}</td>
                                        <td>
                                            <a
                                                data-bs-toggle="modal" data-bs-target="#editmodel"
                                                class="btn btn-primary editcats"   data-id="{{ $variation->id }}"
                                                >
                                                Edit
                                            </a>
                                            <a id="delete"
                                                            href="{{ route('product.variations.delete', $variation->id) }}"
                                                            class="btn btn-danger"
                                                        >
                                                Delete
                                            </a>
                                                    </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



                          <div class="card-body">
                                        <div class="modal fade" id="editmodel" tabindex="-1" aria-labelledby="editmodel" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                
                                                    <div class="modal-body">
                                                        <form action="{{ route('product.variations.update') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    
                                                                    <!-- hidden field  -->
                                                                     <input name="variation_id" id="variation_id" type="hidden">
                                                                    
                                                                     <div>
                                                                        <h6 id="product_vEdit" class=" mb-0 fw-bold"></h6>
                                                                        <span id="variation_valuesEdit" class="badge bg-info"></span>
                                                                     </div>
                                                                        
                                                            
                                                                    
                                                                        <label for="priceEdit" class="form-label mt-2">Price</label>
                                                                        <input required type="text" name="price" class="form-control" id="priceEdit" >
                                                                        
                                                                   
                                                                        <label for="stockEdit" class="form-label mt-2">Stock</label>
                                                                        <input required type="text" name="stock" class="form-control" id="stockEdit" >
                                                                        
                                                                   

                                                                </div><!--end col-->
                                                  
                                                                <!--end col-->
                                                                <!--end col-->
                                                                <div class="col-lg-12">
                                                                    <div class="hstack gap-2 justify-content-end">
                                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                                    </div>
                                                                </div><!-- end col -->
                                                            </div><!-- end row -->
                                                        </form> <!-- end form -->
                                                    </div> <!-- end modal body -->
                                                </div> <!-- end modal content -->
                                            </div>
                                        </div>
                         </div>

 
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
   document.addEventListener('click' , function(e){
         if(e.target.classList.contains('editcats')){
            let id = e.target.getAttribute('data-id');

            fetch( `/admin/product-variations/edit/${id}`, {
               method: "GET",
               headers:{
                   "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                   "Content-Type" : "application/json"
               }
    
            })
            .then(res => res.json())
            .then( data => {
                console.log(data);
               document.getElementById('priceEdit').value = data.price;
               document.getElementById('stockEdit').value = data.stock;
               document.getElementById('product_vEdit').innerText = data.product.name;
        
                let html = '';
                data.variation_values.forEach(item => {
                    html += `${item.attribute_value.value} `;
                });
               document.getElementById('variation_valuesEdit').innerText = html;
    
               document.getElementById('variation_id').value = data.id;

           
            }

            )
         }
   });
</script>



<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(alert => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000); // 3 seconds
});
</script>



@endsection