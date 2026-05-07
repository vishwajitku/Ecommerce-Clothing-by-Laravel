@extends('backend.admin_master')
@section('admin')

<div class="content">

<!-- <div class="position-relative">
    <i class="fa fa-comments"></i>

    @if($unreadMessageCount > 0)
        <span class="chat-badge">
            {{ $unreadMessageCount }}
        </span>
    @endif
</div> -->

                    <!-- Start Content-->
                    <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Dashboard</h4>
                            </div>
                        </div>

                        <!-- start row -->
                        <div class="row">
                            <div class="col-md-12 col-xl-12">
                                <div class="row g-3">

                                    <div class="col-md-6 col-xl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="fs-14 mb-1">Total Revenue</div>
                                                </div>

                                                <div class="d-flex align-items-baseline mb-2">
                                                    <div class="fs-22 mb-0 me-2 fw-semibold text-black">₹{{ $total_revenue }}</div>
                                                    <div class="me-auto">
                                                        <span class="text-primary d-inline-flex align-items-center">                                                                                                                        
                                                        </span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-xl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="fs-14 mb-1">Monthly Revenue</div>
                                                </div>

                                                <div class="d-flex align-items-baseline mb-2">
                                                    <div class="fs-22 mb-0 me-2 fw-semibold text-black">₹{{$monthly_revenue}}</div>
                                                    <div class="me-auto">
                                                       
                                                            @if($revenue_growth > 0)
                                                            <span class="text-success d-inline-flex align-items-center">
                                                               {{ $revenue_growth }}%
                                                              <i data-feather="trending-up" class="ms-1" style="height: 22px; width: 22px;"></i>
                                                            </span>  
                                                            @else
                                                                <span class="text-danger d-inline-flex align-items-center">
                                                                   {{ $revenue_growth }}%
                                                                 <i data-feather="trending-down" class="ms-1" style="height: 22px; width: 22px;"></i>
                                                                </span>
                                                            @endif 
 
                                                            
                                                        </div>
                                                </div>
                                               
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-xl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="fs-14 mb-1">Monthly orders</div>
                                                </div>

                                                <div class="d-flex align-items-baseline mb-2">
                                                    <div class="fs-22 mb-0 me-2 fw-semibold text-black">{{ $monthly_order }}</div>
                                                    <div class="me-auto">
                                                        
                                                            @if($order_growth > 0)
                                                            <span class="text-success d-inline-flex align-items-center">
                                                               {{ $order_growth }}%
                                                              <i data-feather="trending-up" class="ms-1" style="height: 22px; width: 22px;"></i>
                                                            </span>  
                                                            @else
                                                                <span class="text-danger d-inline-flex align-items-center">
                                                                   {{ $order_growth }}%
                                                                 <i data-feather="trending-down" class="ms-1" style="height: 22px; width: 22px;"></i>
                                                                </span>
                                                            @endif 
 
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-xl-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="fs-14 mb-1">Monthly order cancel</div>
                                                </div>

                                                <div class="d-flex align-items-baseline mb-2">
                                                    <div class="fs-22 mb-0 me-2 fw-semibold text-black">{{ $monthly_order_cancel }}</div>
                                                    <div class="me-auto">
                                                    </div>
                                                </div>                                              
                                            </div>
                                        </div>
                                    </div>
           
                                </div>
                            </div> <!-- end sales -->
                        </div> <!-- end row -->

                        <!-- Start Monthly Sales -->
                        <div class="row">
                            <div class="col-md-12 col-xl-12">
                                <div class="card">
                                    

                                    <!-- <div class="card-body">
                                        <div id="monthly-sales" class="apex-charts"></div>
                                    </div> -->


    <div class="card mt-4">
    <div class="card-body">
        <h5>Orders This Month</h5>
        <canvas id="ordersChart" height="100"></canvas>
    </div>
</div>                                    
                                </div>
