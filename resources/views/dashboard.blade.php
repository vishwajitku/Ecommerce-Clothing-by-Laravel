@extends('frontend.main_master')
@section('user')

        <main class="main">
        	<div class="page-header text-center" style="background-image: url('{{ !empty($dashboard_banner->image)
        ? asset($dashboard_banner->image)
        : asset('frontend/assets/images/page-header-bg.jpg') }}');
        background-size: cover;">
        		<div class="container">
        			<h1 class="page-title">My Account<span>Shop</span></h1>
        		</div><!-- End .container -->
        	</div><!-- End .page-header -->
            <nav aria-label="breadcrumb" class="breadcrumb-nav mb-3">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active" aria-current="page">My Account</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->

            <div class="page-content px-1 px-md-4">
            	<div class="dashboard">
	                <div class="container">
	                	<div class="row">
	                		<aside class="col-md-4 col-lg-3">
	                			<ul class="nav nav-dashboard flex-column mb-3 mb-md-0" role="tablist">
								    <li class="nav-item">
								        <a class="nav-link active" id="tab-dashboard-link" data-toggle="tab" href="#tab-dashboard" role="tab" aria-controls="tab-dashboard" aria-selected="true">Dashboard</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link click_reset_v" id="tab-orders-link" data-toggle="tab" href="#tab-orders" role="tab" aria-controls="tab-orders" aria-selected="false">Orders</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link click_reset_v" id="tab-downloads-link" data-toggle="tab" href="#tab-downloads" role="tab" aria-controls="tab-downloads" aria-selected="false">Downloads</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link" id="tab-address-link" data-toggle="tab" href="#tab-address" role="tab" aria-controls="tab-address" aria-selected="false">Address</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link" id="tab-account-link" data-toggle="tab" href="#tab-account" role="tab" aria-controls="tab-account" aria-selected="false">Account Details</a>
								    </li>
								    <li class="nav-item">
								        <a class="nav-link" id="tab-password-link" data-toggle="tab" href="#tab-password" role="tab" aria-controls="tab-password" aria-selected="false">Password</a>
								    </li>
                                     <form action="{{ route('logout' )}}" method="POST">
                                        @csrf
								      <li class="nav-item">
								          <button  type="submit" class="nav-link btn" style="cursor:pointer;justify-content:start;width:100%" >Sign Out</button>
								      </li>
                                      
                                     </form>
								</ul>
	                		</aside><!-- End .col-lg-3 -->

	                		<div class="col-md-8 col-lg-9">
	                			<div class="tab-content">
								    <div class="tab-pane fade show active" id="tab-dashboard" role="tabpanel" aria-labelledby="tab-dashboard-link">


