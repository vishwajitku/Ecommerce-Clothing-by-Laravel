@extends('backend.admin_master')
@section('admin')

<div class="content">      
          
  <div class="container-xxl">

                                   <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('general.pages' , 'home') }}" class="btn btn-secondary" >
                                                Home
                                            </a>
                                            <a href="{{ route('testimonial.page') }}" class="btn btn-info" >
                                                Testimonial
                                            </a>
                                        </div>


<div class="">
       <div class="card border border-secondary">
            <div class="card-header bg-transparent border-secondary">                
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgrid">
                                Add testimonial
                        </button>
   
            </div>
            <div class="card-body text-secondary">                             
                      
                        <table
                            id="datatable"
                            class="table table-bordered dt-responsive table-responsive nowrap"
                          >
                            <thead>
                                <tr>
                                    <th>SI</th>
                                     <th>Image</th>
                                    <th>Name</th>
                                    <th>Title</th>
                                    <th>Position</th>
                                    <th>Content</th>                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($testimonials as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <img  src="{{ !empty($item->image) ? url($item->image)
                                                : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                          alt="image profile">
                                    </td>
                                   
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->position }}</td>
                                    <td>{{ Str::limit($item->content , 15, '..') }}</td>
                                    
                                    <td>
                                        <a
                                          data-bs-toggle="modal" data-bs-target="#editmodel"
                                            class="btn btn-primary edittestimonial"   data-id="{{ $item->id }}"
                                        >
                                            Edit
                                        </a>
                                        <a
                                          id="delete"
                                            href="{{ route('delete.testimonial', $item->id) }}"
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
         </div><!-- end card -->
    </div>



</div>
</div>



<!-- // Add banner  -->
            <div class="card-body">
                        <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">
                                        <form action="{{ route('testimonial.add.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3">
                                                <div >
                                                    <div>                                                                                                    
                                                       <label for="name" class="form-label">Name</label>
                                                        <input  required type="text" name="name" class="form-control" id="name">                                    
                                                                                
                                                            <label for="position" class="form-label mt-1">position</label>
                                                            <input required type="text" name="position" class="form-control" id="position">                                    
                                        
        
                                                       <label for="title" class="form-label">Title</label>
                                                        <input required type="text" name="title" class="form-control" id="title">                                    
                                                    
                                                        <label for="content" class="form-label mt-1">content</label>
                                                        <input required type="text" name="content" class="form-control" id="content">                                    

                                                        <label for="image_t" class="mt-2 form-label">Image</label>
                                                        <input  id="image_t" type="file" name="image" class="form-control generalChange"  >
                                                            <img id="showImage" src="{{ url('upload/no_image.jpg')  }}" class="float-start mt-3 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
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





<!-- <---------edit Banner -----------------  -->

 <div class="card-body">
                                        <div class="modal fade" id="editmodel" tabindex="-1" aria-labelledby="editmodel" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                
                                                    <div class="modal-body">
                                                        <form action="{{ route('testimonial.edit.store') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                            <div class="">
                                                            <div>
                                                              <label for="name" class="form-label">Name</label>
                                                              <input id="edit_name" required type="text" name="name" class="form-control" id="name">                                    
                                                                                
                                                              <label for="position" class="form-label mt-1">position</label>
                                                              <input required id="edit_position" type="text" name="position" class="form-control" id="position">                                    
                                        
        
                                                              <label for="title" class="form-label">Title</label>
                                                              <input required id="edit_title" type="text" name="title" class="form-control" id="title">                                    
                                                    
                                                              <label for="content" class="form-label mt-1">content</label>
                                                              <input required id="edit_content" type="text" name="content" class="form-control" id="content">                                    

                                                        
                                                              <input type="hidden" name="id" class="form-control" id="testimonial_edit_id">                                    

                                                                <label for="edit_image" class="mt-2 form-label">Image</label>
                                                                        <input   type="file" name="image" class="form-control generalChange"  >
                                                                            <img  id="fofow" src="{{ url('upload/no_image.jpg')  }}" class="float-start mt-3 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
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
</div>
</div>










<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
    
   document.addEventListener('click' , function(e){
         if(e.target.classList.contains('edittestimonial')){
            let id = e.target.getAttribute('data-id');

            fetch( `/testimonial/edit/${id}`, {
               method: "GET",
               headers:{
                   "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                   "Content-Type" : "application/json"
               }
    
            })
            .then(res => res.json())
            .then( data => {
               
               document.getElementById('edit_name').value = data.name;
               document.getElementById('edit_position').value = data.position;
               document.getElementById('edit_title').value = data.title;
               document.getElementById('edit_content').value = data.content;               

               document.getElementById('testimonial_edit_id').value = data.id;
               
                const imgedit = document.querySelector('#fofow');                
             
               if(data.image){             
                     imgedit.src = `/${data.image}`;
               }else{
                     imgedit.src = '/upload/no_image.jpg'; // public fallback
               }
            }

            )
         }
   });
</script>




@endsection