<div class="card mt-2">
    <div class="card-header">
        <h5 class="mb-0">Recent Orders</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>SI</th>
                        <th>Order No</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($recent_order as $key => $item)
                    <tr>
                        <td>
                            {{ $key + 1 }}

                            @foreach($notifications as $notification)
                                @if($notification->data['order_id'] == $item->id)
                                    <span class="new-dot-red"></span>
                                @endif
                            @endforeach
                        </td>

                        <td>
                            <a href="{{ route('admin.order.details', $item->id) }}">
                                {{ $item->order_number }}
                            </a>
                        </td>

                        <td>{{ $item->user->name ?? 'Guest' }}</td>

                        <td>₹{{ number_format($item->total, 2) }}</td>

                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td>{{ $item->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>






<div class="card">
    <div class="card-header">
        <h5 class="mb-0" Products</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="">
                    <tr>
                        <th>SI</th>
                        <th>Product</th>
                        <th>Sold</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($top_products as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <a href="{{ route('product.edit' , $item->product_id ) }}">
                                    {{ $item->product->name }}
                                </a>                                
                            </td>

                            <td>
                                <span class="fw-bold">
                                    {{ $item->total_sold }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                No data found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>




<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0">Low Stock Products</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table">
                <thead class="table-light">
                    <tr>
                        <th>SI</th>
                        <th>Product</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($product_stock as $key => $item)
                        <tr>
                            <td data-label="#"> {{ $key + 1 }} </td>

                            <td data-label="Product">
                                <a href="{{ route('product.edit' , $item->id ) }}">
                                    {{ $item->name }}
                                </a>                                
                            </td>

                            <td data-label="Stock">
                                {{ $item->stock }}
                            </td>

                            <td data-label="Status">
                                @if($item->stock == 0)
                                    <span class="badge bg-danger text-white">Out of Stock</span>
                                @elseif($item->stock <= 3)
                                    <span class="badge bg-warning text-white">
                                        Critical
                                    </span>
                                @else
                                    <span class="badge bg-info text-white">
                                        Low
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-3 text-muted">
                                No low stock products 🎉
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>










<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0">Low Stock Variations</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-table">
                <thead class="table-light">
                    <tr>
                        <th>SI</th>
                        <th>Product</th>
                        <th>Variation</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($variation_stock as $key => $variation)
                        <tr>
                            <td data-label="#">{{ $key + 1 }}</td>

                            <td data-label="Product" >
                                <a 
                                  data-bs-toggle="modal" data-bs-target="#editmodel"
                                                class="editcats"   data-id="{{ $variation->id }}"
                                                  style="cursor:pointer;"
                                >
                                  {{ $variation->product->name ?? 'Deleted' }}                            
                            </a>
                            
                            </td>

                            <td data-label="Variation">
                                    @foreach( $variation->values as $value )
                                      <span class="badge bg-dark">
                                            {{ $value->value }}
                                        </span>

                                    @endforeach                                                              
                            </td>

                            <td data-label="Stock">
                                {{ $variation->stock }}
                            </td>

                            <td data-label="Status">
                                @if($variation->stock == 0)
                                    <span class="badge bg-danger text-white">Out of Stock</span>
                                @elseif($variation->stock <= 3)
                                    <span class="badge bg-warning text-white">Critical</span>
                                @else
                                    <span class="badge bg-info text-white">Low</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">
                                No low stock variations 🎉
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>





                            </div>
                        </div>
                        <!-- End Monthly Sales -->


                    </div> <!-- container-fluid -->
                </div> <!-- content -->





 <!------------------------- Monthly sales chart                 -->
<script src="{{asset('backend/assets/js/chart.js')}}"></script> 

       
         <script>
document.addEventListener('DOMContentLoaded', function () {

    const chartData = @json($orders_chart);

    const labels = chartData.map(item => item.date);
    const totals = chartData.map(item => item.total);


    new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Orders',
                data: totals,
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>





<!-- <----------------------------- edit variation stock  ------------------------------------------   -->

                          <div class="card-body">
                                        <div class="modal fade" id="editmodel" tabindex="-1" aria-labelledby="editmodel" style="display: none;" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                
                                                    <div class="modal-body">
                                                        <form action="{{ route('product.variations.update') }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="">
                                                                    
                                                                    <!-- hidden field  -->
                                                                     <input name="variation_id" id="variation_id" type="hidden">
                                                                     <input name="redirect_to" value="{{ url()->current()}}"  type="hidden">
                                                                    
                                                                     <div>
                                                                        <h6 id="product_vEdit" class=" mb-0 fw-bold"></h6>
                                                                        <span id="variation_valuesEdit" class="badge bg-info"></span>
                                                                     </div>
                                                                        
                                                            
                                                                    
                                                                        <label for="priceEdit" class="form-label mt-2">Price</label>
                                                                        <input required type="text" name="price" class="form-control" id="priceEdit" >
                                                                        
                                                                   
                                                                        <label for="stockEdit" class="form-label mt-2">Stock</label>
                                                                        <input required type="text" name="stock" class="form-control" id="stockEdit" >
                                                                        
                                                                   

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

            fetch( `/admin/product-variations/edit/${id}`, {
               method: "GET",
               headers:{
                   "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                   "Content-Type" : "application/json"
               }
    
            })
            .then(res => res.json())
            .then( data => {
                console.log(data);
               document.getElementById('priceEdit').value = data.price;
               document.getElementById('stockEdit').value = data.stock;
               document.getElementById('product_vEdit').innerText = data.product.name;
        
                let html = '';
                data.variation_values.forEach(item => {
                    html += `${item.attribute_value.value} `;
                });
               document.getElementById('variation_valuesEdit').innerText = html;
    
               document.getElementById('variation_id').value = data.id;

           
            }

            )
         }
   });
</script>



<script>
document.addEventListener("DOMContentLoaded", function () {
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(alert => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000); // 3 seconds
});
</script>

@endsection