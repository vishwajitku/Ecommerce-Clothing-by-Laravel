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
                                            <a href="{{ route('product.add') }}" class="btn btn-secondary" >
                                                Add Product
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
                                     <th>Image</th>
                                     <th>Name</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Sku</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <img  src="{{ !empty($item->thumbnail) ? url($item->thumbnail)
                                                : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                          alt="image profile">
                                    </td>
                                   
                                    <td>{{ Str::limit($item->name ,13 ) }}</td>
                                    <td>{{ $item->category->category_name }}</td>
                                    <td>{{ $item->subcategory->subcategory_name }}</td>
                                    <td>{{ $item->price }}</td>
                                    <td>
                                         
                                         <span class="badge bg-secondary  py-1 fs-6">
                                            {{ $item->stock }}
                                        </span>
                                    </td>
                                    <td>
                                         <span class="badge text-bg-light px-2 py-1 ">
                                            {{ $item->sku }}
                                        </span>
                                     </td>
                                  
                                    
                                    <td>
                                        <a href="{{ route('product.details' , $item->id ) }}" class="btn btn-warning editcats btn-sm" >
                                             <span class="mdi mdi-eye-circle fs-5"></span>
                                        </a>
                                        <a href="{{ route('product.edit' , $item->id ) }}" class="btn btn-primary editcats btn-sm" >
                                            <span class="mdi mdi-invoice-edit fs-5"></span>

                                        </a>
                                        @if($item->status == 'active')
                                        <a href="{{ route('switch' , $item->id ) }}" class="btn btn-success editcats btn-sm" >
                                            <span class="mdi mdi-toggle-switch fs-5"></span>
                                        </a>
                                        @else 
                                           <a href="{{ route('switch' , $item->id ) }}" class="btn btn-info editcats btn-sm" >
                                            <span class="mdi mdi-toggle-switch-off fs-5"></span>
                                        </a>
                                        @endif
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