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

                                   <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('general.pages' , 'home') }}" class="btn btn-secondary" >
                                                Home
                                            </a>
                                            <a href="{{ route('testimonial.page') }}" class="btn btn-info" >
                                                Testimonial
                                            </a>
                                            <a href="{{ route('admin.about.us') }}" class="btn btn-info" >
                                                About us
                                            </a>
                                            <a href="{{ route('admin.contact.us') }}" class="btn btn-info" >
                                                Contact us
                                            </a>
                                            <a href="{{ route('admin.faq') }}" class="btn btn-info" >
                                                FAQ
                                            </a>
                                            <a href="{{ route('top.banner') }}" class="btn btn-info" >
                                                Top Banners
                                            </a>
                                            <a href="{{ route('popup') }}" class="btn btn-info" >
                                                Pop Up
                                            </a>
                                        </div>



<div class=" mt-3">
    <form action="{{ route('genenal.page.store' , 'home') }}" method="POST" enctype="multipart/form-data">
         @csrf
     <div class="card border border-primary">
            <div class="card-header bg-transparent border-primary">
                <h4 class="card-title mb-0 text-primary">Header</h4>
            </div>
            <div class="card-body text-primary row g-3">
            
                <div class="col-md-3">
                    <label for="validationDefault01" class="form-label">Phone</label>
                    <input type="text" value="{{ $data->phone}}"  name="phone" class="form-control" id="validationDefault01"  required="">
               </div>
                <div class="col-md-3">
                    <label for="validationDefault01" class="form-label">Instagram_link</label>
                    <input type="text" value="{{ $data->instagram_link}}" name="instagram_link" class="form-control" id="validationDefault01"  >
               </div>
                <div class="col-md-3">
                    <label for="validationDefault01" class="form-label">Facebook_link</label>
                    <input type="text" value="{{ $data->facebook_link}}" name="facebook_link" class="form-control" id="validationDefault01"  >
               </div>
                <div class="col-md-3">
                    <label for="validationDefault01" class="form-label">Youtube_link</label>
                    <input type="text" value="{{ $data->youtube_link}}" name="youtube_link" class="form-control" id="validationDefault01"  >
               </div>
                <div class="col-md-3">
                    <label for="validationDefault01" class="form-label">Twitter_link</label>
                    <input type="text" value="{{ $data->twitter_link}}" name="twitter_link" class="form-control" id="validationDefault01"  >
               </div>
                <div class="col-md-3">
                    <label for="validationDefault0" class="form-label">pinterest_link</label>
                    <input type="text" value="{{ $data->other_link}}" name="other_link" class="form-control" id="validationDefault01"  >
               </div>
                <div class="col-md-3">
                    <label for="validationDefault0" class="form-label">Logo</label>                                                
                        <input id="image" type="file" name="logo" class="form-control">                                                
                        <img id="showImage" src="{{ !empty($data->logo) ? asset($data->logo) : 'upload/no_image.jpg'}}" class="float-start mt-3" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" alt="image profile">

               </div>
                <!-- <div class="col-md-3">
                    <label for="validationDefault0" class="form-label">Home Slider</label>
                    <input id="multiimage" type="file" multiple name="home_slider[]" class="form-control"  >                                                
                        <div class="row" id="preview_img">
                           
                            @foreach($slider_images as $item)
                                  @if($item->section === 'home_slider')      
                                    <img id="showImagemulti" src="{{ !empty($item->image) ? asset($item->image) : 'upload/no_image.jpg'}}" class="float-start mt-3" style="height:80px;width:100px; border-radius:13px; object-fit:cover;"
                                        alt="image profile">
                                   @endif
                               @endforeach                      
                        </div>
               </div> -->



            </div>
      </div><!-- end card -->

<div class="">
       <div class="card border border-secondary">
            <div class="card-header bg-transparent border-secondary">                
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgrid">
                                Add Banner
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
                                    <th>Title</th>
                                    <th>subtitle</th>
                                    <th>Link</th>
                                    <th>Order</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($banner as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <img  src="{{ !empty($item->image) ? url($item->image)
                                                : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                          alt="image profile">
                                    </td>
                                   
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->subtitle }}</td>
                                    <td>{{ $item->link }}</td>
                                    <td>
                                          <span class="badge bg-secondary">{{ $item->order }}</span>                                    
                                    </td>
                                    
                                    <td>
                                        <a
                                          data-bs-toggle="modal" data-bs-target="#editmodel"
                                            class="btn btn-primary editbanner"   data-id="{{ $item->id }}"
                                        >
                                            Edit
                                        </a>
                                        <a
                                          id="delete"
                                            href="{{ route('delete.banner', $item->id) }}"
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








