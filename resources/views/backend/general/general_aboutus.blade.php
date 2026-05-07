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


<!-- we tring the show about us contnt bocoz is is collection -->
<form action="{{ route('about.admin.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
<div class=" mt-3">
     <div class="card border border-primary">
            <div class="card-header bg-transparent border-primary">
                <h4 class="card-title mb-0 text-primary">AboutUs</h4>
            </div>
            <div class="card-body text-primary row g-3">                            
                
            
                        <div class="col-md-12">                            
                                <label for="about_edit" class="mt-2 form-label">About Banner</label>
                                <input    type="hidden" name="sections[6][section]" value="banner_for_aboutus" class="form-control">
                                <input  id="about_edit"  type="file"  name="sections[6][image]" class="form-control generalChange">
                                 <img  id="fofow" src="{{ !empty($banner_for_aboutus->image) ? asset($banner_for_aboutus->image) : url('upload/no_image.jpg')  }}" class="float-start mt-3 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;"
                                alt="image profile">                  
                        </div>

                        <div class="col-md-6">                            
                                <label for="our_vision" class="mt-2 form-label">Our Vision</label>
                                <input    type="hidden" name="sections[0][section]" value="our_vision" class="form-control">
                                <input  id="our_vision"  type="text" name="sections[0][title]"  value="{{ $our_vision->title }}" class="form-control">                                
                                  <textarea style="height:120px" name="sections[0][content]" id="our_vishion_t" class="form-control mt-2" placeholder="content">{!! $our_vision->content !!}</textarea>
                        </div>

                        <div class="col-md-6">                            
                                <label  class="mt-2 form-label">Our Misssion</label>
                                <input    type="hidden" name="sections[1][section]" value="our_mission" class="form-control">
                                <input  id="our_vision"  type="text" name="sections[1][title]" value="{{ $our_mission->title }}" class="form-control">                                
                                  <textarea style="height:120px" name="sections[1][content]" id="our_vishion_t" class="form-control mt-2" placeholder="content">{!! $our_mission->content !!}</textarea>
                        </div>
                        <div class="col-md-12">                            
                                <label  class="mt-2 form-label">Who We Are</label>
                                <input    type="hidden" name="sections[2][section]" value="who_we_are" class="form-control">
                                <input   type="text" name="sections[2][title]" value="{{ $who_we_are->title }}" class="form-control">                                
                                <input   type="text" name="sections[2][subtitle]" value="{{ $who_we_are->subtitle }}" class="form-control mt-2">                                
                                  <textarea style="height:120px" name="sections[2][content]"  class="form-control mt-2" placeholder="content">{!! $who_we_are->content !!}</textarea>
                                <input   type="text" name="sections[2][link]" value="{{ $who_we_are->link }}" class="form-control mt-2" placeholder="link">                                  

                                <input    type="file" name="sections[2][image]" class="mt-2 form-control generalChange">
                                 <img   src="{{ !empty($who_we_are->image) ? asset($who_we_are->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>
                        <div class="col-md-12">                            
                                <label  class="mt-2 form-label">Our Owner</label>
                                <input    type="hidden" name="sections[7][section]" value="our_owner" class="form-control">
                                <input   type="text" name="sections[7][title]" value="{{ $our_owner->title }}" class="form-control">                                                             
                               <textarea style="height:120px" name="sections[7][content]"  class="form-control mt-2" placeholder="content">{!! $our_owner->content !!}</textarea>
                                
                                <input    type="file" name="sections[7][image]" class="mt-2 form-control generalChange">
                                 <img   src="{{ !empty($our_owner->image) ? asset($our_owner->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>


                        <div class="col-md-4">                            
                                <label for="our_team" class="mt-2 form-label">Team</label>
                                <input    type="hidden" name="sections[3][section]" value="our_team_one" class="form-control">                             
                                <input   placeholder="Name"  type="text" name="sections[3][title]"  value="{{$our_team_one->title }}" class="form-control">                                
                                <input   placeholder="Position"  type="text" name="sections[3][subtitle]"  value="{{$our_team_one->subtitle }}" class="form-control mt-2">         
                                <textarea style="height:120px" name="sections[3][content]"  class="form-control mt-2" placeholder="content">{!! $our_team_one->content ?? '' !!}</textarea>                       
                                <input     type="file" name="sections[3][image]"   class="form-control mt-2">                                
                                  <img   src="{{ !empty($our_team_one->image) ? asset($our_team_one->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>
                        <div class="col-md-4">                            
                                <label for="our_team" class="mt-2 form-label">Team</label>
                                <input    type="hidden" name="sections[4][section]" value="our_team_two" class="form-control">                             
                                <input   placeholder="Name"  type="text" name="sections[4][title]"  value="{{$our_team_two->title }}" class="form-control">                                
                                <input   placeholder="Position"  type="text" name="sections[4][subtitle]"  value="{{$our_team_two->subtitle }}" class="form-control mt-2">                                
                                <textarea style="height:120px" name="sections[4][content]"  class="form-control mt-2" placeholder="content">{!! $our_team_two->content ?? '' !!}</textarea>                       
                                <input     type="file" name="sections[4][image]"   class="form-control mt-2">                                
                                  <img   src="{{ !empty($our_team_two->image) ? asset($our_team_two->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>
                        <div class="col-md-4">                            
                                <label for="our_team" class="mt-2 form-label">Team</label>
                                <input    type="hidden" name="sections[5][section]" value="our_team_three" class="form-control">                             
                                <input   placeholder="Name"  type="text" name="sections[5][title]"  value="{{$our_team_three->title }}" class="form-control">                                
                                <input   placeholder="Position"  type="text" name="sections[5][subtitle]"  value="{{$our_team_three->subtitle }}" class="form-control mt-2">                                
                                <textarea style="height:120px" name="sections[5][content]"  class="form-control mt-2" placeholder="content">{!! $our_team_three->content ?? '' !!}</textarea>                       
                                <input     type="file" name="sections[5][image]"   class="form-control mt-2">                                
                                  <img   src="{{ !empty($our_team_three->image) ? asset($our_team_three->image) : url('upload/no_image.jpg')  }}" class="float-start mt-2 previewGeneralChange" style="height:80px;width:80px; border-radius:5px; object-fit:cover;" 
                                alt="image profile">                  
                        </div>

                            <div class="col-12">
                                                <button class="btn btn-primary" type="submit">Save</button>
                             </div>                         

            </div>
      </div><!-- end card -->
</form>



</div>
</div>


@endsection