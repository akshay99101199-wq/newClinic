@extends('portal.layouts.app')
@section('title', 'Financial Year Master')
@section('content')
    <style>
        .modal .modal-body {
            /* padding: 20px; */
        }
    </style>
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Financial Year</h4>
                        <h6>Manage your Financial Year</h6>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li class="me-2">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="page-btn">
                    <button class="btn btn-primary" onclick="addFY()"><i class="ti ti-circle-plus me-1"></i>Add
                        Financial Year</button>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sr. No</th>
                                    <th>FY Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Audit Performed</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="financialYear">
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
                            <form id="financialyearForm" action="{{ route('financialyear') }}" method="post"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" id="id" name="id">
                                        <div class="col-lg-6">

                                            <label class="form-label">Financial Year Start Date<span class="text-danger">
                                                    *</span></label>
                                            <input type="text" name="start_date" id="start_date"
                                                class="form-control datetimepicker">
                                            <div class="text-danger" id="start_date_errors"></div>

                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label">Financial Year End Date<span class="text-danger">
                                                    *</span></label>
                                            <input type="text" name="end_date" id="end_date" class="form-control datetimepicker">
                                            <div class="text-danger" id="end_date_errors"></div>

                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label">Audit Perform</label>
                                            <select name="audit_performed" id="audit_performed" class="select">
                                                <option class="Yes" selected>Yes</option>
                                                <option class="No">No</option>
                                            </select>
                                            <div class="text-danger" id="audit_performed_errors">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label">Status</label>
                                            <select name="status" id="status-field" class="select">
                                                <option value="">Select Status</option>
                                                <option value="Active" selected>Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary me-2"
                                            onclick="closeOffcanvas()">Cancel</button>
                                        <button type="submit" id="add-btn" class="btn btn-primary">Add FY</button>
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
        function addFY() {
            $('#financialyearForm')[0].reset();
            $('#id').val('');
            $('#add-btn').text('Add FY');
            $('#page-title').text('Add Financial Year');

            let currentYear = new Date().getFullYear();
            let start_date = '01-04-' + currentYear;
            let end_date = '31-03-' + (currentYear + 1);

            $('#start_date').val(start_date);
            $('#end_date').val(end_date);

            $('.date1').datepicker('destroy');

            $('.date1').datepicker({
                dateFormat: 'dd-mm-yy',
                changeMonth: true,
                changeYear: true,
                yearRange: '1900:2050'
            });

            $('#financialYear').modal('show');
        }

        function closeOffcanvas() {
            $('#financialyearForm')[0].reset();
            $('#financialYear').modal('hide');
        }

        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/FinancialYearMaster/0";
            var onDraw = function() {};
            var options = [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    "data": "fy_name"
                },
                {
                    "data": "start_date",
                    render: function(data) {
                        return moment(data).format('DD-MM-YYYY');
                    }
                },
                {
                    "data": "end_date",
                    render: function(data) {
                        return moment(data).format('DD-MM-YYYY');
                    }
                },
                {
                    "data": "audit_performed",
                    className: "text-center",
                    render: function(data) {
                        if (data === 'No') {
                            return `<span class="badge bg-success">No</span>`;
                        } else {
                            return `<span class="badge bg-danger">Yes</span>`;
                        }
                    }
                },
                {
                    "data": "status",
                    className: "text-center",
                    render: function(data) {
                        if (data === 'inactive') {
                            return `<span class="badge bg-danger">Inactive</span>`;
                        } else {
                            return `<span class="badge bg-success">Active</span>`;
                        }
                    }
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                        return `<div class="action-icon d-inline-flex">
                            <a href="javascript:void(0);"
                                class="p-2 d-flex align-items-center border rounded me-2"
                                onclick="editFinancialYear(${full.id})">
                                    <i class="ti ti-edit"></i>
                                </a>
							</div>`;
                    }
                }
            ];
            datatableSetup(url, options, onDraw);
        });

        //___________Function to update end_date based on start_date year
        function updateend_date(start_date) {
            if (!start_date || start_date.length !== 10) return '';
            let parts = start_date.split('-');
            let startYear = parseInt(parts[2]);
            return '31-03-' + (startYear + 1);
        }

        $(document).ready(function() {
            let currentYear = new Date().getFullYear();
            let start_date = '01-04-' + currentYear;
            let end_date = '31-03-' + (currentYear + 1);

            //_________________Initialize the datepicker
            $('.date1').datepicker({
                dateFormat: 'dd-mm-yy',
                changeMonth: true,
                changeYear: true,
                yearRange: (currentYear - 10) + ':' + (currentYear + 10),
                minDate: $.datepicker.parseDate('dd-mm-yy', start_date),
                maxDate: $.datepicker.parseDate('dd-mm-yy', end_date)
            });

            //____________Update end_date when start_date is edited
            $(document).on('keyup', '#start_date', function(event) {
                let newstart_date = $(this).val();
                let newend_date = updateend_date(newstart_date);

                if ($('#end_date').length) {
                    $('#end_date').val(newend_date);
                }
            });

            const dateInputs = document.querySelectorAll('.date1');
            dateInputs.forEach(dateInput => {
                dateInput.addEventListener('input', function(e) {
                    let inputValue = e.target.value;
                    inputValue = inputValue.replace(/[^\d]/g, '').slice(0, 8);
                    if (inputValue.length >= 2 && inputValue.charAt(2) !== '-') {
                        inputValue = `${inputValue.slice(0, 2)}-${inputValue.slice(2)}`;
                    }
                    if (inputValue.length >= 5 && inputValue.charAt(5) !== '-') {
                        inputValue = `${inputValue.slice(0, 5)}-${inputValue.slice(5)}`;
                    }
                    e.target.value = inputValue;
                });
            });

            //____________ Date Format validation
            $.validator.addMethod("dateFormat", function(value, element) {
                return this.optional(element) || /^\d{2}-\d{2}-\d{4}$/.test(value);
            }, "Please enter a date in the format dd-mm-yyyy.");


             $('#financialyearForm').validate({
                  rules: {
                    start_date: {
                        required: true
                    },
                    end_date: {
                        required: true
                    }
                },
                messages: {
                    start_date: {
                        required: 'Enter FY Start Date'
                    },
                    end_date: {
                        required: 'Enter FY End Date'
                    }
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass('text-danger', 'red');
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    $('#financialyearForm').append(
                        '<input type="hidden" name="actionType" value="FinancialYearMaster">');
                    var form = $('#financialyearForm');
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
                                    $('#financialYear').modal('hide');
                                    $('#datatable').dataTable().api().ajax.reload();
                                });

                            } else {
                                $.each(res.errors, function(field, error) {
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
                                text: xhr.responseJSON?.message || "Unable to process your request. Please try again later.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });

        function editFinancialYear(id) {
            let actionType = "editFinancialYear";
            $.ajax({
                url: "{{ route('financialyear') }}",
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
                        text: 'Fetching financial year details...',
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
                            $('#id').val(data.id);
                            $('#start_date').val(dateFormat(data.start_date));
                            $('#end_date').val(dateFormat(data.end_date));
                            $('#audit_performed').val(data.audit_performed);
                            $('#status-field').val(data.status);
                            $('#add-btn').text('Update FY');
                            $('#exampleModalLabel').text('Edit Financial Year').css('color', 'white');

                            if (financialYearOffcanvas) {
                                financialYearOffcanvas.show();
                            }
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to fetch financial year details.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#059669'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: xhr.responseJSON?.message || 'Something went wrong. Please try again.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        }
    </script>
@endpush
