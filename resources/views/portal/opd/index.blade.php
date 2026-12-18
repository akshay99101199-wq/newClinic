@extends('portal.layouts.app')
@section('title', 'OPD Dashboard')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="d-lg-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="mb-1">Welcome, {{ Auth::user()->name }}</h3>
                </div>
                <div>
                    <a href="{{ route('pages', ['type' => 'opdappointment']) }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Add Appointment</a>
                </div>
            </div>


            <div class="row">

                <!-- Total Companies -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <span class="badge bg-success fw-normal mb-3">
                                    +19.01%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">5468</h2>
                                    <p class="fs-13">Total Companies</p>
                                </div>
                                <div class="company-bar1">5,10,7,5,10,7,5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Total Companies -->

                <!-- Active Companies -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-carousel-vertical fs-16"></i>
                                </span>
                                <span class="badge bg-danger fw-normal mb-3">
                                    -12%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">4598</h2>
                                    <p class="fs-13">Active Companies</p>
                                </div>
                                <div class="company-bar2">5,3,7,6,3,10,5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Active Companies -->

                <!-- Total Subscribers -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-chalkboard-off fs-16"></i>
                                </span>
                                <span class="badge bg-success fw-normal mb-3">
                                    +6%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">3698</h2>
                                    <p class="fs-13">Total Subscribers</p>
                                </div>
                                <div class="company-bar3">8,10,10,8,8,10,8</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Total Subscribers -->

                <!-- Total Earnings -->
                <div class="col-xl-3 col-sm-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="avatar avatar-md bg-dark mb-3">
                                    <i class="ti ti-businessplan fs-16"></i>
                                </span>
                                <span class="badge bg-danger fw-normal mb-3">
                                    -16%
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h2 class="mb-1">$89,878,58</h2>
                                    <p class="fs-13">Total Earnings</p>
                                </div>
                                <div class="company-bar4">5,10,7,5,10,7,5</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Total Earnings -->

            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer No</th>
                                    <th>Token No</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Gender</th>
                                    <th>Age</th>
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
    <div class="modal fade" id="patientDetails">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="page-wrapper-new p-0">
                    <div class="content">
                        <div class="modal-header">
                            <div class="page-title">
                                <h4 id="page-title">Add Ledger</h4>
                            </div>
                            <button type="button" class="close" onclick="closeOffcanvas()">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <table class="table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Appointment Date</th>
                                            <th>Token No</th>
                                            <th>Age</th>
                                            <th>Doctor</th>
                                            <th>Mobile</th>
                                            <th>Symptoms History</th>
                                            <th>Doctor Prescription</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="patientTBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/opdPatientsStatement/0";
            var onDraw = function() {};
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
                    "data": "patients",
                    render: function(data, type, full, meta) {
                        return full.patients && full.patients.length > 0 ?
                            full.patients[0].token_id :
                            '';
                    }
                },
                {
                    "data": "name",
                },
                {
                    "data": "mobile",
                },
                {
                    "data": "gender"
                },
                {
                    "data": "age"
                },
                {
                    "data": "status"
                },
                {
                    "data": "id",
                    render: function(data, type, full, meta) {
                        return `<div class="action-icon d-inline-flex">
                            <a href="{{ url('admin/pages/editCustomer') }}/${full.id}" class="p-2 d-flex align-items-center border rounded me-2"
                                title="Edit">
                                <i class="ti ti-edit text-success"></i>
                            </a>
                            
                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2"
                            onclick="getCustomerData(${full.id})" title="Cancel">
                                <i class="ti ti-x text-danger"></i>
                            </a>
                            
                            </div>`;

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

         function closeOffcanvas() {
            $('#patientDetails').modal('hide');
        }

        function getCustomerData(id) {
            let actionType = 'getCustomerData';

            $.ajax({
                url: "{{ route('appointments') }}",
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
                        $('#patientTBody').empty();
                        let patientDetails = res.data || [];

                        if (Array.isArray(patientDetails) && patientDetails.length > 0) {
                            let rows = '';

                            patientDetails.forEach((data, index) => {
                                rows += `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${data.appointment_date ?? ''}</td>
                                        <td>${data.token_id ?? ''}</td>
                                        <td>${data.patients.age ?? ''}</td>
                                        <td>${data.doctors.name + data.doctors.last_name ?? ''}</td>
                                        <td>${data.patients.mobile ?? ''}</td>
                                        <td>${data.medical_history ?? ''}</td>
                                        <td>${data.note ?? ''}</td>
                                        <td>${data.status ?? ''}</td>
                                        <td>
                                            <div class="action-icon d-inline-flex">
                                            <a href="{{ url('admin/pages/pdfSlipOpd') }}/${data.id}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="p-2 d-flex align-items-center border rounded me-2"
                                                title="Print">
                                                    <i class="ti ti-printer text-success"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2"
                                                onclick="approveRole(${data.id})" title="Approve">
                                                <i class="ti ti-check text-warning"></i>
                                            </a>
                                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2"
                                                onclick="deleteCustomer(${data.id})" title="Delete">
                                                <i class="ti ti-trash text-danger"></i>
                                            </a> 
                                        </div>
                                        </td>
                                    </tr>
                                `;
                            });

                            $('#patientTBody').html(rows);
                            $('#patientDetails').modal('show');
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

        function deleteCustomer(id) {
            let actionType = 'deleteCustomer';

            $.ajax({
                url: "{{ route('appointments') }}",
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
