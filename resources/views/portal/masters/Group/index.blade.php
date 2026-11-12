@extends('portal.layouts.app')
@section('title', 'Group Master')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Group Master Management</h4>
                        <h6>Manage Your Groups</h6>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li class="me-2">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="page-btn">
                    <button class="btn btn-primary" onclick="addGroup()"><i class="ti ti-circle-plus me-1"></i>Add
                        Groups</button>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr. No</th>
                                    <th>Group Name</th>
                                    {{--  <th>Group Code</th>  --}}
                                    <th>Type</th>
                                    <th>Group Nature</th>
                                    <th>Status</th>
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
    <div class="modal fade" id="groupOffcanvas">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content">
                        <div class="modal-header">
                            <div class="page-title">
                                <h4 id="page-title">Add Financial Year</h4>
                            </div>
                            <button type="button" class="close" onclick="closeOffcanvas()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="groupForm" action="{{ route('groups') }}" method="post"
                            enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="modal-body">
                                <div class="row">
                                    <input type="hidden" id="group_id" name="group_id">
                                    <div class="col-lg-6">

                                        <label class="form-label">Type<span class="text-danger">
                                                *</span></label>
                                        <select class="select" id="group_type" name="group_type">
                                            <option value="Select" selected>Select Type</option>
                                            <option value="Asset">Asset</option>
                                            <option value="Liability">Liability</option>
                                            <option value="Capital">Capital</option>
                                            <option value="Trading">Trading</option>
                                            <option value="Expenses">Expenses</option>
                                            <option value="Income">Income</option>
                                        </select>
                                        <div class="is-invalid text-danger" id="group_type_errors"></div>

                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label">Group Name<span class="text-danger">
                                                *</span></label>
                                        <input type="text" id="group_name" name="group_name" class="form-control"
                                        placeholder="Enter Name">
                                        <div class="text-danger" id="group_name_errors"></div>
                                    </div>
                                    {{--  <div class="col-lg-6">
                                        <label class="form-label">Group Code</label>
                                        <input type="text" id="groupCode" name="groupCode" value="{{ $groupCode }}"
                                        class="form-control form-control-sm" placeholder="Enter Group Code" readonly>
                                        <div class="text-danger" id="groupCode_errors">
                                        </div>
                                    </div>  --}}
                                    <div class="col-lg-6">
                                        <label class="form-label">Dr/Cr</label>
                                        <select class="select" id="group_nature" name="group_nature">
                                            <option value="Select" selected>Select Nature</option>
                                            <option value="Dr">Dr</option>
                                            <option value="Cr">Cr</option>
                                         </select>
                                        <div class="text-danger" id="group_nature_errors">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label">Status</label>
                                        <select class="select" id="groupStatus" name="groupStatus">
                                            <option value="Select" selected>Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                         </select>
                                        <div class="text-danger" id="groupStatus_errors">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary me-2"
                                        onclick="closeOffcanvas()">Cancel</button>
                                    <button type="submit" id="add-btn" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#group_nature','#group_type','#groupStatus').on('change', function () {
                if ($(this).val() === 'Select') {
                    $(this).val('');
                }
            });

            var url = "{{ url('admin/master/fetch') }}/GroupMaster/0";
            var options = [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "group_name"
                },
                {
                    data: "group_type"
                },
                {
                    data: "group_nature"
                },
                {
                    data: "status",
                    className: "text-center",
                    render: function(data) {
                        if (data == '1') {
                            return `<span class="badge bg-success">Active</span>`;
                        } else {
                            return `<span class="badge bg-danger">Inactive</span>`;
                        }
                    }
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                         if (full.can_change === 'Yes') {
                        return `<div class="action-icon d-inline-flex">
                            <a href="javascript:void(0);"
                                class="p-2 d-flex align-items-center border rounded me-2"
                                onclick="editGroup(${full.id})">
                                    <i class="ti ti-edit"></i>
                                </a>
							</div>`;
                         }
                         return '';
                    }
                }

                {{--  {
                    data: "id",
                    className: "text-center",
                    render: function(data, type, row) {
                        if (row.can_change === 'Yes') {
                            return `
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown"
                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item edit-item-btn"
                                                onclick="editGroup(${data})">
                                                <i class="ri-pencil-fill align-bottom me-2 text-success "></i>
                                                Update</a></li>
                                        <li>
                                            <a class="dropdown-item remove-item-btn"
                                                onclick="deleteGroup(${data})">
                                                <i
                                                    class="ri-delete-bin-fill align-bottom me-2 text-danger "></i>
                                                Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            `;
                        }
                        return '';
                    }
                }  --}}
            ];
            datatableSetup(url, options);
        });

        function addGroup() {
            $('#groupForm')[0].reset();
            $('#group_id').val('');
            $('#exampleModalLabel').text('Add Group').css('color', '#fff');
            $('#groupOffcanvas').modal('show');
        }

        function closeOffcanvas() {
            $('#groupForm')[0].reset();
            $('#groupOffcanvas').modal('hide');
        }


        function editGroup(id) {
            let actionType = "editGroup";

            $.ajax({
                url: "{{ route('groups') }}",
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
                        title: 'Please wait...',
                        text: 'Processing request...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $('.validation-error').remove();
                    $('input, select').removeClass('is-invalid');
                },
                dataType: 'json',
                success: function(res) {
                    Swal.close();
                    if (res.status === true) {
                        let data = res.data;

                        if (data) {
                            $('#group_id').val(data.id);
                            $('#group_type').val(data.group_type);
                            $('#group_name').val(data.group_name);
                            $('#groupCode').val(data.group_code);
                            $('#group_nature').val(data.group_group_nature);
                            $('#groupStatus').val(data.status);
                            $('#exampleModalLabel').text('Edit Group').css('color', '#fff');

                            if (!groupOffcanvas) {
                                groupOffcanvas = new bootstrap.Offcanvas(document.getElementById(
                                    'groupOffcanvas'));
                            }
                            groupOffcanvas.show();
                        } else {
                            $('#group_id').val('');
                            $('#group_type').val('');
                            $('#group_name').val('');
                            $('#groupCode').val('');
                            $('#group_nature').val('');
                            $('#groupStatus').val('');

                            if (groupOffcanvas) {
                                groupOffcanvas.hide();
                            }
                        }
                    } else {
                        Swal.close();
                        $.each(res.errors, function(field, error) {
                            let input = $('name="' + field + '');
                            input.addClass('validation-error');

                            if (input.next('.validation-error').length === 0) {
                                input.after('<p class="validation-error text-danger">' + error[0] +
                                    '</p>');
                            }
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: xhr.responseJSON?.messages || 'Something went wrong. Please try again.'
                    });
                    console.error(xhr.responseText);
                }
            });
        }

        function deleteGroup(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    let actionType = 'deleteGroup';
                    $.ajax({
                        url: "{{ route('groups') }}",
                        type: 'post',
                        data: {
                            id: id,
                            actionType: actionType
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res.status === true) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted',
                                    text: res.messages,
                                    timer: 1000,
                                    showConfirmButton: false
                                }).then(() => {
                                    closeOffcanvas();
                                    $('#datatable').dataTable().api().ajax.reload();
                                });
                            } else {
                                $(res.errors, function(field, error) {
                                    let input = $('name="' + field + '"');
                                    input.addClass('.is-invalid');

                                    if (input.next('validation-error').length === 0) {
                                        input.after(
                                            '<p class="text-danger validation-error">' +
                                            error[0] + '</p>');
                                    }
                                });

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Failed',
                                    text: 'Please fix the highlighted errors.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: xhr.responseJSON?.messages || 'Something went wrong. Please try again.'
                            });
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        }


        $(document).ready(function() {
             $('#groupForm').validate({
                rules: {
                    group_name: {
                        required: true
                    },
                    group_type: {
                        required: true
                    },
                    groupStatus: {
                        required: true
                    },
                    group_nature: {
                        required: true
                    }
                },
                messages: {
                    group_name: {
                        required: "Enter Group Name"
                    },
                    group_type: {
                        required: "Select Group Type"
                    },
                    groupStatus: {
                        required: "Select Group Status"
                    },
                    group_nature: {
                        required: "Select group_nature Dr or Cr"
                    }
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass("text-danger validation-error");
                    if (element.closest('.input-group').length) {
                        error.insertAfter(element.closest('.input-group'));
                    } else {
                        error.insertAfter(element);
                    }
                },
                submitHandler: function() {
                    var actionType = $('group_id').val() ? "groupUpdate" : "groupInsert";
                    $('#groupForm').append(
                        '<input type="hidden" name="actionType" value="">');
                    $('input[name="actionType"]').val(actionType);
                    var form = $('#groupForm');
                    form.ajaxSubmit({
                        dataType: 'json',
                        beforeSubmit: function() {
                            form.find('button[type="submit"]').html('Please wait...').attr(
                                'disabled', true).addClass('btn-secondary');
                        },
                        complete: function() {
                            form.find('button[type="submit"]').html('Add FY').attr(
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
                                    closeOffcanvas();
                                    $('#datatable').dataTable().api().ajax.reload();
                                });

                            } else {
                                $(res.errors, function(field, error) {
                                    let input = $('name="' + field + '"');
                                    input.addClass('.is-invalid');

                                    if (input.next('validation-error').length === 0) {
                                        input.after(
                                            '<p class="text-danger validation-error">' +
                                            error[0] + '</p>');
                                    }
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                title: "Technical Error",
                                text: xhr.responseJSON?.message || "Unable to process your request. Please try again later.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush
