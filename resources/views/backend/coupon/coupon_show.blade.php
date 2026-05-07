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
                                            <a href="{{route('coupon.add') }}" class="btn btn-secondary" >
                                                Add Coupon
                                            </a>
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
                                    <th>Code</th>
                                    <th>Type</th>
                                    <th>Value</th>
                                    <th>Min cart value</th>
                                    <th>Max discount</th>
                                    <th>status</th>
                                    <th>Expires</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coupons as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->code }}</td>
                                    <td>
                                        <span class="badge text-bg-info px-2 py-1 ">
                                            {{ $item->type }}
                                        </span>                                        
                                    </td>
                                    <td>
                                        @if($item->type === 'fixed')
                                            ${{ $item->value }}
                                        @else
                                            {{ $item->value }}% 
                                        @endif
                                        
                                    </td>
                                    <td>{{ $item->min_cart_value }}</td>
                                    <td>
                                        @if($item->max_discount)
                                           ${{$item->max_discount}}
                                        @else                                          
                                          <span class="badge text-bg-light px-2 py-1 ">
                                            default
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == 1)
                                            <span class="text-success" >active</span>
                                        @else                                          
                                            <span class="text-danger" >Inactive</span>
                                        @endif
                                        
                                    </td>
                                    <td>
                                             @if($item->expires_at && \Carbon\Carbon::parse($item->expires_at)->isPast())
                                                <span class="badge bg-danger px-2 py-1">
                                                    {{ $item->expires_at }}
                                                </span>
                                            @else
                                                <span class="badge bg-success px-2 py-1">
                                                    {{ $item->expires_at ?? 'No Expiry' }}
                                                </span>
                                            @endif
                                    </td>
                                    
                                    <td>
                                        <a href="{{route('coupon.edit' , $item->id )}}" class="btn btn-primary"  >
                                            Edit
                                        </a>
                                        <a
                                          id="delete"
                                            href="{{ route('coupon.delete', $item->id) }}"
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