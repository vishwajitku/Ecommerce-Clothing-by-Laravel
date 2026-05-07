@extends('backend.admin_master')
@section('admin')

         
<div class="content">
  
    <div class="container-xxl">
        <!-- Datatables  -->
                          <div class="d-flex flex-wrap gap-2 mb-3 mt-3">
                                          <a href="{{ route('post.add') }}" class="btn btn-secondary">
                                                Add Post
                                            </a>

                        </div>                                 
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Post</h5>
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
                                    <th>Thumbnail</th>
                                    <th>Category</th>
                                    <th>Title</th>
                                    <th>description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                     <td>
                                        <img
                                            src="{{ asset($item->thumbnail) ?? asset('upload/no_image.jpg') }}"
                                            style="
                                                width: 50px;
                                                height: 50px;
                                                object-fit: cover;
                                            "
                                        />
                                    </td>

                                    <td>{{ $item->blog->category_name }}</td>
                                    <td>{{ $item->post_title }}</td>
                                    <td>{{ Str::limit($item->description , 10 , '...') }}</td>
                                    <td>
                                       <a
                                            href="{{ route('edit.post', $item->id) }}"
                                            class="btn btn-primary"
                                        >
                                            Edit
                                        </a>
                                        <a
                                          id="delete"
                                            href="{{ route('delete.post', $item->id) }}"
                                            class="btn btn-danger"
                                        >
                                            Delete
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