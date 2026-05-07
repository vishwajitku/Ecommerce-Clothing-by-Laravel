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

<form action="{{ route('popup.admin.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
<div class=" mt-3">
     <div class="card border border-primary">
            <div class="card-header bg-transparent border-primary">
                <h4 class="card-title mb-0 text-primary">Popup Image</h4>
            </div>
            <div class="card-body text-primary row g-3">                            
                            <div class="col-md-12">                            
                                <label for="about_edit" class="mt-2 form-label">Popup Image</label>
                                <input    type="hidden" name="sections[0][section]" value="our_popup" class="form-control">
                                <input    type="file"  name="sections[0][image]"  class="form-control generalChange">
                                 <img  id="fofow" src="{{ !empty($data->image) ? asset($data->image) : url('upload/no_image.jpg')  }}" class="float-start mt-3 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
                                alt="image profile">                  
                           </div>

                      <div class="col-md-3">                            
                                <label  class="mt-2 form-label">Title</label>
                                <input    type="hidden" name="sections[0][section]" value="our_popup" class="form-control">
                                <input    type="text" name="sections[0][title]" value="{{ $data->title }}" class="form-control">                                
                        </div>

                      <div class="col-md-3">                            
                                <label  class="mt-2 form-label">Subtitle</label>
                                <input    type="hidden" name="sections[0][section]" value="our_popup" class="form-control">
                                <input    type="text" name="sections[0][subtitle]" value="{{ $data->subtitle }}" class="form-control">                                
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