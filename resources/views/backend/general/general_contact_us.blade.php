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
                                            <a href="{{ route('admin.about.us') }}" class="btn btn-info" >
                                                About us
                                            </a>
                                            <a href="{{ route('admin.contact.us') }}" class="btn btn-info" >
                                                Contact us
                                            </a>
                                        </div>

<form action="{{ route('contact.admin.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
<div class=" mt-3">
     <div class="card border border-primary">
            <div class="card-header bg-transparent border-primary">
                <h4 class="card-title mb-0 text-primary">ContactUs</h4>
            </div>
            <div class="card-body text-primary row g-3">                            
                            <div class="col-md-12">                            
                                <label for="about_edit" class="mt-2 form-label">Contact Banner</label>
                                <input    type="hidden" name="sections[0][section]" value="banner_for_contact" class="form-control">
                                <input    type="file"  name="sections[0][image]" class="form-control generalChange">
                                 <img  id="fofow" src="{{ !empty($banner_for_contact->image) ? asset($banner_for_contact->image) : url('upload/no_image.jpg')  }}" class="float-start mt-3 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
                                alt="image profile">                  
                           </div>

                      <div class="col-md-3">                            
                                <label  class="mt-2 form-label">Address</label>
                                <input    type="hidden" name="sections[1][section]" value="our_address" class="form-control">
                                <input    type="text" name="sections[1][title]" value="{{ $our_address->title }}" class="form-control">                                
                        </div>
                      <div class="col-md-3">                            
                                <label  class="mt-2 form-label">Phone</label>
                                <input    type="hidden" name="sections[2][section]" value="our_phone" class="form-control">
                                <input    type="text" name="sections[2][title]" value="{{ $our_phone->title }}" class="form-control">                                
                        </div>
                      <div class="col-md-3">                            
                                <label  class="mt-2 form-label">email</label>
                                <input    type="hidden" name="sections[3][section]" value="our_email" class="form-control">
                                <input    type="text" name="sections[3][title]" value="{{ $our_email->title }}" class="form-control">                                
                        </div>
                      <div class="col-md-3">                            
                                <label  class="mt-2 form-label">Timing</label>
                                <input    type="hidden" name="sections[4][section]" value="our_timing" class="form-control">
                                <input    type="text" name="sections[4][title]" value="{{ $our_timing->title }}" class="form-control">                                
                        </div>
       

                     <div class="col-md-6">                            
                                <label  class="mt-2 form-label">Our Store</label>
                                <input    type="hidden" name="sections[5][section]" value="our_store_one" class="form-control" >
                                <input   type="text" name="sections[5][title]" value="{{ $our_store_one->title }}" class="form-control" placeholder="Title">                                                             
                                
                               <textarea style="height:120px" name="sections[5][content]"  class="form-control mt-2" placeholder="content">{!! $our_store_one->content !!}</textarea>
                                <input   type="text" name="sections[5][link]" value="{{ $our_store_one->link }}" class="form-control mt-2" placeholder="Link">                                                             
                                <input    type="file" name="sections[5][image]" class="mt-2 form-control generalChange">
                                 <img   src="{{ !empty($our_store_one->image) ? asset($our_store_one->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>

                     <div class="col-md-6">                            
                                <label  class="mt-2 form-label">Our Store</label>
                                <input    type="hidden" name="sections[6][section]" value="our_store_two" class="form-control" >
                                <input   type="text" name="sections[6][title]" value="{{ $our_store_two->title }}" class="form-control" placeholder="Title">                                                             
                                
                               <textarea style="height:120px" name="sections[6][content]"  class="form-control mt-2" placeholder="content">{!! $our_store_two->content !!}</textarea>
                                <input   type="text" name="sections[6][link]" value="{{ $our_store_two->link }}" class="form-control mt-2" placeholder="Link">                                                             
                                <input    type="file" name="sections[6][image]" class="mt-2 form-control generalChange">
                                 <img   src="{{ !empty($our_store_two->image) ? asset($our_store_two->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>


                     <div class="col-md-12">                            
                                <label  class="mt-2 form-label">Embed Map</label>
                                <input    type="hidden" name="sections[7][section]" value="our_map" class="form-control" >
                               <textarea style="height:120px" name="sections[7][content]"  class="form-control mt-2" placeholder="content">{{ $our_map->content  }}</textarea>
                                
                        </div>



                            <div class="col-12">
                                <button class="btn btn-primary" type="submit">Save</button>
                             </div>                          
             </div>
      </div>
</div>
</form>






</div>
</div>


@endsection