<!-- <-------------------------------------- footer costumized-------------------------------------  -->
      <div class="card border border-primary">
            <div class="card-header bg-transparent border-primary">
                     <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgridForFooter">
                                Add Footer info
                     </button>
            </div>
            <div class="card-body text-primary row g-3">            
                        <table
                            id="datatable"
                            class="table table-bordered dt-responsive table-responsive nowrap"
                          >
                            <thead>
                                <tr>
                                    <th>SI</th>                                     
                                    <th>Section</th>                                     
                                    <th>Title</th>                                    
                                    <th>Link</th>                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($footer_infos as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>                                                                       
                                    <td>{{ $item->section }}</td>                                    
                                    <td>{{ Str::limit($item->title , 40 ) }}</td>                                    
                                    <td>{{ Str::limit($item->link , 10 ) }}</td>
                                                                        
                                    <td>
                                        <a
                                          id="delete"
                                            href="{{ route('delete.footerInfo', $item->id) }}"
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


















                                   <div class="col-12">
                                                <button class="btn btn-primary" type="submit">Save</button>
                                            </div>
           
   </form>   
</div>



























<!-- <--------- Add footer info --------------------------------------------  -->
             <div class="card-body">
                        <div class="modal fade" id="exampleModalgridForFooter" tabindex="-1" aria-labelledby="exampleModalgridForFooter" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">
                                        <form action="{{ route('footer.info.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="">
                                                    <div>
                                                        <label for="title" class="form-label">Title</label>
                                                        <input required type="text" name="title" class="form-control" id="title">                                                                                            

                                                        <label for="link" class="form-label mt-1">Link</label>
                                                        <input required type="text" name="link" class="form-control" id="link">                                    


                                                     <label for="c_type" class="form-label">Type</label>
                                                        <select id="section" name="section" class="form-select" required>
                                                            <option value="">Select Type</option>          
                                                            <option value="about"  >About</option>              
                                                            <option value="useful_link"  >Useful Link</option>
                                                            <option value="customer_service"  >Customer Service</option>
                                                            <option value="myaccount"  >My Account</option>                                                            
                                                       </select>


                                                            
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










<!-- // Add banner  -->
            <div class="card-body">
                        <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">
                                        <form action="{{ route('banner.add.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="">
                                                    <div>
                                                        <label for="title" class="form-label">Title</label>
                                                        <input required type="text" name="title" class="form-control" id="title">                                    

                                                        <label for="subtitle" class="form-label mt-1">Subtitle</label>
                                                        <input required type="text" name="subtitle" class="form-control" id="subtitle">                                    

                                                        <label for="link" class="form-label mt-1">Link</label>
                                                        <input required type="text" name="link" class="form-control" id="link">                                    

                                                        <label for="category" class="mt-2 form-label">Image</label>
                                                        <input  id="image" type="file" name="image" class="form-control generalChange"  >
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
                                                        <form action="{{ route('banner.edit.store') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    <div>
                                                                        <label for="edit_title" class="form-label">Title</label>
                                                                        <input required type="text" name="title" class="form-control" id="edit_title">                                    

                                                                        <label for="edit_subtitle" class="form-label mt-1">Subtitle</label>
                                                                        <input required type="text" name="subtitle" class="form-control" id="edit_subtitle">                                    

                                                                        <label for="edit_link" class="form-label mt-1">Link</label>
                                                                        <input required type="text" name="link" class="form-control" id="edit_link">                                    
                                                       
                                                    <div>
                                                        <label for="example-selectEdit_order" class="mt-2 form-label">Order</label>
                                                        <select name="order" class="form-select" id="example-selectEdit_order">
                                                    
                                                              <option value="1">1</option>                        
                                                              <option value="2">2</option>                        
                                                              <option value="3">3</option>                        
                                                              <option value="4">4</option>                        
                                                              <option value="5">5</option>                        
                                                    
                                                        </select>
                                                    </div>

                                                                        
                                                                        <input type="hidden" name="id" class="form-control" id="banner_edit_id">                                    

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
         if(e.target.classList.contains('editbanner')){
            let id = e.target.getAttribute('data-id');

            fetch( `/banner/edit/${id}`, {
               method: "GET",
               headers:{
                   "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                   "Content-Type" : "application/json"
               }
    
            })
            .then(res => res.json())
            .then( data => {
               
               document.getElementById('edit_title').value = data.title;
               document.getElementById('edit_subtitle').value = data.subtitle;
               document.getElementById('edit_link').value = data.link;

               document.getElementById('banner_edit_id').value = data.id;
               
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









<script>
    document.getElementById('multiimage').addEventListener('change' , function(e){
         let preview = document.getElementById('preview_img');
          preview.innerHTML = '';

         let files= Array.from(e.target.files)

         if(files.length > 2){
                    Swal.fire({
                        icon: 'warning',
                        title: 'Too many images',
                        text: 'You can upload only 2 images.',
                        confirmButtonColor: '#3085d6',
                    });
                   e.target.value = ''; // reset input
                   return;
         }
         
         files.forEach(file =>{
            if(!file.type.startsWith('image/')) return;

            let reader =  new FileReader();

            reader.onload = function(event){
                let col  = document.createElement('div');
                col.classList.add('col-md-4' , 'mb-2' , 'mt-3');

                col.innerHTML = `
                   <img src="${event.target.result}" class="img-fluid rounded" style="height:80px;width:80px;object-fit:cover;" >
                `

                preview.appendChild(col);
            }


                 reader.readAsDataURL(file);


         })


    })
</script>



<script>
$(document).ready(function () {
    $('#tableOne').DataTable({
        responsive: true
    });

    $('#tableTwo').DataTable({
        responsive: true
    });
});


</script>

@endsection