<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3" style="min-height:15rem;">
              
            <div class="card-body p-4 text-white">
                <h4 class="card-text text-white">Orders:</h4>                                              
                <h4 class="card-text text-white mt-1">{{ $orders->count()}}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-secondary mb-3" style="min-height:15rem;">
            <div class="card-body p-4">
                <h4 class="card-text text-white">Pending:</h4>                                              
                <h4 class="card-text text-white mt-1">{{ $pending_count }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3" style="min-height:15rem;">
            <div class="card-body p-4">
                <h4 class="card-text text-white">Delivered:</h4>                                              
                <h4 class="card-text text-white mt-1">{{ $completed_count }}</h4>
            </div>
            
        </div>
    </div>
</div>





          

								    </div><!-- .End .tab-pane -->

<div class="tab-pane fade tab-orders_user_v user_order_parent" id="tab-orders" role="tabpanel" aria-labelledby="tab-orders-link" >
                       <table class="table table-cart table-mobile user_order  shit_yrr" >
									<thead>
										<tr>
                                            <th>SI</th>
                                            <th>Order No</th>
                                            <th>Customer</th>                                            
                                            <th>Total</th>
                                            <th>Payment</th>
                                            <th>Payment status</th>
                                            <th>Order status</th>
                                            <th>Date</th>                            
                                            <th>Return</th>                            
										</tr>
									</thead>

									<tbody>
                                        @foreach($orders as $key => $item)
										<tr class="main_row_update">
                                            <td>{{ $key + 1 }}</td>
											<td class="product-col">
                                                    <a href="{{ route('user.order.details' , $item->id ) }}"  class="user-order-details" data-id="{{$item->id }}" > 
                                                        {{ Str::limit($item->order_number ,8 , '..') }}                                          
                                                    </a>                                                
											</td>
											<td >
											     {{ $item->name }}
											</td>
											
                                            <td>{{ $item->total }}</td>
											<td>
                                                <span class="badge text-white bg-info" >
                                                 {{ $item->payment_method  }}
                                               </span>
                                            </td>
                                            <td>                                             
                                                <span class="badge text-white {{ $item->payment_status == 'paid' ? 'bg-success' : 'bg-warning'  }}">
                                                    {{ ($item->payment_status) }}
                                                </span>                                            
                                            </td>
                                             <td>                                        
                                                    @if($item->status == 'completed' && $item->payment_status == 'paid')
                                                    <a href="{{ route('user.invoice.download' , $item->id ) }}"  >
                                                            {{ ($item->status) }}<i class="bi bi-cloud-download-fill"></i>
                                                        </a>                                                                                
                                                    @else
                                                        {{ ($item->status) }}
                                                    @endif                                                                            
                                              </td>
                                              <td>{{ $item->created_at->format('d M Y') }}</td>
                                              <td class="parent_retrun_vishwa">
                                                  @if($item->return->isNotEmpty())
                                                        @if($item->payment_status === 'refunded' && $item->status == 'cancelled')
                                                            <button class="btn-md bg-success border-0 text-white rounded" >
                                                               Approved
                                                           </button>
                                                        @else
                                                            <button class="btn-md bg-warning border-0 text-white rounded" >
                                                               Pending
                                                           </button>
                                                        @endif
                                                    @else
                                                       <button class="btn-md btn-primary rounded border-0 editreturn"                                                            
                                                            data-toggle="modal" data-target="#editmodelforReturn"
                                                            data-order-id="{{ $item->id }}"
                                                            style="cursor:pointer;">
                                                            Return
                                                       </button>
                                                  @endif
                                              </td>
										</tr>
								     @endforeach		
									</tbody>
								</table><!-- End .table table-wishlist -->


    <!-- <p>No order has been made yet.</p>
    <a href="category.html" class="btn btn-outline-primary-2"><span>GO SHOP</span><i class="icon-long-arrow-right"></i></a> -->








</div><!-- .End .tab-pane -->













								<div class="tab-pane fade tab-orders_user_v user_order_parent" id="tab-downloads" role="tabpanel" aria-labelledby="tab-downloads-link">
                                   <table class="table table-cart table-mobile user_order" >
									<thead>
										<tr>
                                            <th>SI</th>
                                            <th>Order No</th>
                                            <th>Customer</th>
                                            <th>Total</th>
                                            <th>Payment</th>
                                            <th>Payment status</th>
                                            <th>Order status</th>
                                            <th>Date</th>                            
                                            <th>Invoice</th>                            
										</tr>
									</thead>

									<tbody>
                                        @php $i = 1; @endphp

                                        @foreach($orders as $key => $item)
                                         @if($item->status === 'completed' && $item->payment_status === 'paid')
										<tr class="main_row_update">
                                            <td>{{ $i }}</td>
											<td class="product-col">
                                                    <a href="{{ route('user.order.details' , $item->id ) }}"  class="user-order-details" data-id="{{$item->id }}" > 
                                                        {{ Str::limit($item->order_number ,8 , '..') }}                                          
                                                    </a>                                                
											</td>
											<td >
											     {{ $item->name }}
											</td>
											
                                            <td>{{ $item->total }}</td>
											<td>
                                                <span class="badge text-white bg-info" >
                                                 {{ $item->payment_method  }}
                                               </span>
                                            </td>
                                            <td>                                             
                                                <span class="badge text-white {{ $item->payment_status == 'paid' ? 'bg-success' : 'bg-warning'  }}">
                                                    {{ ($item->payment_status) }}
                                                </span>                                            
                                            </td>
                                             <td>                                                                                           
                                                        {{ ($item->status) }}                                                                                                                               
                                              </td>
                                              <td>{{ strtoupper($item->created_at->format('d M Y')) }}</td>
                                              <td>
                                                   @if($item->status == 'completed' && $item->payment_status == 'paid')
                                                    <a href="{{ route('invoice.download' , $item->id ) }}"  >
                                                            download <i class="bi bi-download"></i>
                                                        </a>                                                                                
                                                    @else
                                                        {{ ($item->status) }}
                                                    @endif

                                              </td>
										</tr>
                                          @php $i++; @endphp
                                        @endif
								     @endforeach		
									</tbody>
								</table><!-- End .table table-wishlist -->





								    	<!-- <p>No downloads available yet.</p>
								    	<a href="category.html" class="btn btn-outline-primary-2"><span>GO SHOP</span><i class="icon-long-arrow-right"></i></a> -->
								    </div><!-- .End .tab-pane -->

								    <div class="tab-pane fade parent_edit_form" id="tab-address" role="tabpanel" aria-labelledby="tab-address-link">
								    	<p>The following addresses will be used on the checkout page by default.</p>

								    	<div class="row">
								    		<div class="col-lg-6 inner_shipping_view">
								    			<div class="card card-dashboard">
								    				<div class="card-body">
								    					<h3 class="card-title">Billing Address</h3><!-- End .card-title -->

														<p class="u_name">{{ $user->name }}</p>
														<p class="u_address" >{{ $user->address }}</p>
														<p class="u_country" >{{ $user->country }}</p>
														<p class="u_city" > {{ $user->city }}</p>
														<p class="u_state" >{{ $user->state }}</p>
														<p class="u_pincode" >{{ $user->pincode }}</p>
																										
														<a href="#" class="shipping_address_edit">Edit <i class="icon-edit "></i></a></p>
								    				</div><!-- End .card-body -->
								    			</div><!-- End .card-dashboard -->
								    		</div><!-- End .col-lg-6 -->
                                         </div>    

                                        <div class="row">
								    		<div class="col-lg-8 inner_shipping_view"> 
								    	    <form  class="shipping_address d-none" >
			                	
			                			
			                						<label>Name *</label>
			                						<input type="text" value="{{ $user->name }}" name="name" class="form-control" required>
			                			
			                			
			                						<label>Country *</label>
			                						<input type="text" value="{{ $user->country }}" name="country" class="form-control" required>
			                			

			                					
			                								                	
	                                        <label>City *</label>
			                				<input type="text" value="{{ $user->city }}" name="city" class="form-control" required>
			                					
		            						<label>State *</label>
		            						<input type="text" value="{{ $user->state }}" name="state" class="form-control" required>
		            						

		                					<label>Pincode *</label>
		        							<input type="text"  name="pincode" value="{{ $user->pincode }}" class="form-control" required>
		               
                                            <label>Phone *</label>
		        							<input type="text"  name="phone" value="{{ $user->phone }}" class="form-control" required>

                                            <label>Address *</label>
                                            <textarea type="text"  name="address"  class="form-control" required>{{ $user->address }}</textarea>		        							

		            	
		                					<button type="submit" class="btn btn-outline-primary-2">
			                					<span>SAVE CHANGES</span>
			            						<i class="icon-long-arrow-right"></i>
			                				</button>
			                			</form>
                                        </div>  
                                        </div>  
                                    </div>






                                    
								    <div class="tab-pane fade" id="tab-account" role="tabpanel" aria-labelledby="tab-account-link">
                                                                                
                                            <div class="d-flex align-items-center">
                                                <img src="{{ !empty($user->image) ? url('upload/user_images/'. $user->image)
                                                : url('upload/man.png')  }}" style="height:130px; width:130px;" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
            
                                                <div class="overflow-hidden ml-4">
                                                    <h4 class="m-0 text-dark fs-20">{{ $user->name }}</h4>
                                                    <p class="text-muted fs-16"> {{ $user->email }} </p>
                                                    <!-- <span class="fs-15"><i class="mdi mdi-message me-2 align-middle"></i>Speaks: <span>English <span class="badge bg-primary-subtle text-primary px-2 py-1 fs-13 fw-normal">native</span> , Bitish, Turkish </span></span> -->
                                                </div>
                                            </div>
                                        

								    	<form action="{{ route('user.profile.store') }}" method="POST" class="mt-2" enctype= "multipart/form-data">
                                            @csrf

		                					<label>Name *</label>
                                            <input class="form-control" name="name" type="text" value="{{ $user->name}}">

		                					<label class="form-label">Email Address</label>
                                            <input class="form-control" type="email" name="email" value="{{ $user->email }}"  aria-describedby="basic-addon1">

                                   
