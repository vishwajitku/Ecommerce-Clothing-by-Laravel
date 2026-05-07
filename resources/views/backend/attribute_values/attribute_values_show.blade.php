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
            <button
                type="button"
                class="btn btn-secondary"
                data-bs-toggle="modal"
                data-bs-target="#exampleModalgrid"
            >
                Add Value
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
                                    <th>Attribute</th>
                                    <th>Value</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($values as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->attribute->name }}</td>
                                    <td>{{ $item->value }}</td>
                                    
                                    <td>
                                        <a
                                          data-bs-toggle="modal" data-bs-target="#editmodel"
                                            class="btn btn-primary editcats"   data-id="{{ $item->id }}"
                                        >
                                            Edit
                                        </a>
                                        <a
                                            id="delete"
                                            href="{{ route('attribute.values.delete', $item->id) }}"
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
                                                        <form action="{{ route('attribute.values.store') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    
                                                                    <div>
                                                                        <label for="example-select" class="mt-2 form-label">Atrribute</label>
                                                                        <select name="attribute_id" class="form-select" id="example-select" required>
                                                                            <option value=""  disabled selected >Select Atrribute</option>                        
                                                                            @foreach($attributes as $attribute)
                                                                            <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>                        
                                                                            @endforeach  
                                                                        </select>
                                                                    </div>

                                                                   <div>
                                                                        <label for="value" class="form-label mt-2">Values</label>
                                                                        <input required type="text" name="value" class="form-control" id="value" placeholder="Enter attribute">
                                                                        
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
                                                        <form action="{{ route('attribute.values.update') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    
                                                                    <div>
                                                                        <label for="example-select" class="mt-2 form-label">Atrribute</label>
                                                                        <select name="attribute_id" class="form-select" id="example-selectEdit" required>
                                                                            <option value=""  disabled selected >Select Atrribute</option>                        
                                                                            @foreach($attributes as $attribute)
                                                                            <option value="{{ $attribute->id }}" >{{ $attribute->name }}</option>                        
                                                                            @endforeach  
                                                                        </select>
                                                                    </div>

                                                                   <div>
                                                                        <label for="value" class="form-label mt-2">Values</label>
                                                                        <input required type="text" name="value" class="form-control" id="valueEdit" placeholder="Enter attribute">
                                                                        <input  type="hidden" name="value_id" class="form-control" id="value_id" placeholder="Enter attribute">
                                                                        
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

            fetch( `/admin/attribute-values/edit/${id}`, {
               method: "GET",
               headers:{
                   "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                   "Content-Type" : "application/json"
               }
    
            })
            .then(res => res.json())
            .then( data => {
                console.log(data);
               document.getElementById('valueEdit').value = data.value;
               document.getElementById('value_id').value = data.id;
               document.getElementById('example-selectEdit').value = data.attribute_id; // category ID

           
            }

            )
         }
   });
</script>


@endsection
