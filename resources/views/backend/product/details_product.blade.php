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
                                            <a href="{{ route('product.show') }}" class="btn btn-secondary" >
                                                 Product
                                            </a>
                                        </div>


<div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0"></h5>
                                    </div><!-- end card header -->

                                    <div class="card-body">
                                            <table class="table table-bordered mb-0">
                                              
                                              
                                                    
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>Thumbnail</td>
                                                        <td><img  src="{{ !empty($data->thumbnail) ? url($data->thumbnail)
                                                          : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                                           alt="image profile">
                                                         </td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">2</th>
                                                        <td>MultiImage</td>
                                                        <td>
                                                          @foreach($multiImg as $image )  
                                                          <img  src="{{ !empty($image->image) ? url($image->image)
                                                          : url('upload/no_image.jpg')  }}" class="float-start mt-2" style="height:40px;width:50px; object-fit:cover;"
                                                           alt="image profile">
                                                           @endforeach
                                                         </td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">3</th>
                                                        <td>Name</td>
                                                        <td>{{ $data->name}}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">4</th>
                                                        <td>Category</td>
                                                        <td>{{ $data->category_id}}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">5</th>
                                                        <td>Subcategory</td>
                                                        <td>{{ $data->subcategory_id}}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">6</th>
                                                        <td>Slug</td>
                                                        <td>{{ $data->slug}}</td>  
                                                    </tr>
                                                    <tr>
                                                       <th scope="row">7</th>
                                                        <td>Discount price</td>
                                                        <td>{{ $data->discount_price}}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">8</th>
                                                        <td>sku </td>
                                                        <td>{{ $data->sku }}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">9</th>
                                                        <td>Stock</td>
                                                        <td>
                                                            <span class="badge bg-secondary px-2 py-1 fs-6">
                                                                {{ $data->stock }}
                                                            </span>
                                                        </td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">10</th>
                                                        <td>Short Description</td>
                                                        <td>{{ $data->short_description }}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">11</th>
                                                        <td>Long Description</td>
                                                        <td>{!! $data->long_description !!}</td>  
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">12</th>
                                                        <td>Status</td>
                                                        <td>
                                                            @if( $data->status == 'active')
                                                                <span class="text-success"> {{ $data->status }}</span>
                                                            @else
                                                                <span class="text-danger"> {{ $data->status }}</span>
                                                            @endif  
                                                        </td>  
                                                    </tr>

                                              
                                              
                                            </table>
                                        
                                    </div>
                                </div>
                            </div>







</div>
</div>















@endsection