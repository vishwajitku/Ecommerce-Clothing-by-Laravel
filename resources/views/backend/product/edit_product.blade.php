@extends('backend.admin_master')
@section('admin')

<div class="content">
  
    <div class="container-xxl">
                                     <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('product.show') }}" class="btn btn-secondary" >
                                                Product
                                            </a>
                                        </div>

<div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0"></h5>
                                    </div><!-- end card header -->
        
                                    <div class="card-body">
                                        <form id="myFormVishwa" action="{{ route('product.edit.store' , $data->id ) }}" method="post" class="row g-3 needs-validation" 
                                          enctype="multipart/form-data"
                                        >
                                        @csrf
                                            <div class="col-md-4 position-relative">
                                                <label for="productname" class="form-label">Product Name</label>
                                                <input type="text" name="name" value="{{ $data->name }}" class="form-control" id="productname"  required="">
                                                
                                            </div>
                                            <div class="col-md-4 position-relative">
                                                         <label for="example-select" class="form-label">Category</label>
                                                        <select name="category_id" class="form-select" id="example-select" required>
                                                            <option value="" disabled selected >Select Category</option>                        
                                                            @foreach($categories as $category)
                                                              <option value="{{ $category->id }}" {{ $data->category_id == $category->id ? 'selected' : '' }} >{{ $category->category_name }}</option>                        
                                                            @endforeach  
                                                        </select>  
                                            </div>
                                            <div class="col-md-4 position-relative">
                                                         <label for="example-select" class="form-label">Subcategory</label>
                                                        <select name="subcategory_id" class="form-select" id="example-select" required>
                                                            <option value="" disabled selected >Select Subcategory</option>                        
                                                            @foreach($subcategories as $subcategory)
                                                              <option value="{{ $subcategory->id }}" {{ $data->subcategory_id == $subcategory->id ? 'selected' : '' }} >{{ $subcategory->subcategory_name }}</option>                        
                                                            @endforeach  
                                                        </select>  
                                            </div>



                                            <div class="col-md-4 position-relative">
                                                <label for="price" class="form-label">Price</label>
                                                <input type="text" value="{{ $data->price }}" name="price" class="form-control @error('price') is-invalid @enderror" id="price"  required="">
                                                @error('price')
                                                   <span class="text-danger">{{ $message }}</span> 
                                                @enderror                                               
                                            </div>
                                            
                                            <div class="col-md-4 position-relative">
                                                <label for="discount_price" class="form-label">Discount Price</label>
                                                <input type="text" value="{{ $data->discount_price }}" name="discount_price" class="form-control @error('discount_price') is-invalid @enderror" id="discount_price"  required="">                                                
                                                @error('discount_price')
                                                   <span class="text-danger">{{ $message }}</span> 
                                                @enderror                                              
                                            </div>


                                            <div class="col-md-4 position-relative">
                                                <label for="stock" class="form-label">Stock</label>
                                                <input type="text" value="{{ $data->stock }}" name="stock" class="form-control @error('stock') is-invalid @enderror" id="stock"  required="">                                                
                                                @error('stock')
                                                   <span class="text-danger">{{ $message }}</span> 
                                                @enderror
                                            </div>

                                            <div class="col-md-4 position-relative">
                                                <label for="Thumbnail" class="form-label">Thumbnail</label>
                                                <input id="image" type="file" name="thumbnail" class="form-control" id="Thumbnail">                                                

                                                <img id="showImage" src="{{ !empty($data->thumbnail) ? url($data->thumbnail)
                                                            : url('upload/no_image.jpg')  }}" class="float-start mt-3" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
                                                          alt="image profile">
                                            </div>

                                            <div class="col-md-4 position-relative">
                                                <label for="Thumbnail" class="form-label">Multi Image</label>
                                                <input id="multiimage" type="file" multiple name="multiimage[]" class="form-control" id="multiimage"  >                                                
                                              <div class="d-flex flex-wrap">
                                                    @foreach($multiImg as $multi)
                                                        
                                                        <div class="me-2  mt-3 text-center"> <!-- margin-right + margin-bottom + center -->
                                                               <label  for="flexCheck{{ $loop->index }}">
                                                                    <img  
                                                                        src="{{ !empty($multi->image) ? asset($multi->image) : asset('upload/no_image.jpg') }}"
                                                                        class="rounded"
                                                                        style="height:80px;width:80px; object-fit:cover;"
                                                                        alt="image profile"
                                                                    >
                                                                </label>    
                                                            <div class="form-check mt-1">
                                                                <input class="form-check-input" name="remove[]" type="checkbox" value="{{ $multi->id }}" id="flexCheck{{ $loop->index }}">
                                                                <label class="form-check-label" for="flexCheck{{ $loop->index }}">
                                                                    Remove
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                              </div>
                                                     <div class="row" id="preview_img">
                                                    
                                                           
                                                      </div>
                                             
          
                                            </div>

                                              <div class="col-md-4 position-relative">
                                                <label for="sku" class="form-label">Sku</label>
                                                <input type="text" value="{{ $data->sku }}" disabled name="sku" class="form-control " id="sku"  required="">                                                
                                             
                                            </div>
                                            

                                            <div class="col-md-6 position-relative">                                      
                                                <label for="short_description" class="form-label">Short Description</label>
                                                <textarea name="short_description"  class="form-control" id="short_description" placeholder="" required="">{{ $data->short_description}}</textarea>
                                            </div>
                                            <div class="col-md-6 position-relative">                                      
                                                <label for="shipping_and_returns" class="form-label">Shipping & returns</label>
                                                <textarea name="shipping_and_returns" class="form-control" id="shipping_and_returns" placeholder="" required="">{{ strip_tags($data->shipping_and_returns) }}</textarea>
                                            </div>

                            <div class="col-12">
                                      <label for="long_description" class="form-label">Long Description</label>
                                <div class="card">
                                    <div class="">
                                         <textarea name="description" id="description" style="display: none;"></textarea>
                                        <div id="quill-editor" style="height: 350px;">
                                           {!! $data->long_description !!}
                                      
                                        </div>
                                    </div>
                                </div>  
                            </div>

                            <div class="col-12">
                                      <label for="additional_information" class="form-label">additional_information</label>
                                <div class="card">
                                    <div class="">
                                         <textarea name="additional_information" id="additional_information" style="display: none;"></textarea>
                                        <div id="quill-additional-information" style="height: 200px;">
                                           {!! $data->additional_information !!}
                                      
                                        </div>
                                    </div>
                                </div>  
                            </div>

          
                     <div class="col-md-3 position-relative">                            
                             <input  {{ in_array('featured' , $data->badges ?? [] ) ? 'checked' : '' }} id="Featured" type="checkbox" name="badges[]" value="featured">
                             <label for="Featured" class="form-label"> Featured</label>
                     </div>
 
                     <div class="col-md-3 position-relative">                            
                             <input  {{ in_array('sale' , $data->badges ?? [] ) ? 'checked' : '' }} id="sale" type="checkbox" name="badges[]" value="sale">
                             <label for="Featured" class="form-label"> SALE</label>
                     </div>
                     <div class="col-md-3 position-relative">                           
                           <input  {{ in_array('limited_edition' , $data->badges ?? [] ) ? 'checked' : '' }} id="Limited Edition" type="checkbox" name="badges[]" value="limited_edition">
                           <label for="Limited Edition" class="form-label">Limited Edition</label>
                     </div>
                                            
                                            <div class="col-12">
                                                <button class="btn btn-primary" type="submit">Save</button>
                                            </div>
                                        </form>
                                    </div> <!-- end card-body -->
                                </div> <!-- end card-->
                            </div>


