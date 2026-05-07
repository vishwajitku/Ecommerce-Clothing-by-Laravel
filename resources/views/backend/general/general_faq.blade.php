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
                                        </div>



<div class="">
       <div class="card border border-secondary">
            <div class="card-header bg-transparent border-secondary">                
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgrid">
                                Add FAQ
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgridFaqSection">
                                Add Section
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#exampleModalgridFaqSectionView">
                                Section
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
                                     <th>Question</th>
                                    <th>Answer</th>
                                    <th>Section</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($faq as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ Str::limit($item->question , 15 )}}</td>
                                    <td>{{ Str::limit($item->answer , 15 )}}</td>
                                    <td>{{ $item->section }}</td>
                                    
                                    <td>
                                        <a
                                          id="delete"
                                            href="{{ route('faq.delete', $item->id) }}"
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







<!-- // Add FAQ  -->
            <div class="card-body">
                        <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">
                                        <form action="{{ route('faq.add.store') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3">
                                                <div >
                                                    <div>                                                                                                    
                                                          <label for="question" class="form-label">Question</label>
                                                           <textarea  required type="text" name="question" class="form-control" id="question"></textarea>                                    
                                                                                
                                                            <label for="answer" class="form-label mt-1">Answer</label>
                                                            <textarea  style="height: 130px;" required type="text" name="answer" class="form-control" id="question"></textarea>                                    

                                                                                                                                            
                                                         <label for="section" class="form-label mt-1">Section</label>
                                                        <select id="section" name="section" class="form-select" required>
                                                                @foreach($section as $item)
                                                                 <option value="{{ $item->title }}" >{{ $item->title }}</option>                                                            
                                                                @endforeach 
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




<!-- // Add section  -->
            <div class="card-body">
                        <div class="modal fade" id="exampleModalgridFaqSection" tabindex="-1" aria-labelledby="exampleModalgridLabelFaqSection" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">
                                        <form action="{{ route('faq.add.section') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3">
                                                <div >
                                                    <div>                                                                                                                                                                                                                                                
                                                            <label for="section" class="form-label mt-1">Section</label>
                                                            <input required type="text" name="section" value="our_faq" class="form-control" id="section" hidden>                                                                                                                                            
                                                            <input required type="text" name="title" class="form-control" id="title">                                                                                                                                            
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



            <!-- // view al section  -->
            <div class="card-body">
                        <div class="modal fade" id="exampleModalgridFaqSectionView" tabindex="-1" aria-labelledby="exampleModalgridLabelFaqSectionView" style="display: none;" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                
                                    <div class="modal-body">

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Section</th>            
            <th>Action</th>            
        </tr>
    </thead>
    <tbody>
        @foreach($section as $item)
        <tr>
            <td>{{ $item->title }}</td>
            <td><a href="{{ route('section.delete' , $item->id ) }}" ><span class="mdi mdi-trash-can-outline"></span></a></td>
        </tr>
        @endforeach
    </tbody>
</table>





                                    </div> <!-- end modal body -->
                                </div> <!-- end modal content -->
                            </div>
                        </div>
            </div>





@endsection