<div class="">
    <label for="image" class="custom-file-upload">
        <i class="bi bi-upload"></i> Choose Image
    </label>
    <input id="image" type="file" name="photo" hidden>
    <span id="file-name" class="file-name">No file selected</span>
</div>
                                   



		                					<button type="submit" class="btn btn-outline-primary-2">
			                					<span>SAVE CHANGES</span>
			            						<i class="icon-long-arrow-right"></i>
			                				</button>
			                			</form>
								    </div><!-- .End .tab-pane -->





    <div class="tab-pane fade" id="tab-password" role="tabpanel" aria-labelledby="tab-password-link">
        <form action="{{ route('admin.password.update') }}" method="post">
    @csrf
                                <div class="card-body mb-0">
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-10 col-xl-10">
                                            <label class="form-label">Old Password</label>
                                            <input class="form-control @error('old_password') is-invalid @enderror" name="old_password" type="password" placeholder="Old Password">
                                          @error('old_password')
                                                  <span class="text-danger" >{{ $message }}</span>

                                          @enderror
                                        </div>
                                    </div>
                                    <div class="form-group  row">
                                        
                                        <div class="col-lg-10 col-xl-10">
                                            <label class="form-label">New Password</label>
                                            <input class="form-control @error('new_password') is-invalid @enderror" name="new_password" type="password" placeholder="New Password">
                                          @error('new_password')
                                                  <span class="text-danger" >{{ $message }}</span>
                                          @enderror
                                        </div>
                                    </div>
                                    <div class="form-group  row">
                                        
                                        <div class="col-lg-10 col-xl-10">
                                            <label class="form-label">Confirm Password</label>
                                            <input class="form-control" name="new_password_confirmation" type="password" placeholder="Confirm Password">
        
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-lg-8 col-xl-8">
                                            <button type="submit" class="btn btn-primary">Change Password</button>
                                        </div>
                                    </div>

                                </div><!--end card-body-->
