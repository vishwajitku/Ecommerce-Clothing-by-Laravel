@extends('backend.admin_master')
@section('admin')

<div class="content">      
          
  <div class="container-xxl">

                                   <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('product.variations.index')}}" class="btn btn-secondary" >
                                                Variation
                                            </a>
                                        </div>


  <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                    </div><!-- end card header -->
        
                                    <div class="card-body">
                                      <form class="row g-3" action="{{ route('product.variations.store') }}" method="POST">
                                           @csrf
                                            <div class="col-md-4">

                                                     <label for="Product_vari" class="form-label">Product</label>
                                                        <select name="product_id" class="form-select" id="Product_vari" required>
                                                            <option value="" disabled selected >Select Product</option>                        
                                                          @foreach($products as $product)
                                                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                                                            @endforeach  
                                                        </select>
                                            </div>
 

                                            <div class="col-md-4">
                                                <label for="validationDefault04" class="form-label">Price</label>
                                                <input type="number" name="price" class="form-control" id="validationDefault04"  required="">
                                            </div>

                                            <div class="col-md-4">
                                                <label for="validationDefault05" class="form-label">Stock</label>
                                                 <input type="number" name="stock" class="form-control" id="validationDefault05"  required="">
                                            </div>

                                        
 @foreach($attributes as $attribute)
    <div class="col-md-4">
        <div class="shadow-sm">
            <div class="">
                <label>{{ $attribute->name }}</label>

                <div class="d-flex flex-wrap gap-2 mt-1">
                    @foreach($attribute->values as $value)
                        <label class="text-dark border p-2 rounded-3">
                            <input 
                                type="checkbox" 
                                name="attributes[{{ $attribute->id }}][]" 
                                value="{{ $value->id }}" 
                                class="form-check-input me-1"
                            >
                            {{ $value->value }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endforeach
                                       
                                            <div class="col-12">
                                                <button class="btn btn-primary" type="submit">Save</button>
                                            </div>
                                        </form>
                                    </div> <!-- end card-body -->
                                </div> <!-- end card-->
                            </div>


</div>
</div>







@endsection()   