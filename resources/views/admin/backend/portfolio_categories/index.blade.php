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
                        <h5 class="card-title mb-0">Portfolio Categories</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#standard-modal">
                            Add Portfolio Category
                        </button>
                    </div><!-- end card header -->


                    <div class="card-body">
                        <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap ">
                            <thead>
                                <tr>
                                    <!-- <th>Sl</th> -->
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($portfolio_categories as $key=> $item)
                                <tr>
                                    <td>{{ $item->category_name }}</td>
                                    <td>{{ $item->slug }}</td>
                                    <td class="">
                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#model-for-update" id="{{$item->id}}"
                                            onclick="categoryEdit(this.id)">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>

                                        <form
                                            action="{{ route('admin.backend.portfolio_categories.destroy', $item->id) }}"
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



<!-- Default Modal -->
<div class="modal fade" id="standard-modal" tabindex="-1" aria-labelledby="standard-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="standard-modalLabel">Add Portfolio Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.backend.portfolio_categories.store') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group col-md-12">
                        <label for="category_name" class="form-label">Portfolio Category Name</label>
                        <input type="text" name="category_name" class="form-control" id="category_name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Modal -->
<div class="modal fade" id="model-for-update" tabindex="-1" aria-labelledby="standard-modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="standard-modalLabel">Edit Portfolio Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post" id="updateCategoryForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="category_id" id="category_id">

                <div class="modal-body">
                    <div class="form-group col-md-12">
                        <label for="category_name" class="form-label">Portfolio Category Name</label>
                        <input type="text" name="category_name" class="form-control" id="category">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
function categoryEdit(id) {
    $.ajax({
        type: 'GET',
        url: `/admin/backend/portfolio_categories/${id}/edit`,
        dataType: 'json',

        success: function(data) {

            // Fill form fields
            $('#category').val(data.category_name);
            $('#category_id').val(data.id);
            console.log(data);


            // Dynamically set update route
            $('#updateCategoryForm').attr(
                'action',
                `/admin/backend/portfolio_categories/${data.id}`
            );
        }


    })
}
</script>


@endsection