</form>    

    </div> <!----tab---->                               
								</div>
	                		</div><!-- End .col-lg-9 -->
	                	</div><!-- End .row -->
	                </div><!-- End .container -->
                </div><!-- End .dashboard -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->















<!-- <---------------------model for return-----------------------------------------------   -->
<!-- Modal -->
<div class="modal fade" id="editmodelforReturn" tabindex="-1" role="dialog" aria-labelledby="editmodelforReturnLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
   <form id="return_order_model">  
      <!-- Modal Header -->
      <div class="modal-header border-0">
        <h5 class="modal-title" id="editmodelforReturnLabel">Return Product</h5>
        <button type="button" class="close bg-primary text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <!-- Modal Body -->
       
      <div class="modal-body p-4">
        
          <div class="form-group">
            <label for="reason" class="mb-0">Reason for Return</label>
            <select class="form-control bg-white" id="reason" name="reason" required>
              <option value="">Select Reason</option>
              <option value="Damaged">Damaged</option>
              <option value="Wrong item">Wrong item</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="note" class="mb-0">Additional Notes</label>
            <textarea class="form-control bg-white" id="note" name="note" rows="3"></textarea>
          </div>

          <input type="hidden" id="orderItemId" name="order_id" value="">
        
      </div>
      
      <!-- Modal Footer -->
      <div class="modal-footer border-0">
        
        <button type='submit' id="submitReturn" class="btn btn-primary model_submit_form">Submit Return</button>
      </div>