</div>
</div>


<!-- only mistake is  happening the is dont getting the form so i  use id ="myFormVishwa" then it worked  -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    document.querySelector('#myFormVishwa').onsubmit = function(e) {
        var description = document.querySelector('#description');
        if (description) {
    
            description.value = quill.root.innerHTML;
    
        } else {
            console.log("Textarea #description not found!");
        }
    };
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const quillAdditional = new Quill('#quill-additional-information', {
        theme: 'snow'
    });

    document.querySelector('#myFormVishwa').addEventListener('submit', function () {
        document.querySelector('#additional_information').value =
            quillAdditional.root.innerHTML;
    });

});
</script>




<script>
    document.getElementById('multiimage').addEventListener('change' , function(e){
         let preview = document.getElementById('preview_img');
          preview.innerHTML = '';

         Array.from(e.target.files).forEach(file =>{
            if(!file.type.startsWith('image/')) return;

            let reader =  new FileReader();

            reader.onload = function(event){
                let col  = document.createElement('div');
                col.classList.add( 'col-md-3' , 'mb-2' , 'mt-3');

                col.innerHTML = `
                   <img src="${event.target.result}" class="img-fluid rounded" style="height:80px;width:100px;object-fit:cover;" >
                `
                preview.appendChild(col);
            }


                 reader.readAsDataURL(file);


         })


    })
</script>



@endsection