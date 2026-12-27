@extends('portal.layouts.app')
@section('title', 'Roles')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Role</h4>
                        <h6>Manage your Role</h6>
                    </div>
                </div>

                <div class="page-btn">
                    <a href="#" class="btn btn-primary" onclick="addRoles()"><i class="ti ti-circle-plus me-1"></i>Add
                        Role</a>
                </div>
            </div>

            <div class="row">

                <!-- Total Companies -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-primary flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Total Roles</p>
                                    <h4>950</h4>
                                </div>
                            </div>
                            <div id="total-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Total Companies -->

                <!-- Total Companies -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-success flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Active Roles</p>
                                    <h4>920</h4>
                                </div>
                            </div>
                            <div id="active-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Total Companies -->

                <!-- Inactive Companies -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-danger flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Inactive Roles</p>
                                    <h4>30</h4>
                                </div>
                            </div>
                            <div id="inactive-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Inactive Companies -->

                <!-- Company Location -->
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-skyblue flex-shrink-0">
                                    <i class="ti ti-map-pin-check fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Roles</p>
                                    <h4>180</h4>
                                </div>
                            </div>
                            <div id="location-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /Company Location -->

            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Roles</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="roleModal">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal-title">Add New Role</h4>
                    <button type="button" class="btn-close custom-btn-close p-0" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form id="roleForm" enctype="multipart/form-data">
                    <div class="modal-body pb-0">
                        <div class="row">
                            <input type="text" hidden name="role_id" id="role_id">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Role <span class="text-danger"> *</span></label>
                                    <input type="text" name="role" id="role" class="form-control">
                                    <div class="text-danger" id="role_errors"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Slug</label>
                                    <input type="text" id="slug" name="slug" class="form-control" readonly>
                                    <div class="text-danger" id="slug_errors"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary me-2" onclick="closeModal()">Cancel</button>
                        <button type="submit" id="submit-btn" class="btn btn-primary">Add Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <span class="avatar avatar-xl bg-danger-transparent rounded-circle text-danger mb-3">
                        <i class="ti ti-trash-x fs-36"></i>
                    </span>
                    <h4 class="mb-1">Confirm Delete</h4>
                    <p class="mb-3">You want to delete all the marked items, this cant be undone once you delete.</p>
                    <div class="d-flex justify-content-center">
                        <a href="javascript:void(0);" class="btn btn-secondary me-3" data-bs-dismiss="modal">Cancel</a>
                        <a href="companies.html" class="btn btn-primary">Yes, Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/roles/0";

            var onDraw = function() {};

            var options = [{
                    "data": null,
                    render: function(data, type, full, meta) {
                        return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    }
                },
                {
                    "data": "name",
                },
                {
                    "data": "slug",
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                        if(full.id == 1 && full.id == 2){
                            return "";
                        }else{
                            return `<div class="action-icon d-inline-flex">
                                <a href="javascript:void(0);"
                                    class="p-2 d-flex align-items-center border rounded me-2"
                                    onclick="editRole(${full.id})">
                                        <i class="ti ti-edit text-success"></i>
                                    </a>
                                </div>`;
                        }
                    }
                }
            ];

            datatableSetup(url, options, onDraw);
            $(document).on('input', '#role', function() {
                let role = $(this).val();
                if (role) {
                    let slug = role.toLowerCase().replace(/\s+/g, '_').replace(/[^a-z0-9_]/g, '');
                    $('#slug').val(slug);
                } else {
                    $('#slug').val('');
                }
            });

            $('#roleForm').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                let role_id = $('#role_id').val();
                formData.append("actionType","roleInsert");

                $.ajax({
                    url: "{{ route('roleindex') }}",
                    type: "post",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $('#submit-btn').html(
                                '<span class="spinner-border spinner-border-sm me-1"></span>Saving...'
                            )
                            .attr('disabled', true);
                    },
                    success: function(res) {
                        $('#submit-btn').html('<i class="ri-save-line me-1"></i>Save Role')
                            .attr('disabled',
                                false);
                        if (res.statuscode == "0x200" || res.status == "Success") {
                            $('#roleForm')[0].reset();
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: res.message,
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#roleModal').modal('hide');
                                $('#datatable').dataTable().api().ajax.reload();
                            });

                        } else {
                            $(res.errors, function(field, error) {
                                let input = $('[name="' + field + '"]');
                                input.addClass('.is-invalid');

                                if (input.next('.validation-errors').length === 0) {
                                    input.after(
                                        '<p class="text-danger validation-errors">' +
                                        error[0] + '</p>');
                                }
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: "Technical Error",
                            text: xhr.responseJSON?.message ||
                                "Unable to process your request. Please try again later.",
                            icon: "error"
                        });
                    }
                });
            });
        });

        function addRoles() {
            $('#roleForm')[0].reset();
            $('#role_id').val('');
            $('#roleModal').modal('show');
            $('#modal-title').text('Add New Role');
        }

        function closeModal() {
            $('#roleForm')[0].reset();
            $('#roleModal').modal('hide');
        }

        function editRole(id) {
            let actionType = 'editRole';

            $.ajax({
                url: "{{ route('roleindex') }}",
                type: 'post',
                data: {
                    id: id,
                    actionType: actionType
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    Swal.fire({
                        title: "Loading...",
                        text: "Fetching role details.",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                dataType: 'json',
                success: function(res) {
                    Swal.close();
                    if (res.statuscode == "0x200" || res.status == "Success") {
                        let data = res.data;

                        if (data) {
                            $('#role_id').val(data.id);
                            $('#role').val(data.name);
                            $('#slug').val(data.slug);
                            $('#submit-btn').html('<i class="ri-save-line me-1"></i>Update Role');
                            $('#roleModal').modal('show');
                            $('#modal-title').text('Update Role');
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to fetch role details.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#FF7A00'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Failed to load role details.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        }
    </script>
@endpush