</form>
    </div>
  </div>
</div>










<!-- <------------------------------------ sending returning data--------------------------------  -->
 

 <script>

    document.addEventListener('click' , function(e){
           let return_order = e.target.closest('.editreturn');           
           if(!return_order) return;
           e.preventDefault();           

           need_btn = return_order;

           let order_id = return_order.dataset.orderId;
           document.querySelector('#orderItemId').value = order_id;
        //    alert(document.querySelector('#orderItemId').value);

    })


    document.addEventListener('submit' , function(e){
       if(!e.target.matches('#return_order_model')) return;   
       e.preventDefault();

 
         
       let form = e.target
       let formData = new FormData(form);
       
       
        fetch("{{ route('return.order.ajax') }}", {  // change to your route
        method: "POST",
        headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData

            })
            .then(response => response.json())
            .then(data => {
        
                if(data.success){                                          
                    let modal = document.getElementById('editmodelforReturn');
                    if (modal) {
                        $(modal).modal('hide');
                    }
                    form.reset();


                   // customizg btn
                      let parent = need_btn.closest('.parent_retrun_vishwa');
                       need_btn.style.display = 'none';
                    parent.innerHTML=` 
                    <button class="btn-md bg-warning border-0 text-white rounded" >
                         Pending
                    </button>`
                    

           
                    Toast.fire({
                        title: 'Return submitted successfully',
                        icon: 'success'

                    })

                } else {
                    Toast.fire({
                        title: 'Not Submited',
                        icon: 'danger'
                    })                    
                }

            })
            .catch(error => {
                console.error("Error:", error);
            });



    })
 </script>




