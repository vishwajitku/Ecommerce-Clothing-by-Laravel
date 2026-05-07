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
                                     <th>Total</th>                                     
                                     <th>Payment status</th>
                                     <th>Order status</th>
                                     <th>Reason</th>
                                     <th>Note</th>
                                     <th>Date</th>                            
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders_cancel as $key => $item)
                                <tr>
                                    <td>
                                        {{ $key + 1 }}                                                                                
                                        @foreach($notifications as $notification)                                    
                                                   @if($notification->data['order_id']  == $item->order->id)
                                                     <span class="new-dot-red  vishwa-edit-red-dot"></span>
                                                   @endif
                                         @endforeach

                                    </td>                                                                       
                                    <td>                                       
                                        <a href="{{ route('admin.order.details' , [
                                         'id' =>   $item->order->id,
                                         'notification_id' => optional($item->notification)->id
                                        ] ) }}"  > 
                                          {{ $item->order->order_number  }}                                          
                                        </a>
                                    </td>                                                                        
                                    <td>{{ $item->order->total }}</td>
                                    <td>
                                              
                                         <span class="badge {{ $item->order->payment_status == 'paid' ? 'bg-success' : 'bg-danger'  }}">
                                             {{ ($item->order->payment_status) }}
                                        </span>    

                                        
                                    </td>
                                    <td>
                                        
                                        @if($item->order->status == 'completed' && $item->order->payment_status == 'paid')
                                           <a href="{{ route('invoice.download' , $item->order->id ) }}"  >
                                                {{ ($item->order->status) }}<span class="mdi mdi-download"></span>
                                            </a>                                                                                
                                        @else
                                            {{ ($item->order->status) }}
                                        @endif
                                                                            
                                    </td>
                                    <td>{{ $item->reason }}</td>
                                    <td>{{ Str::limit($item->note , 10,'..') }}                                         
                                       <a type="button"  class="show_notes_return" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                           <input type="hidden" class="notes" value="{{$item->note}}">
                                                  <span class="mdi mdi-eye" style="font-size: 18px;"></span>
                                       </a>                                        
                                     </td>  
                                    <td>{{ $item->created_at->format('d M Y') }}</td>
                                                                        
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












<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
           
      </div>
    </div>
  </div>
</div>






<!-- //       showing the return notes ---------------  -->
<script>
    document.addEventListener('click' , function(e){
        let btn = e.target.closest('.show_notes_return');
        if(!btn) return;
        e.preventDefault();

        let text = btn.querySelector('.notes').value;
       
        document.querySelector('.modal-body').innerText = text;

    })
</script>

@endsection