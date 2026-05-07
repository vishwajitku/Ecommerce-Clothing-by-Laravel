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
                                        </div>


<div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0"></h5>
                                    </div><!-- end card header -->

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0">
                                              
                                              
                                                    
                                                    
                                                    
                                                    
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>Name</td>
                                                        <td>{{ $data->name }}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">2</th>
                                                        <td>phone</td>
                                                        <td>{{ $data->phone }}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">3</th>
                                                        <td>Email</td>
                                                        <td>{{ $data->email }}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">4</th>
                                                        <td>Message</td>
                                                        <td>{!! $data->message !!}</td>  
                                                    </tr>

                                              
                                              
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>







</div>
</div>















@endsection