<!-- <-----------------------------showing order details page-------------------------  -->
   <script>
                    document.addEventListener('DOMContentLoaded', function () {

                        document.addEventListener('click', function (e) {
                            const btn = e.target.closest('.user-order-details');
                            if (!btn) return;

                            e.preventDefault();

                            const orderDetailsId = btn.dataset.id;
                            if (!orderDetailsId) return;

                            fetch(`/order/details/${orderDetailsId}`
                            )
                            .then(res => res.json())
                            .then(data => {
                                if (data) {
                                    let order = data.order;				

                                    // show details page
                                        let colors = {
                                        paid: 'success',
                                        pending: 'warning',
                                        failed: 'danger',
                                        refunded: 'secondary'
                                    };


                                    let status = {
                                        pending:'warning',
                                        processing: 'warning',
                                        completed: 'success',
                                        cancelled: 'danger'
                                    };


                                  const parent = e.target.closest('.user_order_parent');

                                    if (!parent) return; // stop if not found

                                    const child = parent.querySelector('.user_order');
           

                                    if (child) {
                                        child.classList.add('vishwa_remove_d');
                                    }

                                    html = `

                    <div class="container bg-white p-3 ">
                         <a class="click_back btn btn-primary btn-rounded text-white mb-2 cursor-pointer">Back</a>
                        <h5>Order Details - ${order.order_number }</h5>

                        <!-- Customer Info -->
                        <h5 class="mt-3">Customer Information</h5>
                        <table class="table table-striped vishwa_tab_user_details">
                            <tr>
                                <th>Name:</th>
                                <td>${order.name }</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td> ${order.email}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>${order.phone }</td>
                            </tr>
                            <tr>
                                <th>Address1:</th>
                                <td>
                                    ${order.address1 }
                                
                                </td>
                            </tr>
                            ${order.address2 ? `<tr>
                                <th>Address:2</th>
                                <td>                
                                    ${order.address2}
                                </td>
                            </tr>` : ''
                            }
                        
                            <tr>
                                <th>country</th>
                                <td>
                                    
                                    ${order.country}
                                </td>
                            </tr>
                            <tr>
                                <th>state</th>
                                <td>                
                                    ${order.state}
                                </td>
                            </tr>
                            <tr>
                                <th>City</th>
                                <td>                
                                    ${order.city}
                                </td>
                            </tr>
                            <tr>
                                <th>Pincode</th>
                                <td>                
                                    ${order.pincode}
                                </td>
                            </tr>
                            ${order.notes ? `
                            <tr>
                                <th>Note</th>
                                <td>                
                                    ${order.notes}
                                </td>
                            </tr>
                            ` : ''}
                                    
                        </table>



                        <!-- Order Info -->
                        <h5>Order Information</h5>
                        <table class="table table-striped vishwa_tab_user_details">
                            <tr>
                                <th>Order Number:</th>
                                <td>${order.order_number }</td>
                            </tr>
                            <tr>
                                <th>Subtotal:</th>
                                <td>${order.subtotal}</td>
                            </tr>
                            <tr>
                                <th>discount:</th>
                                <td>${order.discount}</td>
                            </tr>
                            <tr>
                                <th>Shipping:</th>
                                <td> ${order.shipping }</td>
                            </tr>
                            <tr>
                                <th>Total:</th>
                                <td> ${order.total }</td>
                            </tr>
                            <tr>
                                <th>Payment Method:</th>
                                <td>${order.payment_method }</td>
                            </tr>
                            <tr>
                                <th>Payment Status:</th>
                                <td>
                                    <span class="badge text-white bg-${colors[order.payment_status] }">
                                        ${order.payment_status}
                                    </span>

                                </td>
                            </tr>
                        <tr>
                                <th>Order Status:</th>
                                <td>
                                    <span class="badge text-white bg-${status[order.status]}">
                                        ${order.status}
                                    </span>
                                </td>
                            </tr>
                                ${order.status === 'completed' && order.payment_status === 'paid'  ?

                                        `<tr>
                                            <th>Invoice:</th>
                                            <td>
                                                    <a href="/invoice-download/${order.id}"  >
                                                        download<i class="bi bi-cloud-download-fill"></i>
                                                    </a>
                                            </td>
                                        </tr>`
                                        : ''
                                }

                                ${ order.stripe_session_id ?

                                        `
                                        <tr>
                                                <th>Stripe Session Id:</th>
                                                <td> ${order.stripe_session_id}</td>
                                            </tr>
                                        `
                                        : ''
                                }

                                <tr>
                                    <th>Created At:</th>
                                    <td>
                                        ${data.order_created_at}
                                        <small class="text-muted">( ${data.order_created_at_humandiff})</small>
                                    </td>
                                </tr>
                        </table>


                    ${data.items_count > 0 ?
                        ` 
                    
                                     
                                        <table class="table table-cart table-mobile">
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
                                                
                                                ${data.orderItems.map((item, index)=>
                                                    `
                                                    <tr class="main_row_update">
                                                        <td> ${index + 1 }</td>
                                                        <td class="product-col">
                                                                <div class="product">
                                                                    <figure class="product-media">

                                                                              <img src="${item.product?.thumbnail ? item.product.thumbnail
                                                                                    : '/upload/no_image.jpg'  }" alt="Product image" style="object-fit:cover;">

                                                                    </figure>													
                                                                </div><!-- End .product -->
			            								</td>
                                                        <td>${item.product?.name }</td>
                                                        
                                                        <td>
                                                                ${
                                                                    item.variation 
                                                                    ? `
                                                                        <input 
                                                                            type="hidden" 
                                                                            class="vari-id-vishwa" 
                                                                            data-variation="${item.variation.id}"
                                                                        >
                                                                        ${
                                                                            Array.isArray(item.variation.variation_values)
                                                                            ? item.variation.variation_values
                                                                                .map(v =>
                                                                                    `<span class="badge bg-white text-dark border">
                                                                                        ${v.attribute_value?.value ?? ''}
                                                                                    </span>`
                                                                                ).join('')
                                                                            : ''
                                                                        }
                                                                    `
                                                                    : `<span class="badge bg-white text-dark border">Default</span>`
                                                                }
                                                            </td>

                                                        
                                                                                        
                                                        <td>${item.qty }</td>
                                                        <td>${item.price}</td>
                                                        <td>${item.price * item.qty}</td>                                   
                                                    
                                                    </tr>
                                                                                                                
                                                    `
                                                ).join('') }
                                                </tbody>
                                            </table>
                    
                    
                    `		
                        : ''
                    }

                    </div>
                    `


                    parent.insertAdjacentHTML('afterbegin' , html);



                                          
                                } 
                            })
                            .catch(err => {
                                console.error(err);
                                
                            });
                        });

                    });
