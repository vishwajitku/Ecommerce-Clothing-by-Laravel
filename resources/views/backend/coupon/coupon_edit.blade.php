@extends('backend.admin_master')
@section('admin')

<div class="content">      
          
  <div class="container-xxl">

                                   <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                            <a href="{{ route('coupon.show')}}" class="btn btn-secondary" >
                                                Coupon Manage
                                            </a>
                                        </div>


  <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                    </div><!-- end card header -->
        
                                    <div class="card-body">
                                      <form class="row g-3" action="{{ route('coupon.edit.store') }}" method="POST">
                                           @csrf
                                    <input  value="{{ $coupon->id }}" type="hidden" name="id" class="form-control" >

                                            <div class="col-md-4">
                                                <label for="validationDefault04" class="form-label">Coupon Code</label>
                                                <input value="{{ $coupon->code }}" type="text" name="code" class="form-control" id="validationDefault04"  required="">
                                                
                                                @error('code')
                                                   <span class="text-danger">{{ $message }} </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-4">
                                                     <label for="c_type" class="form-label">Type</label>
                                                        <select id="c_type" name="type" class="form-select" required>
                                                            <option value="">Select Type</option>                        
                                                            <option value="percent" {{ $coupon->type === 'percent'  ? 'selected' : ''  }} >Percentage (%)</option>
                                                            <option value="fixed" {{ $coupon->type === 'fixed'  ? 'selected' : ''  }} >Fixed Amount</option>
                                                       </select>
                                                   @error('type')
                                                   <span class="text-danger">{{ $message }} </span>
                                                @enderror    
                                            </div>


                                            <div class="col-md-4">
                                                <label for="validationDefault05" class="form-label">Value</label>
                                                 <input value="{{ $coupon->value }}"  type="number" name="value" min="1" class="form-control" id="validationDefault05"  required="">
                                                 @error('value')
                                                   <span class="text-danger">{{ $message }} </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-4">
                                                <label for="validationDefault06" class="form-label">Minimun Cart Value</label>
                                                 <input value="{{ $coupon->min_cart_value }}"  type="number" name="min_cart_value" min="0" class="form-control" id="validationDefault06"  required="">
                                                 @error('min_cart_value')
                                                   <span class="text-danger">{{ $message }} </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-4" {{ $coupon->type === 'fixed' ? 'style=display:none;' : ''}} >
                                                <label for="validationDefault07" class="form-label">Max Discount</label>
                                                    <input value="{{ $coupon->max_discount }}" type="number" name="max_discount" id="validationDefault07" class="form-control" min="0">
                                                     @error('max_discount')
                                                       <span class="text-danger">{{ $message }} </span>
                                                   @enderror
                                            </div>

                                            <div class="col-md-4">
                                                <label for="validationDefault08" class="form-label">Expiry Date</label>
                                                    <input value="{{ $coupon->expires_at }}" type="date" name="expires_at" id="validationDefault08" class="form-control" min="0">
                                                    @error('date')
                                                       <span class="text-danger">{{ $message }} </span>
                                                   @enderror
                                            </div>

                                            <div class="col-md-4">
                                                     <label for="c_status" class="form-label">Type</label>
                                                        <select id="c_status" name="status" class="form-select" required>
                                                            <option value="">Select status</option>                        
                                                            <option value="1" {{ $coupon->status == 1  ? 'selected' : ''  }} > Active</option>
                                                            <option value="0" {{ $coupon->status == 0  ? 'selected' : ''  }} > Inactive</option>
                                                       </select>
                                                   @error('status')
                                                   <span class="text-danger">{{ $message }} </span>
                                                @enderror    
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