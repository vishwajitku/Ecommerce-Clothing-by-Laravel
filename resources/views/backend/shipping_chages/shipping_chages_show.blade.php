@extends('backend.admin_master')
@section('admin')

<div class="content">      
          
  <div class="container-xxl">

                                   <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('admin.dashboard')}}" class="btn btn-secondary" >
                                                 dashboard
                                            </a>
                                        </div>


  <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                    </div><!-- end card header -->
        
                                    <div class="card-body">
                                      <form class="row g-3" action="{{ route('shipping.charges.update') }}" method="POST">
                                           @csrf

                                            <div class="col-md-4">
                                                <label for="validationDefault05" class="form-label">Flat rate</label>
                                                 <input type="number" value="{{ $data->flat_rate}}" name="flat_rate" class="form-control" id="validationDefault05"  required="">
                                            </div>

                                            
                                            <div class="col-md-4">
                                                <label for="validationDefault04" class="form-label">Free above</label>
                                                <input type="number" value="{{ $data->free_above}}" name="free_above" class="form-control" id="validationDefault04" >
                                            </div>

                                            <div class="col-md-4">

                                                     <label for="status" class="form-label">Status</label>
                                                        <select name="status" class="form-select" id="status" required>
                                                            <option value="" >Select status</option>                        
                                                            <option value="1" {{ $data->status == '1' ? 'selected': '' }} >Active</option>                                            
                                                            <option value="0" {{ $data->status == '0' ? 'selected' : '' }}>Inactive</option>                                            
                                                        </select>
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





@endsection()   