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
                                        
                                             <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">All</a>
                                             
                                             <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="btn btn-primary">Pending</a>

                                             <a href="{{ route('admin.orders', ['status' => 'processing']) }}" class="btn btn-primary">Processing</a>
 
                                             <a href="{{ route('admin.orders', ['status' => 'completed']) }}" class="btn btn-primary">Completed</a>

                                             <a href="{{ route('admin.orders', ['status' => 'cancelled']) }}" class="btn btn-primary">Cancelled</a>



                                            <a href="{{ route('admin.payment' , 'paid') }}" class="btn  bg-white text-dark border">Paid</a>
                                            <a href="{{ route('admin.payment' ,  'pending') }}" class="btn bg-white text-dark border">Unpaid</a>                                          
                                            <a href="{{ route('admin.payment' , 'cancelled') }}" class="btn bg-white text-dark border">Cancelled</a>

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
                                     <th>Order No</th>
                                     <th>Customer</th>
                                     <th>Email</th>
                                     <th>Total</th>
                                     <th>Payment</th>
                                     <th>Payment status</th>
                                     <th>Order status</th>
                                     <th>Date</th>                            
                                     <th>Action</th>                            
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>                                                                       
                                    <td>{{ Str::limit($item->order_number ,7 , '..') }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->total }}</td>
                                    <td>{{ strtoupper($item->payment_method) }}</td>
                                    <td>
                                              
                                         <span class="badge {{ $item->payment_status == 'paid' ? 'bg-success' : 'bg-danger'  }}">
                                             {{ ($item->payment_status) }}
                                        </span>    
                                       
                                    </td>
                                    <td>{{ ($item->status) }}</td>
                                    <td>{{ strtoupper($item->created_at->format('d M Y')) }}</td>
                                    
                                    <td>
                                        <a href="{{ route('admin.order.details' , $item->id ) }}" class="btn btn-warning editcats btn-sm" >
                                             <span class="mdi mdi-eye-circle fs-5"></span>
                                        </a>
                                        <!-- <a href="{{ route('product.edit' , $item->id ) }}" class="btn btn-primary editcats btn-sm" >
                                            <span class="mdi mdi-invoice-edit fs-5"></span>

                                        </a> -->
                                        <a
                                          id="delete"
                                            href="{{ route('delete.product', $item->id) }}"
                                            class="btn btn-danger btn-sm"
                                        >
                                            <span class="mdi mdi-delete fs-5"></span>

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