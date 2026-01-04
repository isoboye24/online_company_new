@extends('admin.admin_master')
@section('admin')

<div class="content">
    <!-- Start Content-->
    <div class="container-xxl">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">

        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Blog Posts</h5>
                        <a href="{{ route('admin.backend.blog_posts.create') }}" class="btn btn-success">Add
                            Blog Post</a>
                    </div><!-- end card header -->


                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap ">
                            <thead>
                                <tr>
                                    <!-- <th>Sl</th> -->
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Image</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blog_posts as $key=> $item)
                                <tr>
                                    <td>{{ $item->post_title }}</td>
                                    <td>{{ $item->post_slug }}</td>
                                    <td> <img src="{{ asset($item->image) }}" style="width:70px; height:40px;"> </td>
                                    <td>{{ $item->category->category_name }}</td>
                                    <td>{{ Str::limit($item->description, 50, '...')  }}</td>
                                    <td class="">
                                        <a href="{{route('admin.backend.blog_posts.edit', $item->id)}}"
                                            class="btn btn-success btn-sm"><i class="fa-solid fa-pencil"></i></a>
                                        <form action="{{ route('admin.backend.blog_posts.destroy', $item->id) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" id="delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>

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
