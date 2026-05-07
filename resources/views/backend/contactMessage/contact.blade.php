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
                                        </div>

        <!-- Datatables  -->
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
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Message</th>                                    
                                    <th>Date</th>                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        
                                            {{ $item->phone }}
                                        
                                    </td>
                                    <td>                                     
                                            {{ $item->email }}                                        
                                    </td>
                                    <td>{{ Str::limit($item->message, 20 , '..') }}</td>
                                    <td>{{ $item->created_at->format('d M Y') }}

                                     <br>
                                        <small class="text-muted">
                                            {{ $item->created_at->diffForHumans() }}
                                        </small>
                                    </td>
                                    
                                    
                                    
                                    <td>
                                        <a
                                          
                                            href="{{ route('messsage.details', $item->id) }}"
                                            class="btn btn-warning"
                                        >
                                            Details
                                        </a>
                                        <a
                                          id="delete"
                                            href="{{ route('message.delete', $item->id) }}"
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





@endsection