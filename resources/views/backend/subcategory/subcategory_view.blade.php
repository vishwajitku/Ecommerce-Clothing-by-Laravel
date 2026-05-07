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
                                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgrid">
                                                Add Subcategory
                                            </button>
                                        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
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
                                     <th>Image</th>
                                    <th>Subcategory</th>
                                    <th>Category</th>
                                    <th>Slug</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subcategories as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <img  src="{{ !empty($item->image) ? url($item->image)
                                                : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                          alt="image profile">
                                    </td>
                                   
                                    <td>{{ $item->subcategory_name }}</td>
                                    <td>{{ $item->category->category_name }}</td>
                                    <td>{{ $item->subcategory_slug }}</td>
                                    
                                    <td>
                                        <a
                                          data-bs-toggle="modal" data-bs-target="#editmodel"
                                            class="btn btn-primary editcats"   data-id="{{ $item->id }}"
                                        >
                                            Edit
                                        </a>
                                        <a
                                          id="delete"
                                            href="{{ route('delete.subcategory', $item->id) }}"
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
                                        <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                
                                                    <div class="modal-body">
                                                        <form action="{{ route('subcategory.add.store') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    <div>
                                                                        <label for="category" class="form-label">Subcategory</label>
                                                                        <input required type="text" name="subcategory_name" class="form-control" id="category" placeholder="Enter category">
                                                    <div>
                                                        <label for="example-select" class="mt-2 form-label">Category</label>
                                                        <select name="category_id" class="form-select" id="example-select" required>
                                                            <option value="" disabled selected >Select Category</option>                        
                                                            @foreach($categories as $category)
                                                              <option value="{{ $category->id }}">{{ $category->category_name }}</option>                        
                                                            @endforeach  
                                                        </select>
                                                    </div>

                                                                        <label for="category" class="mt-2 form-label">Image</label>
                                                                        <input  id="image" type="file" name="image" class="form-control" id="category" placeholder="Enter category">
                                                                         <img id="showImage" src="{{ !empty($profileData->image) ? url('upload/user_images/'. $profileData->image)
                                                                            : url('upload/no_image.jpg')  }}" class="float-start mt-3" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
                                                                            alt="image profile">
                                                                          
                                                                    </div>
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

                         
                          <div class="card-body">
                                        <div class="modal fade" id="editmodel" tabindex="-1" aria-labelledby="editmodel" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                
                                                    <div class="modal-body">
                                                        <form action="{{ route('subcategory.edit.store') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    <div>
                                                                        <label for="subcategory" class="form-label">subcategory</label>
                                                                        <input required type="text" name="subcategory_name" class="form-control" id="subcategory_edt_name" placeholder="Enter category">
                                                                        <input  type="hidden" id="subcategory_edt_id" name="subcat_id">

                                                    <div>
                                                        <label for="example-select" class="mt-2 form-label">Category</label>
                                                        <select name="category_id" class="form-select" id="example-selectEdit">
                                                            @foreach($categories as $category)
                                                              <option value="{{ $category->id }}">{{ $category->category_name }}</option>                        
                                                            @endforeach  
                                                        </select>
                                                    </div>


                                                                          <label for="subcategory" class="mt-2 form-label">Image</label>
                                                                        <input  id="imageEdit" type="file" name="image" class="form-control" id="subcategory" placeholder="Enter category">
                                                                         <img id="showImageEdit" src="{{ !empty($profileData->image) ? url('upload/user_images/'. $profileData->image)
                                                                            : url('upload/no_image.jpg')  }}" class="float-start mt-3" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
                                                                            alt="image profile">
                                                                    </div>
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

            fetch( `/subcategory/edit/${id}`, {
               method: "GET",
               headers:{
                   "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                   "Content-Type" : "application/json"
               }
    
            })
            .then(res => res.json())
            .then( data => {
               document.getElementById('subcategory_edt_name').value = data.subcategory_name;
               document.getElementById('subcategory_edt_id').value = data.id;
               document.getElementById('example-selectEdit').value = data.category_id; // category ID

                const imgedit = document.getElementById('showImageEdit');

               if(data.image){             
                     imgedit.src = data.image;
               }else{
                     imgedit.src = '/upload/no_image.jpg'; // public fallback
               }
            }

            )
         }
   });
</script>



@endsection