<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Dreams POS is a powerful Bootstrap based Inventory Management Admin Template designed for businesses, offering seamless invoicing, project tracking, and estimates.">
    <meta name="keywords"
        content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">
    <title>@yield('title', 'Admin Panel')</title>

    <script src="{{ asset('public') }}/assets/js/theme-script.js"></script>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public') }}/assets/img/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public') }}/assets/img/apple-touch-icon.png">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/css/animate.css">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/fontawesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/tabler-icons/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/css/style.css">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/flatpickr/flatpickr.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/quill/quill.snow.css">

    @stack('style')

    <style>
        .datatable-header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
        }

        .datatable-header .dataTables_filter {
            margin: 0;
        }

        .datatable-header .dt-buttons {
            display: flex;
            gap: 5px;
        }

        .datatable-header .dt-button {
            margin: 0 !important;
        }

        :root {
            /* Core Theme Palette */

            --bank-primary: #29603d;
            --bank-primary-hover: #1e462c;
            --bank-accent: #FF8730;
            --bank-primary-soft: rgba(0, 163, 108, 0.1);
            --bank-primary-glow: rgba(0, 163, 108, 0.25);
            --bank-dark: #1A1D21;
            --bank-sidebar: #FFFFFF;
            /* Clean White Sidebar */
            --bank-bg-body: #F8FAFC;
            /* Light Blue-Grey Background */
            --bank-text-main: #1E293B;
            --bank-text-muted: #64748B;
            --bank-border: #E2E8F0;
            --bank-radius-xl: 16px;
            --bank-radius-lg: 12px;
            --bank-radius-md: 8px;
            --header-height: 70px;

            /* Taller header for modern look */
        }

        /* Datepicker custom styling for a "beautiful" look */
        .ui-datepicker {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 10px;
            font-family: inherit;
            z-index: 2000 !important;
            /* Ensure it stays above offcanvas */
        }

        .ui-datepicker-header {
            background: var(--bank-primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 5px 0;
        }

        .ui-datepicker-title {
            line-height: 2;
        }

        .ui-datepicker-prev,
        .ui-datepicker-next {
            cursor: pointer;
        }

        .ui-datepicker-calendar thead th {
            color: #64748b;
            font-size: 0.75rem;
        }

        .ui-datepicker-calendar tbody td a {
            text-align: center;
            border-radius: 6px;
            border: none;
            background: none;
            color: #1e293b;
            padding: 5px;
        }

        .ui-datepicker-calendar tbody td a.ui-state-active {
            background: var(--bank-primary) !important;
            color: white !important;
        }

        .ui-datepicker-calendar tbody td a.ui-state-hover {
            background: var(--bank-primary-soft);
        }

        .mini-switch {
            position: relative;
            display: inline-block;
            width: 32px;
            height: 16px;
        }

        .mini-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .mini-slider {
            position: absolute;
            cursor: pointer;
            background-color: #ccc;
            transition: .3s;
            border-radius: 20px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .mini-slider:before {
            position: absolute;
            content: "";
            height: 12px;
            width: 12px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        .mini-switch input:checked+.mini-slider {
            background-color: #28a745;
        }

        .mini-switch input:checked+.mini-slider:before {
            transform: translateX(16px);
        }
    </style>
</head>

<body>

    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        @include('portal.layouts.header')
        @include('portal.layouts.sidebar')
        @yield('content')
        @include('portal.layouts.footer')

        <div class="modal fade" id="testCategoryModal">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal-title">Add New Role</h4>
                        <button type="button" class="btn-close custom-btn-close p-0" onclick="closeCategoryModal()">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form id="testCategoryForm" action="{{ route('laboratory') }}" method="Post" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="modal-body pb-0">
                            <div class="row">
                                <input type="text" hidden name="category_id" id="category_id">
                                <div class="mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" class="form-control" name="testcategory" id="testcategory" placeholder="Enter Category Name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Category Slug</label>
                                    <input type="text" class="form-control" name="test_slug" id="test_slug" placeholder="Enter Category Slug">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status" id="status">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary me-2" onclick="closeCategoryModal()">Cancel</button>
                            <button type="submit" id="submit-btn" class="btn btn-primary">Add Category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="{{ asset('public') }}/assets/js/datatable.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/fontawesome.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"></script>
    {{--  <script src="{{ asset('public') }}/assets/js/datatable.js"></script>  --}}
    {{--  <script src="{{ asset('public') }}/assets/js/bootstrap.bundle.min.js"></script>  --}}
    <script src="{{ asset('public') }}/assets/js/feather.min.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/simplebar/simplebar.min.js"></script>
    <script src="{{ asset('public') }}/assets/js/datatable.js"></script>
    {{--  <script src="{{ asset('public') }}/assets/plugins/apexchart/apexcharts.min.js"></script>
	<script src="{{ asset('public') }}/assets/plugins/apexchart/chart-data.js"></script>  --}}
    <script src="{{ asset('public') }}/assets/plugins/chartjs/chart.min.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/chartjs/chart-data.js"></script>
    <script src="{{ asset('public') }}/assets/js/peity.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/peity/chart-data.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/flatpickr/flatpickr.min.js"></script>
    <script src="{{ asset('public') }}/assets/js/daterangepicker.js"></script>
    <script src="{{ asset('public') }}/assets/js/script.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/fullcalendar/index.global.min.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/fullcalendar/calendar-data.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/tom-select/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="{{ asset('public') }}/assets/plugins/quill/quill.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    <script>
        function addTestCategories()
        {
            $('#testCategoryForm')[0].reset();
            $('#testCategoryModal').modal('show');
        }

        function closeCategoryModal() {
            $('#testCategoryForm')[0].reset();
            $('#testCategoryModal').modal('hide');
        }

        $(document).on('input', '#testcategory', function() {
            let testcategory = $(this).val();
            if (testcategory) {
                let slug = testcategory.toLowerCase().replace(/\s+/g, '_').replace(/[^a-z0-9_]/g, '');
                $('#test_slug').val(slug);
            } else {
                $('#test_slug').val('');
            }
        });

        function deleteDetails(id,actionType) {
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
                    $.ajax({
                        url: "{{ route('labdelete') }}",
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
                                text: xhr.responseJSON?.message || 'Something went wrong. Please try again.'
                            });
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        }


        $(document).ready(function() {
            $('#testCategoryForm').validate({
                rules: {
                    testcategory: {
                        required: true
                    },
                    test_slug :{
                        required : true
                    },
                    status :{
                        required : true
                    }
                },
                messages: {
                    testcategory: {
                        required: "Please Enter Category"
                    },
                    test_slug :{
                        required : "Please Enter Slug"
                    },
                    status :{
                        required : "Please Select Status"
                    }
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass('text-danger', 'red');
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    $('#testCategoryForm').append(
                        '<input type="hidden" name="actionType" value="testCategoryInsertUpdate">');
                    var form = $('#testCategoryForm');
                    form.ajaxSubmit({
                        dataType: 'json',
                        beforeSubmit: function() {
                            form.find('button[type="submit"]').html('Please wait...').attr(
                                'disabled', true).addClass('btn-secondary');
                        },
                        complete: function() {
                            form.find('button[type="submit"]').html('Add Category').attr(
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
                                    {{--  $('#testCategoryModal').modal('hide');  --}}
                                    closeCategoryModal();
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

            // Initialize Datepicker
            $(".customdate").datepicker({
                dateFormat: "dd-mm-yy",
                maxDate: 0, // Restrict to current or past dates
                changeMonth: true,
                changeYear: true,
                yearRange: "1980:2026",
                showAnim: "slideDown"
            });

            // Trigger datepicker on icon click
            $(document).on('click', '.date-trigger', function() {
                $(this).siblings('input.datepicker').focus();
            });

            // Prevent future dates on manual input
            $('.customdate').on('change blur', function() {
                var inputDateStr = $(this).val();
                if (!inputDateStr) return;

                var dateParts = inputDateStr.split("-");
                if (dateParts.length !== 3) return;

                var inputDate = new Date(dateParts[2], dateParts[1] - 1, dateParts[0]);
                var today = new Date();
                today.setHours(0, 0, 0, 0);

                if (inputDate > today) {
                    alert("Future date is not allowed! Resetting to current date.");
                    var d = new Date();
                    var day = ("0" + d.getDate()).slice(-2);
                    var month = ("0" + (d.getMonth() + 1)).slice(-2);
                    var year = d.getFullYear();
                    $(this).val(day + "-" + month + "-" + year);
                }
            });
        });

        function dateFormat(date) {
            if (!date) return '';
            let d = new Date(date);
            let day = String(d.getDate()).padStart(2, '0');
            let month = String(d.getMonth() + 1).padStart(2, '0');
            let year = d.getFullYear();
            return `${day}-${month}-${year}`;
        }

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {

                    // Location globally available
                    window.userLatitude = position.coords.latitude;
                    window.userLongitude = position.coords.longitude;

                    console.log(
                        'Latitude:', window.userLatitude,
                        'Longitude:', window.userLongitude
                    );

                },
                function(error) {
                    console.log('Location permission denied:', error.message);
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }


        function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
            var options = {
                processing: true,
                serverSide: true,
                ordering: false,
                stateSave: true,

                columnDefs: [{
                    orderable: false,
                    width: '130px',
                    targets: [0]
                }],

                lengthMenu: [
                    [10, 50, 100, 500, 1000, 5000, 10000, 20000, -1],
                    [10, 50, 100, 500, 1000, 5000, 10000, 20000, 50000]
                ],

                // Search + Buttons same row
                dom: '<"datatable-header"fB>rt<"datatable-footer"lip>',

                language: {
                    paginate: {
                        first: 'First',
                        last: 'Last',
                        next: '&rarr;',
                        previous: '&larr;'
                    }
                },

                buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i> Excel',
                        title: 'Companies',
                        className: 'btn btn-success'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i> PDF',
                        title: 'Companies',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        className: 'btn btn-danger'
                    }
                ],

                drawCallback: function() {
                    $(this).find('tbody tr').slice(-3)
                        .find('.dropdown, .btn-group')
                        .addClass('dropup');
                },

                preDrawCallback: function() {
                    $(this).find('tbody tr').slice(-3)
                        .find('.dropdown, .btn-group')
                        .removeClass('dropup');
                },

                ajax: {
                    url: urls,
                    type: "post",

                    data: function(d) {
                        d._token = $('meta[name="csrf-token"]').attr('content');
                        d.fromdate = $('#searchForm').find('[name="from_date"]').val();
                        d.todate = $('#searchForm').find('[name="to_date"]').val();
                        d.searchtext = $('#searchForm').find('[name="searchtext"]').val();
                        d.agent = $('#searchForm').find('[name="agent"]').val();
                        d.status = $('#searchForm').find('[name="status"]').val();
                        d.product = $('#searchForm').find('[name="product"]').val();
                        d.bank = $('#searchForm').find('[name="bank"]').val();
                    },

                    beforeSubmit: function() {
                        $('#searchForm').find('button:submit').html('Loading').attr("disabled", true).addClass(
                            'btn-secondary');
                    },

                    complete: function() {
                        $('#searchForm').find('button:submit').html('Search').attr("disabled", false).removeClass(
                            'btn-secondary');
                    },

                    error: function(response) {}
                },

                columns: datas
            };

            $.each(element, function(index, val) {
                options[index] = val;
            });

            var DT = $(ele)
                .DataTable(options)
                .on('draw.dt', onDraw);

            return DT;
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editorElement = document.getElementById('employeeAboutEditor');

            if (!editorElement) {
                console.error('Employee About editor element not found');
                return;
            }

            // Avoid initializing the same editor twice
            if (editorElement.classList.contains('ql-container')) {
                return;
            }

            const quill = new Quill(editorElement, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'underline'],
                        ['clean']
                    ]
                },
                formats: ['header', 'bold', 'italic', 'underline']
            });

            const form = editorElement.closest('form');

            if (form) {
                form.addEventListener('submit', function() {
                    document.getElementById('employeeAbout').value =
                        quill.getText().trim().slice(0, 60);
                });
            }
        });
    </script>

    @stack('script')
</body>

</html>
