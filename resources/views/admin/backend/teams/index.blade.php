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
                        <h5 class="card-title mb-0">All Team Members</h5>
                        <a href="{{ route('admin.backend.teams.create') }}" class="btn btn-success">Add Team Member</a>
                    </div><!-- end card header -->


                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap ">
                            <thead>
                                <tr>
                                    <!-- <th>Sl</th> -->
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teams as $key=> $item)
                                <tr>
                                    <!-- <td>{{ $key+1 }}</td> -->
                                    <td> <img src="{{ asset($item->image) }}" style="width:70px; height:40px;"> </td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->position }}</td>
                                    <td class="">
                                        <a href="{{route('admin.backend.teams.edit', $item->id)}}"
                                            class="btn btn-success btn-sm"><i class="fa-solid fa-pencil"></i></a>
                                        <form action="{{ route('admin.backend.teams.destroy', $item->id) }}"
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
