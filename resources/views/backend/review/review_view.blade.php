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
                                    <th>Product</th>
                                    <th>User</th>
                                    <th>Rating</th>
                                    <th>Content</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reviews as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $item->review)
                                                <span style="color: gold; font-size:18px;">★</span>
                                            @else
                                                <span style="color: #ccc; font-size:18px;">☆</span>
                                            @endif
                                        @endfor


                                    </td>
                                    <td>{{ Str::limit($item->content , '30' , '..') }}
                                         <a type="button"  class="show_notes_return" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                           <input type="hidden" class="notes" value="{{$item->content}}">
                                                  <span class="mdi mdi-eye" style="font-size: 18px;"></span>
                                       </a>                                        

                                    </td>                                    
                                    <td>
                                     @if($item->status == 1)
                                        <a href="{{ route('switch.review' , $item->id ) }}" class="btn btn-success editcats btn-sm" >
                                            Active
                                        </a>
                                        @else 
                                           <a href="{{ route('switch.review' , $item->id ) }}" class="btn btn-danger editcats btn-sm" >
                                            Inactive
                                        </a>
                                        @endif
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