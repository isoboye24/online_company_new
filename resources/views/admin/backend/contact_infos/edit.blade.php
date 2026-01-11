@extends('admin.admin_master')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="content">

    <!-- Start Content-->
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Edit Contact Info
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
                                                        <h4 class="card-title mb-0">Edit Contact Info</h4>
                                                    </div>
                                                    <!--end col-->
                                                </div>
                                            </div>

                                            <form
                                                action="{{ route('admin.backend.contact_infos.update', $contact_info->id) }}"
                                                method="POST" enctype="multipart/form-data">

                                                @csrf
                                                @method('PUT')

                                                <input type="hidden" name="id" value="{{ $contact_info->id }}">

                                                <div class="card-body">

                                                    <div class="row">
                                                        <!-- Title -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Title</label>
                                                                <input class="form-control" type="text" name="title"
                                                                    value="{{ $contact_info->title }}">
                                                            </div>
                                                        </div>

                                                        <!-- Info -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Info</label>
                                                                <input class="form-control" type="text" name="info"
                                                                    value="{{ $contact_info->info }}">
                                                            </div>
                                                        </div>

                                                        <!-- Icon -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Icon</label>
                                                                <input class="form-control" type="text" name="icon"
                                                                    value="{{ $contact_info->icon }}">
                                                            </div>
                                                        </div>

                                                        <!-- Link -->
                                                        <div class="col-12 col-md-6">
                                                            <div class="form-group mb-3">
                                                                <label class="form-label">Link</label>
                                                                <input class="form-control" type="text" name="link"
                                                                    value="{{ $contact_info->link }}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary">Update
                                                        Changes</button>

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

@endsection
