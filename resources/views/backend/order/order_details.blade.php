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
                                        </div>
<div class="container bg-white p-3">
    <h5>Order Details - {{ $order->order_number }}</h5>

    <!-- Customer Info -->
    <h5 class="mt-3">Customer Information</h5>
    <table class="table table-striped">
        <tr>
            <th>Name:</th>
            <td>{{ $order->name }}</td>
        </tr>
        <tr>
            <th>Email:</th>
            <td>{{ $order->email }}</td>
        </tr>
        <tr>
            <th>Phone:</th>
            <td>{{ $order->phone }}</td>
        </tr>
        <tr>
            <th>Address1:</th>
            <td>
                {{ $order->address1 }}
               
            </td>
        </tr>
        @if($order->address2)
        <tr>
            <th>Address:2</th>
            <td>
                
                {{$order->address2}}
            </td>
        </tr>
        @endif
        <tr>
            <th>country</th>
            <td>
                
                {{$order->country}}
            </td>
        </tr>
        <tr>
            <th>state</th>
            <td>                
                {{$order->state}}
            </td>
        </tr>
        <tr>
            <th>City</th>
            <td>                
                {{$order->city}}
            </td>
        </tr>
        <tr>
            <th>Pincode</th>
            <td>                
                {{$order->pincode}}
            </td>
        </tr>
        @if($order->notes)
        <tr>
            <th>Note</th>
            <td>                
                {{$order->notes}}
            </td>
        </tr>
        @endif
    </table>

    <!-- Order Info -->
    <h5>Order Information</h5>
    <table class="table table-striped">
        <tr>
            <th>Order Number:</th>
            <td>{{ $order->order_number }}</td>
        </tr>
        <tr>
            <th>Subtotal:</th>
            <td>{{ $order->subtotal }}</td>
        </tr>
        <tr>
            <th>discount:</th>
            <td>{{ $order->discount }}</td>
        </tr>
        <tr>
            <th>Shipping:</th>
            <td>{{ $order->shipping }}</td>
        </tr>
        <tr>
            <th>Total:</th>
            <td>${{ $order->total }}</td>
        </tr>
        <tr>
            <th>Payment Method:</th>
            <td>{{ $order->payment_method }}</td>
        </tr>
        <tr>
            @php
                $colors = [
                    'paid' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                    'refunded' => 'secondary'
                ];
                @endphp


            <th>Payment Status:</th>
            <td>
                <span class="badge bg-{{ $colors[$order->payment_status] }}">
                    {{ ucfirst($order->payment_status) }}
                </span>

            </td>
        </tr>
      <tr>
               <th>Order Status:</th>
             @php
                $colors = [                    
                    'pending' => 'warning',
                    'processing' => 'warning',
                    'completed' => 'success',
                    'cancelled' => 'danger'
                ];
                @endphp

            
            <td>
                <span class="badge bg-{{ $colors[$order->status] }}">
                    {{ ucfirst($order->status) }}
                </span>
            </td>
        </tr> 
            @if($order->status == 'completed' && $order->payment_status == 'paid')
            <tr>
               <th>Invoice:</th>
                <td>            
                                           <a href="{{ route('invoice.download' , $order->id ) }}"  >
                                                download<span class="mdi mdi-download"></span>
                                            </a>                                                                                                                               
                </td>
            </tr>
            @endif
        
        @if($order->stripe_session_id)
        <tr>
            <th>Stripe Session Id:</th>
            <td>{{ $order->stripe_session_id }}</td>
        </tr>
        @endif
            <tr>
                <th>Created At:</th>
                <td>
                    {{ $order->created_at->format('d M Y, h:i A') }}
                    <small class="text-muted">({{ $order->created_at->diffForHumans() }})</small>
                </td>
            </tr>
    </table>

    <!-- Optional: Ordered Products -->
    @if($order->items->count() > 0)
         <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- end card header -->

                    <div class="card-body">
                        <table
                            id="datatable"
                            class="table table-bordered dt-responsive table-responsive nowrap"
                        >
                            <thead>
                                <tr>
                                    <th>SI</th>
                                     <th>Image</th>
                                     <th>Name</th>
                             	     <th>variaton</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderItems as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                       			<img src="{{ !empty($item->product->thumbnail) ? url($item->product->thumbnail)
                                                                            : url('upload/no_image.jpg')  }}" alt="Product image" style="height:40px;width:50px; object-fit:cover;">
                                    </td>
                                   
                                    <td>{{ $item->product->name }}</td>
                                    <td>
                                        	@if($item->variation)
											   <input type="hidden" class="vari-id-vishwa" data-variation ="{{$item->variation->id}}">
											@foreach($item->variation->variationValues as $variationValue)
														  <span  class="badge bg-white text-dark border">
																	{{ optional($variationValue->attributeValue)->value }}
															</span>
											@endforeach
											@else
    												<span class="badge bg-white text-dark border">Default</span>										
                                            @endif

                                    </td>
                                    <td>{{ $item->qty }}</td>
                                    <td>${{ $item->price}}</td>
                                    <td>${{ $item->price * $item->qty}}</td>
                                   
                                   
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Admin Actions -->

    <form action="{{ route('order.status.change' , $order->id) }}" method="POST" class="d-inline">
      @csrf
<div class="row">
    <div class="col-md-2">
        <!-- Example: Change status -->
            
            <select name="status" class="form-select d-inline w-auto">
                <option value="pending" @if($order->status == 'pending') selected @endif>Pending</option>
                <option value="processing" @if($order->status == 'processing') selected @endif>Processing</option>
                <option value="completed" @if($order->status == 'completed') selected @endif>Completed</option>
                <option value="cancelled" @if($order->status == 'cancelled') selected @endif>Cancelled</option>
            </select>

         </div>


        <div class="col-md-2">   
            <select name="payment_status" class="form-select w-auto">
                <option value="pending" @selected($order->payment_status === 'pending')>Pending</option>
                <option value="paid" @selected($order->payment_status === 'paid')>Paid</option>
                <option value="refunded" @selected($order->payment_status === 'refunded')>Refunded</option>
            </select>

        </div>
     </div>
                    <button class="mt-3 btn btn-success">Save</button>
    </form>    

</div>

</div>
</div>

@endsection