</script>



<!-- /-------------------------------------- shipping address-------------------------------------  -->
<script>
document.addEventListener('click' , function(e){

    if (!e.target.classList.contains('shipping_address_edit')) return;
    e.preventDefault();
    

  $parent = e.target.closest('.parent_edit_form');
  if (!$parent) return;
  $parent.querySelector('.inner_shipping_view').classList.add('d-none'); 
  $parent.querySelector('.shipping_address').classList.remove('d-none'); 

});


document.addEventListener('submit', function (e) {

    if (!e.target.classList.contains('shipping_address')) return;
    e.preventDefault();

     const form = e.target;
     const formData = new FormData(form);
        
     fetch('/user/change/address' ,{
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        body : formData
     })
     .then(res => res.json())
     .then( data => {        
         console.log(data);
           $parent.querySelector('.shipping_address').classList.add('d-none');
           $parent.querySelector('.inner_shipping_view').classList.remove('d-none');  

           $parent.querySelector('.u_name').innerText = data.address.name ?? '';
           $parent.querySelector('.u_address').innerText = data.address.address ?? '';
           $parent.querySelector('.u_country').innerText = data.address.country ?? '';
           $parent.querySelector('.u_city').innerText = data.address.city ?? '';
           $parent.querySelector('.u_state').innerText = data.address.state ?? '';
           $parent.querySelector('.u_pincode').innerText = data.address.pincode ?? '';                                                        
     })

  });

</script>




<!-- <------------------------profile-----------------  -->
 <script>
document.getElementById('image').addEventListener('change', function () {
    document.getElementById('file-name').textContent =
        this.files[0] ? this.files[0].name : 'No file selected';
});
</script>

<!-- <-------------------------  reseting the clicl----------------------------  -->
<script>
document.addEventListener('click', function(e){

    const btn = e.target.closest('.click_back');
    if (!btn) return;
    e.preventDefault();

    // let parent_detail = btn.closest('.container');
    // parent_detail.classList.add('d-none');


  const parent  = e.target.closest('.user_order_parent');

const check = parent.querySelector('.container');
if (check) {
    check.classList.add('d-none');
}

const order = parent.querySelector('.user_order');
if (order) {
    order.classList.remove('vishwa_remove_d');
}



});
</script>


<!-- <--------------------------------------------------- tab open automatically--------------------------------------------------  -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    
    let hash = window.location.hash;

    if (hash) {
        let triggerEl = document.querySelector('a[href="' + hash + '"]');
        if (triggerEl) {
            $(triggerEl).tab('show'); // Bootstrap 4
        }
    }

});
</script>


@endsection