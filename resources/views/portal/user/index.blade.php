@extends('portal.layouts.app')
@section('title', 'Employee')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Employees</h4>
                        <h6>Manage your employees</h6>
                    </div>
                </div>

                <div class="page-btn">
                    <a href="{{ route('pages', ['type' => 'addemployee']) }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Add Employee</a>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-purple border-0">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-white">Total Employee</p>
                                <h4 class="text-white" id="total_user"></h4>
                            </div>
                            <div>
                                <span class="avatar avatar-lg bg-purple-900"><i class="ti ti-users-group"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-teal border-0">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-white">Active</p>
                                <h4 class="text-white" id="total_active"></h4>
                            </div>
                            <div>
                                <span class="avatar avatar-lg bg-teal-900"><i class="ti ti-user-star"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-secondary border-0">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-white">Inactive</p>
                                <h4 class="text-white" id="total_closed"></h4>
                            </div>
                            <div>
                                <span class="avatar avatar-lg bg-secondary-900"><i
                                        class="ti ti-user-exclamation"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-info border-0">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <p class="mb-1 text-white">New Joiners</p>
                                <h4 class="text-white" id="new_joiners"></h4>
                            </div>
                            <div>
                                <span class="avatar avatar-lg bg-info-900"><i class="ti ti-user-check"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- product list -->
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Emp. Code</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Gender</th>
                                    <th>Role No</th>
                                    <th>Clinic Name</th>
                                    <th>Address</th>
                                    <th>Pin Code</th>
                                    <th>Pan Card</th>
                                    <th>Aadhar Card</th>
                                    <th>Account</th>
                                    <th>Bank</th>
                                    <th>IFSC</th>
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
    </div>
    <div class="modal fade bd-example-modal-xl" id="permissionModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Employee Permission</h5>
                </div>
                <form id="permissionForm" class="flex-grow-1 d-flex flex-column h-100">
                    <div class="p-1 flex-shrink-0">
                        <input type="hidden" name="permission_id" id="permission_id">
                        <input type="hidden" name="emp_id" id="emp_id" />
                    </div>
                    <div class="permission-container px-2 pb-2">
                        <div class="table-responsive border rounded"
                            style="max-height: 450px; overflow-y: auto; overflow-x: auto;">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light"
                                    style="position: sticky; top: 0; z-index: 2;">
                                    <tr>
                                        <th style="width: 230px;">Section Category</th>
                                        <th>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span>Permissions</span>
                                                <div class="form-check mb-0">
                                                    <input type="checkbox" class="form-check-input" id="selectall">
                                                    <label class="form-check-label fw-semibold" for="selectall">
                                                        Select All
                                                    </label>
                                                </div>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($groupedPermissions))
                                        @foreach ($groupedPermissions as $module => $actions)
                                            @php
                                                $displayName = preg_replace('/(?<!^)[A-Z]/', ' $0', $module);
                                                $rowId = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $module));
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="form-check mb-0">
                                                        <input type="checkbox" class="form-check-input select-module"
                                                            id="module_{{ $rowId }}"
                                                            data-module="{{ $rowId }}">

                                                        <label class="form-check-label fw-semibold"
                                                            for="module_{{ $rowId }}">
                                                            {{ $displayName }}
                                                        </label>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="row">
                                                        @foreach ($actions as $action)
                                                            @php
                                                                $cleanAction = ucfirst($action);
                                                                $id =$rowId .'_' .strtolower(    preg_replace('/[^a-zA-Z0-9]/', '_', $action),);
                                                            @endphp

                                                            <div class="col-md-3 col-sm-6 py-1">
                                                                <div class="form-check mb-1">
                                                                    <input type="checkbox"
                                                                        class="form-check-input permission-checkbox"
                                                                        name="permissions[{{ $module }}][{{ $action }}]"
                                                                        id="{{ $id }}"
                                                                        data-module="{{ $rowId }}">

                                                                    <label class="form-check-label"for="{{ $id }}">{{ $cleanAction }} {{ $displayName }}</label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Assign Permissions</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#selectall').on('change', function() {
                let checked = $(this).is(':checked');
                $('.permission-checkbox, .select-module').prop('checked', checked);
            });

            // Module Wise Select All
            $(document).on('change', '.select-module', function() {

                let module = $(this).data('module');
                let checked = $(this).is(':checked');

                $('.permission-checkbox[data-module="' + module + '"]')
                    .prop('checked', checked);

                updateGlobalCheckbox();
            });

            // Individual Permission Checkbox
            $(document).on('change', '.permission-checkbox', function() {
                let module = $(this).data('module');
                let total = $('.permission-checkbox[data-module="' + module + '"]').length;
                let checked = $('.permission-checkbox[data-module="' + module + '"]:checked').length;
                $('.select-module[data-module="' + module + '"]')
                    .prop('checked', total === checked);

                updateGlobalCheckbox();
            });

            // Update Global Select All
            function updateGlobalCheckbox() {
                let total = $('.permission-checkbox').length;
                let checked = $('.permission-checkbox:checked').length;
                $('#selectall').prop('checked', total === checked);
            }
        });



        function permission(id) {
            let actionType = "getEmployeeData";
            $.ajax({
                url: "{{ route('assignpermissions') }}",
                type: "post",
                data: {id,actionType},
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    Swal.fire({
                        title: 'Please wait...',
                        text: 'Fetching employee details...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(res) {
                    Swal.close();
                    if (res.status == "success") {
                        $('#emp_id').val(res.user.id);

                        if (res.user) {
                            $('#permission_id').val(res.user.id);
                        } else {
                            $('#permission_id').val('');
                        }

                        // Clear all checkboxes before populating
                        $('#permissionModal input[type="checkbox"]').prop('checked', false);
                        if (res.permissions && res.permissions.length > 0) {
                            res.permissions.forEach(function(permissionString) {
                                let parts = permissionString.split('.');
                                if (parts.length === 2) {
                                    let module = parts[0];
                                    let action = parts[1];
                                    let selector = 'input[name="permissions[' + module + '][' + action +
                                        ']"]';
                                    $(selector).prop('checked', true);
                                }
                            });
                        }
                        $('#permissionModal').modal('show');
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Something went wrong. Please try again.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        }

        $(document).on('submit', '#permissionForm', function(event) {
            event.preventDefault();
            let form = new FormData(this);
            form.append('actionType', 'permissionSave');
            $.ajax({
                url: "{{ route('assignpermissions') }}",
                type: 'post',
                data: form,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $('#permissionForm').find('button[type="submit"]')
                        .html(
                            '<span class="spinner-border spinner-border-sm me-1"></span> Processing...')
                        .attr('disabled', true)
                        .addClass('btn-loading');

                    Swal.fire({
                        title: 'Processing...',
                        text: 'Assigning permissions...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(res) {
                    $('#permissionForm').find('button[type="submit"]')
                        .html('Assign Permissions')
                        .attr('disabled', false)
                        .removeClass('btn-loading');

                    if (res.status == "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: res.messages,
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true,
                        });
                    } else {
                        $.each(res.errors, function(field, error) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('is-invalid');
                            input.after('<p class="text-danger validation-error">' + error[0] +
                                '</p>');
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Failed',
                            text: 'Please fix the highlighted errors.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#059669'
                        });
                    }
                },
                error: function(xhr) {
                    $('#permissionForm').find('button[type="submit"]')
                        .html('Assign Permissions')
                        .attr('disabled', false)
                        .removeClass('btn-loading');

                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: xhr.responseJSON?.messages ||
                            'Something went wrong. Please try again.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        });



        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/emloyees/0";

            var onDraw = function() {
                var table = $('#datatable').DataTable();

                // Current loaded rows
                var data = table.rows().data().toArray();

                // Counts from loaded data
                var activeCount = data.filter(function(row) {
                    return row.status == 'active' && row.role_id != 1;
                }).length;

                var closedCount = data.filter(function(row) {
                    return row.status == 'closed' && row.role_id != 1;
                }).length;

                var totalCount = activeCount + closedCount;

                // New joiners today
                var today = new Date().toISOString().split('T')[0];

                var newJoiners = data.filter(function(row) {
                    return row.created_at &&
                        row.created_at.split(' ')[0] == today &&
                        row.role_id != 1;
                }).length;

                $('#total_user').text(totalCount);
                $('#total_active').text(activeCount);
                $('#total_closed').text(closedCount);
                $('#new_joiners').text(newJoiners);
            };

            var options = [{
                    "data": null,
                    render: function(data, type, full, meta) {
                        return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    }
                },
                {
                    "data": "emp_code",
                },
                {
                    "data": "name",
                },
                {
                    "data": "mobile",
                },
                {
                    "data": "email",
                },
                {
                    "data": "gender",
                },
                {
                    "data": "rolename",
                },
                {
                    "data": "clinicname",
                },
                {
                    "data": "address",
                },
                {
                    "data": "pincode",
                },

                {
                    "data": "pancard",
                },
                {
                    "data": "aadharcard",
                },
                {
                    "data": "account",
                },
                {
                    "data": "bank",
                },
                {
                    "data": "ifsc",
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "active") {
                            var out = `<span class="badge badge-success bg-success">Active</span>`;
                        } else if (full.status) {
                            var out = `<span class="badge badge-warning bg-warning">Inactive</span>`;
                        }
                        return out;
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {

                        if (full.role_id == 1) {
                            return "";
                        }

                        return `
                            <div class="action-icon d-inline-flex">

                                {{--  <a href="javascript:void(0);"
                                class="p-2 d-flex align-items-center border rounded me-2"
                                onclick="viewData(${full.id})">
                                    <i class="ti ti-eye text-success"></i>
                                </a>  --}}

                                <a href="{{ url('admin/pages/editEmployee') }}/${full.id}"
                                class="p-2 d-flex align-items-center border rounded me-2">
                                    <i class="ti ti-edit text-success"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-soft-danger btn-icon"
                                    onclick="permission(${full.id})"
                                    data-bs-toggle="tooltip" title="Assign Permissions">
                                    <i class="fa fa-user-shield fs-14"></i>
                                </button>

                                {{--  <a href="javascript:void(0);"
                                class="p-2 d-flex align-items-center border rounded"
                                data-bs-toggle="modal"
                                data-bs-target="#delete_modal">
                                    <i class="ti ti-trash"></i>
                                </a>  --}}

                            </div>
                        `;
                    }
                }

            ];

            datatableSetup(url, options, onDraw);
        });



        function deleteLedger(id) {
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
                    let actionType = 'deleteLedgers';

                    $.ajax({
                        url: "{{ route('ledgers') }}",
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
                            if (res.statuscode == "0x200" || res.status == "Success") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted',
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
                                        input.after('<p class="text-danger validation-error">' +
                                            error[0] + '</p>');
                                    }
                                });

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Failed',
                                    text: res.message || 'Please fix the highlighted errors.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: res.message || 'Server Error',
                                text: xhr.responseText.message ||
                                    'Something went wrong. Please try again.'
                            });
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        }
    </script>
@endpush
