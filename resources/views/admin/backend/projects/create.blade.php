@extends('admin.admin_master')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="content">

    <!-- Start Content-->
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Add Project
                </h4>
            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-body">
                        <div class="tab-pane pt-4" id="profile_setting" role="tabpanel" aria-labelledby="setting_tab">
                            <div class="row">

                                <div class="row">
                                    <div class="col-lg-12 col-xl-12">
                                        <div class="card border mb-0">

                                            <div class="card-header">
                                                <div class="row align-items-center">
                                                    <div class="col">
                                                        <h4 class="card-title mb-0">Add Project</h4>
                                                    </div>
                                                    <!--end col-->
                                                </div>
                                            </div>

                                            <form action="{{ route('admin.backend.projects.store') }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <div class="card-body">

                                                    <div class="row">
                                                        <!-- Title -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input class="form-control" type="text" name="title">
                                                            </div>
                                                        </div>

                                                        <!-- Client -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Client</label>
                                                                <input class="form-control" type="text" name="client">
                                                            </div>
                                                        </div>

                                                        <!-- Service -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Service</label>
                                                                <input class="form-control" type="text" name="service">
                                                            </div>
                                                        </div>

                                                        <!-- Duration -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Duration</label>
                                                                <input class="form-control" type="text" name="duration">
                                                            </div>
                                                        </div>

                                                        <!-- Link -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Link</label>
                                                                <input class="form-control" type="text" name="link">
                                                            </div>
                                                        </div>

                                                        <!-- Image -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="row">

                                                                <div class="col-12 col-md-9">
                                                                    <div class="form-group mb-3">
                                                                        <label class="form-label">Image</label>
                                                                        <input class="form-control" type="file"
                                                                            name="image" id="image">
                                                                    </div>
                                                                </div>

                                                                <!-- Image preview -->
                                                                <div class="col-12 col-md-3">
                                                                    <div class="form-group mb-3">
                                                                        <label class="form-label"></label>
                                                                        <div class="col-lg-12 col-xl-12">
                                                                            <img id="showImage"
                                                                                src="{{ url('upload/no_image.jpg') }}"
                                                                                class="rounded-circle avatar-xxl img-thumbnail float-end"
                                                                                alt="image slider">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>

                                                    <!-- Description -->
                                                    <div class="form-group mb-3 row">
                                                        <label class="form-label">Description</label>
                                                        <div class="col-lg-12 col-xl-12">
                                                            <textarea name="description"
                                                                class="form-control"></textarea>
                                                        </div>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary">Save Changes</button>

                                                </div>
                                                <!--end card-body-->
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div> <!-- end education -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
$(document).ready(function() {
    $('#image').change(function(e) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#showImage').attr('src', e.target.result);
        }
        reader.readAsDataURL(e.target.files['0']);
    })
})
</script>

@endsection