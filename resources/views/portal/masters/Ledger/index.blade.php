@extends('portal.layouts.app')
@section('title', 'Ledger Master')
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
@push('scripts')
    <script>
        $(document).ready(function() {
            var url = "{{ url('masters/master/fetch') }}/LedgerMaster/0";
            var options = [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "ledger_name"
                },
               {
                    data: "opening_amount",
                    render: function (data) {
                        let formatted = parseFloat(data).toLocaleString('en-IN', {
                            style: 'currency',
                            currency: 'INR'
                        });

                        return `<span class="badge bg-primary">${formatted}</span>`;
                    }
                },
                {
                    data: "ledger_type",
                    render: function (data) {
                        let formatted = data === 'Dr' ? 'Debit' : 'Credit';
                        if(data === 'Dr') {
                            return `<span class="badge bg-success">${formatted}</span>`;
                        } else {
                            return `<span class="badge bg-danger">${formatted}</span>`;
                        }
                    }
                },
                {{--  {
                    data: "status",
                    className: "text-center",
                    render: function(data) {
                        if (data == '1') {
                            return `<span class="badge bg-success">Active</span>`;
                        } else {
                            return `<span class="badge bg-danger">Inactive</span>`;
                        }
                    }
                },  --}}
                {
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
                                                onclick="editLedger(${data})">
                                                <i class="ri-pencil-fill align-bottom me-2 text-success "></i>
                                                Update</a></li>
                                        <li>
                                            <a class="dropdown-item remove-item-btn"
                                                onclick="deleteLedger(${data})">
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
                }
            ];
            datatableSetup(url, options);
        });

        let ledgerOffcanvas = null;

        function addLedger() {
            if (!ledgerOffcanvas) {
                ledgerOffcanvas = new bootstrap.Offcanvas(document.getElementById('ledgerOffcanvas'));
            }
            ledgerOffcanvas.show();
            $('#ledgerFrom')[0].reset();
            $('#ledger_id').val('');
            $('#exampleModalLabel').text('Add Ledger').css('color','#fff');
        }

        function closeOffcanvas() {
            if (ledgerOffcanvas) {
                ledgerOffcanvas.hide();
            }

            // Remove backdrop
            const backdrops = document.querySelectorAll('.offcanvas-backdrop');
            backdrops.forEach(backdrop => {
                backdrop.remove();
            });

            $('#ledgerFrom')[0].reset();
        }

        {{--  function legderCodeGenerate(ele) {
            let ledger_name = $(ele).val();
            let actionType = 'legderCodeGenerate'

            $.ajax({
                url: "{{ route('masters') }}",
                type: 'post',
                data: {
                    ledger_name: ledger_name,
                    actionType: actionType
                },
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                dataType: 'json',
                success: function(res) {
                    if (res.status === true) {
                        $('#ledger_code').val(res.data);
                    }else{
                        $('.validation-error').remove();
                        $('.is-invalid').removeClass('is-invalid');

                        $.each(res.errors, function(field, error) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('is-invalid');

                            if (input.next('.validation-error').length === 0) {
                                input.after('<p class="text-danger validation-error">' + error[0] + '</p>');
                            }
                        });

                        $('#ledger_name').val('');

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Failed',
                            text: 'Group Already Exists.',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: ", xhr.responseText);
                }
            });
        }  --}}

        function editLedger(id) {
            let actionType = "editLegders";

            $.ajax({
                url: "{{ route('masters') }}",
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
                            $('#ledger_id').val(data.id);
                            $('#group_code').val(data.group_code);
                            $('#ledger_name').val(data.ledger_name);
                            $('#ledger_code').val(data.ledger_code);
                            $('#openingAmount').val(data.opening_amount);
                            $('#nature').val(data.ledger_type);
                            $('#legderStatus').val(data.status);
                            $('#exampleModalLabel').text('Edit Ledger').css('color','#fff');

                            if (!ledgerOffcanvas) {
                                ledgerOffcanvas = new bootstrap.Offcanvas(document.getElementById('ledgerOffcanvas'));
                            }
                            ledgerOffcanvas.show();
                        } else {
                            $('#ledger_id').val('');
                            $('#group_code').val('');
                            $('#ledger_name').val('');
                            $('#ledger_code').val('');
                            $('#openingAmount').val('');
                            $('#nature').val('');
                            $('#legderStatus').val('');

                            if (ledgerOffcanvas) {
                                ledgerOffcanvas.hide();
                            }
                        }
                    } else {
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
                        text: xhr.responseText.message || 'Something went wrong. Please try again.'
                    });
                    console.error(xhr.responseText);
                }
            });
        }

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
                        url: "{{ route('masters') }}",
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
                                text: xhr.responseText.message || 'Something went wrong. Please try again.'
                            });
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        }

        $(document).ready(function() {
            $('#ledgerFrom').validate({
                rules: {
                    group_code: {
                        required: true
                    },
                    ledger_name: {
                        required: true
                    },
                    openingAmount: {
                        required: true,
                        digits: true
                    },
                    legderStatus: {
                        required: true
                    }
                },
                messages: {
                    group_code: {
                        required: 'Select Group Name'
                    },
                    ledger_name: {
                        required: 'Enter Ledger Name'
                    },
                    openingAmount: {
                        required: 'Enter Opening Amount',
                        digits: 'Opening Amount Should Be Entered in Numeric Values'
                    },
                    legderStatus: {
                        required: 'Select Ledger Status'
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass("text-danger validation-error");
                    if (element.closest('.input-group').length) {
                        error.insertAfter(element.closest('.input-group'));
                    } else {
                        error.insertAfter(element);
                    }
                }
            });

            $(document).on('submit', '#ledgerFrom', function(e) {
                e.preventDefault();
                if ($(this).valid()) {
                    let form = new FormData(this);
                    let ledger_id = $('#ledger_id').val();
                    let actionType = ledger_id ? 'ledgerUpdate' : 'ledgerInsert';
                    form.append('actionType', actionType);

                    $.ajax({
                        url: "{{ route('masters') }}",
                        type: 'POST',
                        data: form,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        beforeSend: function() {
                            $('#ledgerFrom').find('button[type="submit"]')
                                .html('Loading...')
                                .attr('disabled', true)
                                .addClass('btn-secondary');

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
                                $('#ledgerFrom').find('button[type="submit"]').html('Submit')
                                    .attr('disabled', false).removeClass('btn-secondary');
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

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Failed',
                                    text: res.message || 'Please fix the highlighted errors.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: xhr.responseText.message || 'Something went wrong. Please try again.'
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush
