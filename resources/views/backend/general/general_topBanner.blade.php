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
                                        </div>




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
                                    <th>Page</th>                                    
                                    <th>section</th>                                    
                                    <th>Action</th>                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $key => $item)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>
                                         <img  src="{{ !empty($item->image) ? url($item->image)
                                                : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                          alt="image profile">
                                    </td>
                                    <td>{{ $item->page_name}}</td>       
                                    <td>{{ $item->section }}</td>       
                                
                                    <td>
                                        <a
                                          id="delete"
                                            href="{{ route('delete.topbanner' , $item->id)  }}"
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





















<!-- // Add banner  -->
            <div class="card-body">
                        <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">
                                        <form action="{{ route('topBanner.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="">
                                                    <div>

                                                     <label for="c_type" class="form-label">Type</label>
                                                        <select id="page" name="page" class="form-select" required>
                                                            <option value="">Select Type</option>          
                                                            <option value="shop"  >Shop Banner</option>              
                                                            <option value="search"  >Search Banner</option>
                                                            <option value="category"  >Category Banner</option>
                                                            <option value="product"  >Product banner</option>                                                            
                                                            <option value="faq"  >faq banner</option>                                                            
                                                            <option value="product_category"  >Product category banner</option>                                                            
                                                            <option value="blog"  >Blog banner</option>                                                            
                                                            <option value="dashboard"  >Dashboard banner</option>                                                            
                                                            <option value="cart"  >cart banner</option>                                                            
                                                            <option value="testimonial"  >Testimonial banner</option>                                                            
                                                            <option value="checkout"  >Checkout banner</option>                                                            
                                                       </select>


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




</div>
</div>

@endsection