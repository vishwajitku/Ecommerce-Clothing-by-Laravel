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


                                            <a href="{{ route('admin.payment' , 'paid') }}" class="btn bg-white text-dark border">Paid</a>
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
                                     <!-- <th>Customer</th>                                      -->
                                     <th>Total</th>
                                     <th>Payment</th>
                                     <th>Payment status</th>
                                     <th>Order status</th>
                                     <th>Date</th>                            
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $key => $item)
                                <tr>
                                    <td>
                                        {{ $key + 1 }}                                        
                                        <!-- // showing new for new notification  -->
                                        @foreach($notifications as $notification)                                    
                                                   @if($notification->data['order_id']  == $item->id)                                                      
                                                     <span class="new-dot-red  vishwa-edit-red-dot"></span>
                                                   @endif
                                         @endforeach

                                     
                                    </td>                                                                       
                                    <td>
                                        <a href="{{ route('admin.order.details' , [
                                         'id' =>  $item->id,
                                         'notification_id' => optional($item->notification)->id
                                        ] ) }}"  >

                                          {{ $item->order_number  }}                                          
                                        </a>
                                    </td>
                                    <!-- <td>{{ $item->name }}</td>                                     -->
                                    <td>{{ $item->total }}</td>
                                    <td>{{ $item->payment_method  }}</td>
                                    <td>
                                              
                                         <span class="badge {{ $item->payment_status == 'paid' ? 'bg-success' : 'bg-danger'  }}">
                                             {{ ($item->payment_status) }}
                                        </span>    

                                        
                                    </td>
                                    <td>
                                        
                                        @if($item->status == 'completed' && $item->payment_status == 'paid')
                                           <a href="{{ route('invoice.download' , $item->id ) }}"  >
                                                {{ ($item->status) }}<span class="mdi mdi-download"></span>
                                            </a>                                                                                
                                        @else
                                            {{ ($item->status) }}
                                        @endif
                                                                            
                                    </td>
                                    <td>
                                        {{ $item->created_at->format('d M Y') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $item->created_at->diffForHumans() }}
                                        </small>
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










<!-- <----------------------------------- order notification  mark as read--------------------------  -->
 <!-- <script>
function openOrder(orderId) {
              
    fetch(`/admin/notification/order/${orderId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {

    console.log(document.querySelector('.noti-icon-badge-vishwa'));

        
            let badge = document.querySelector('.noti-icon-badge-vishwa');
                 alert(badge);
                if (badge) {
                    let count = parseInt(badge.textContent) || 0;

                    count--;

                    if (count <= 0) {
                        badge.style.display = 'none';   // hide badge
                    } else {
                        badge.textContent = count;
                    }
                }

    })
    .catch(err => console.error(err));
}
</script> -->

@endsection