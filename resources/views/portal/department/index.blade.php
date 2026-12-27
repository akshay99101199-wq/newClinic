@extends('portal.layouts.app')
@section('title', 'Department')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Departments</h4>
                        <h6>Manage your departments</h6>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li class="me-2">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="page-btn">
                    <button class="btn btn-primary" onclick="addDepart()"><i class="ti ti-circle-plus me-1"></i>Add
                        Department</button>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>id</th>
                                    <th>Department</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="add-department">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="page-wrapper-new p-0">
                        <div class="content">
                            <div class="modal-header">
                                <div class="page-title">
                                    <h4>Add Department</h4>
                                </div>
                                <button type="button" class="close" onclick="closeModal()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="departForm" action="{{ route('department') }}" method="post"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" id="id" name="id">
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Department <span class="text-danger">
                                                        *</span></label>
                                                <input type="text" name="department" id="department"
                                                    class="form-control">
                                                <div class="text-danger" id="department_errors"></div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control" id="description" cols="60" rows="2"></textarea>
                                                <div class="text-danger" id="description_errors"></div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-3 ">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" id="status" class="select">
                                                        <option class="active" selected>Active</option>
                                                        <option class="closed">Inactive</option>
                                                    </select>
                                                    <div class="text-danger" id="status_errors">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary me-2"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        function addDepart() {
            $('#departForm')[0].reset();
            $('#add-department').modal('show');
        }

        function closeModal() {
            $('#departForm')[0].reset();
            $('#add-department').modal('hide');
        }

        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/departmentStatement/0";
            var onDraw = function() {};
            var options = [{
                    "data": null,
                    render: function(data, type, full, meta) {
                        return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    }
                },
                {
                    "data": "department",
                    render: function(data, type, row) {
                        let checked = row.status == "Active" ? "checked" : "";
                        return `
                            <div class="d-flex flex-column align-items-start">
                                <span class="mb-1">${data}</span>
                                <label class="mini-switch">
                                    <input type="checkbox" class="toggle-status"
                                        data-id="${row.id}" ${checked}>
                                    <span class="mini-slider"></span>
                                </label>
                            </div>
                        `;
                    }
                },
                {
                    "data": "description",
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "Active") {
                            var out = `<span class="badge badge-success bg-success">Active</span>`;
                        } else if (full.status == "Closed") {
                            var out = `<span class="badge badge-danger bg-danger">Closed</span>`;
                        }
                        return out;
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        return `<div class="action-icon d-inline-flex">
                            <a href="javascript:void(0);"
                                class="p-2 d-flex align-items-center border rounded me-2"
                                onclick="editData(${full.id})">
                                    <i class="ti ti-edit text-success"></i>
                                </a>
							{{--  <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>  --}}
							</div>`;
                    }
                }
            ];

            datatableSetup(url, options, onDraw);

            $('#departForm').validate({
                rules: {
                    department: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    department: {
                        required: "Department Name Required"
                    },
                    status: {
                        required: "Status Required"
                    }
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass('text-danger', 'red');
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    $('#departForm').append(
                        '<input type="hidden" name="actionType" value="InsertDepartment">');

                    var form = $('#departForm');
                    form.ajaxSubmit({
                        dataType: 'json',
                        beforeSubmit: function() {
                            form.find('button[type="submit"]').html('Please wait...').attr(
                                'disabled', true).addClass('btn-secondary');
                        },
                        complete: function() {
                            form.find('button[type="submit"]').html('Add Company').attr(
                                'disabled', false).removeClass('btn-secondary');
                        },
                        success: function(res) {
                            if (res.statuscode == "0x200" || res.status == "Success") {
                                form[0].reset();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: res.message,
                                    timer: 1000,
                                    showConfirmButton: false
                                }).then(() => {
                                    $('#add-department').modal('hide');
                                    $('#datatable').dataTable().api().ajax.reload();
                                });

                            } else {
                                $(res.errors, function(field, error) {
                                    let input = $('[name="' + field + '"]');
                                    input.addClass('.is-invalid');

                                    if (input.next('.validation-errors').length ===
                                        0) {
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
                }
            });


            $(document).on('change', '.toggle-status', function() {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 'Active' : 'Closed';

                $.ajax({
                    url: "{{ route('department') }}",
                    type: 'POST',
                    data: {
                        id: id,
                        status: status,
                        actionType: 'toggleStatus'
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Wait!',
                            text: 'Processing Data Please Wait.....',
                            didOpen: () => {
                                swal.showLoading();
                            },
                            allowOutsideClick: () => !swal.isLoading()
                        });
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.statucCode === "0x200" || res.status === "Success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: res.message,
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#datatable').dataTable().api().ajax.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: res.message ||
                                    "Unable to update status. Please try again.",
                                icon: "error"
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

        function editData(id){
            $.ajax({
                url: "{{ route('department') }}",
                type: 'POST',
                data: {
                    id: id,
                    actionType: 'editDepart'
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    Swal.fire({
                        title: 'Wait!',
                        text: 'Processing Data Please Wait.....',
                        didOpen: () => {
                            swal.showLoading();
                        },
                        allowOutsideClick: () => !swal.isLoading()
                    });
                },
                dataType: 'json',
                success: function(res) {
                    Swal.close();
                    if (res.statucCode === "0x200" || res.status === "Success") {
                        let data = res.data;
                        if(data){
                            $('#id').val(data.id);
                            $('#department').val(data.department);
                            $('#description').val(data.description);
                            $('#status').val(data.status);
                            $('#add-department').modal('show');
                        }else{
                            $('#id').val('');
                            $('#department').val('');
                            $('#description').val('');
                            $('#status').val('');
                        }
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: res.message ||
                                "Unable to update status. Please try again.",
                            icon: "error"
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
        }
    </script>
@endpush
