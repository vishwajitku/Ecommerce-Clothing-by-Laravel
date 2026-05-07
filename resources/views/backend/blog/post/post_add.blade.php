@extends('backend.admin_master')
@section('admin')


<div class="content">      
          
  <div class="container-xxl">
<div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                          <a href="{{ route('post.view') }}" class="btn btn-secondary">
                                                Post
                                            </a>

                        </div>                                 

<div class="">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Post</h5>
                                    </div><!-- end card header -->
        
                                    <div class="card-body">
                                        <form id="myFormVishwa" class="row g-3" action="{{ route('post.add.store') }}" method="post" enctype = "multipart/form-data" >
                                            @csrf
                                          
                                            <div class="col-md-9">
                                                <label for="validationDefault02" class="form-label">Tittle</label>
                                                <input type="text" name="post_title" class="form-control" id="validationDefault02"  required="">
                                            </div>

                        
                                                    <div class="col-md-3">
                                                        <label for="example-select" class="form-label">Category</label>
                                                        <select name="blog_category_id" class="form-select" id="example-select">
                                                            <option selected >Select Category</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                                        @endforeach

                                                        </select>
                                                    </div>
                       
                            <div class="col-12">
                                <div class="card">
                                    <div class="">
            <textarea name="description" id="description" style="display: none;"></textarea>
                                        <div id="quill-editor" style="height: 350px;">
                                           
                                      
                                        </div>
                                    </div>
                                </div>  
                            </div>

                    
                                            <div class="form-group mb-3 col-md-3">
                                                <label class="form-label">Thumbnail</label>
                                                <div class="col-lg-12 col-xl-12">
                                                    <input id="thumbnail" class="form-control generalChange" type="file" name="thumbnail">
                                                </div>

                                                 <img  src="{{ !empty($profileData->photo) ? url('upload/user_images/'. $profileData->photo)
                                                : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:100px;width:100px; border-radius:1%; object-fit:cover;"
                                                 alt="image profile">

                                            </div>
                             
                                                                                  <div class="col-md-4 position-relative">
                                                 <label for="multiimage" class="form-label">Multi Image</label>
                                                <input id="multiimage" type="file" multiple name="multiimage[]" class="form-control" id="multiimage"  >                                                
                                                  <div class="row" id="preview_img">
                                                        <img id="showImagemulti" src="{{ url('upload/no_image.jpg')  }}" class="float-start mt-3" style="height:80px;width:100px; border-radius:13px; object-fit:cover;"
                                                          alt="image profile">

                                                  </div>
                                            </div>
      

                    <div class="col-md-12 position-relative">
                            <input  id ="featured"  type="checkbox" name="featured" value="1"> 
                           <label for="featured" class="form-label">Featured</label>                            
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

@endsection