@extends('portal.layouts.app')
@section('title', 'Company')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Companies</h4>
                        <h6>Manage your companies</h6>
                    </div>
                </div>
                <div class="page-btn">
                    <a href="#" class="btn btn-primary" onclick="addCopmany()"><i
                            class="ti ti-circle-plus me-1"></i>Add Company</a>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-primary flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Total Companies</p>
                                    <h4>950</h4>
                                </div>
                            </div>
                            <div id="total-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-success flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Active Companies</p>
                                    <h4>920</h4>
                                </div>
                            </div>
                            <div id="active-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-danger flex-shrink-0">
                                    <i class="ti ti-building fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Inactive Companies</p>
                                    <h4>30</h4>
                                </div>
                            </div>
                            <div id="inactive-chart"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="card flex-fill">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center overflow-hidden">
                                <span class="avatar avatar-lg bg-skyblue flex-shrink-0">
                                    <i class="ti ti-map-pin-check fs-16"></i>
                                </span>
                                <div class="ms-2 overflow-hidden">
                                    <p class="fs-12 fw-medium mb-1 text-truncate">Company Location</p>
                                    <h4>180</h4>
                                </div>
                            </div>
                            <div id="location-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Company Name</th>
                                    <th>Reg No</th>
                                    <th>Reg Date</th>
                                    <th>Contact No</th>
                                    <th>Email</th>
                                    <th>Branch</th>
                                    <th>Closed Date</th>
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
    <div class="modal fade" id="addcompany">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">Add New Company</h4>
                    <button type="button" class="btn-close custom-btn-close p-0" onclick="closeModal()">
                        <i class="ti ti-x text-white"></i>
                    </button>
                </div>
                <form action="{{ route('company') }}" method="post" id="companyForm" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-body pb-0">
                        <div class="row">
                            <input type="text" hidden style="text-transform: capitalize;" class="form-control"
                                        name="company_id" id="company_id" value="">
                            <div class="col-md-12">
                                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                    <div
                                        class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                        <i class="ti ti-photo"></i>
                                    </div>
                                    <div class="profile-upload">
                                        <div class="mb-2">
                                            <h6 class="mb-1">Logo Image</h6>
                                            <p class="fs-12">Image should be below 4 mb</p>
                                        </div>
                                        <div class="profile-uploader d-flex align-items-center">
                                            <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                Upload
                                                <input type="file" name="logo" id="logo" class="form-control image-sign" multiple="">
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-secondary btn-sm">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reg Date <span class="text-danger"> *</span></label>
                                    <input type="text" style="text-transform: capitalize;"
                                        class="form-control customdate datepicker" name="reg_date" id="reg_date"
                                        value="{{ date('d-m-Y') }}">
                                    <div class="text-danger" id="reg_date_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Reg No <span class="text-danger"> *</span></label>
                                    <input type="text" style="text-transform: capitalize;" class="form-control"
                                        name="reg_no" id="reg_no" value="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Name <span class="text-danger"> *</span></label>
                                    <input type="text" name="company_name" id="company_name" class="form-control">
                                    <div class="text-danger" id="company_name_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email_id" id="email_id" class="form-control">
                                    <div class="text-danger" id="email_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Phone Number <span class="text-danger">
                                            *</span></label>
                                    <input type="text" name="mobile" id="mobile" class="form-control">
                                    <div class="text-danger" id="mobile_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Pan No<span class="text-danger">
                                            *</span></label>
                                    <input type="text" name="pan_no" id="pan_no" class="form-control">
                                    <div class="text-danger" id="pan_no_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">GST No<span class="text-danger">
                                            *</span></label>
                                    <input type="text" name="gst_no" id="gst_no" class="form-control">
                                    <div class="text-danger" id="gst_no_errors">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" id="address" name="address" class="form-control">
                                    <div class="text-danger" id="address_errors">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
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
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary me-2" onclick="closeModal()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Company</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="companydetail">
			<div class="modal-dialog modal-dialog-centered modal-lg">
				<div class="modal-content">
					<div class="modal-header bg-primary">
						<h4 class="modal-title text-white">Company Detail</h4>
						<button type="button" class="btn-close custom-btn-close p-0" data-bs-dismiss="modal" aria-label="Close">
							<i class="ti ti-x text-white"></i>
						</button>
					</div>
					<div class="moday-body">
						<div class="p-3">
							<div class="d-flex justify-content-between align-items-center rounded bg-light p-3">
								<div class="file-name-icon d-flex align-items-center">
									<a href="#" class="avatar avatar-md border rounded-circle flex-shrink-0 me-2 frames">
										<img src="" class="img-fluid" alt="img">
									</a>
									<div>
										<p class="text-gray-9 fw-medium mb-0"><span id="companyName"></span></p>
										<p id="companyEmail"></p>
									</div>
								</div>
								<span class="badge badge-success" id="companyStatus"><i class="ti ti-point-filled"></i></span>
							</div>
						</div>
						<div class="p-3">
							<div>
								<div class="row align-items-center">
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Register Date</p>
											<p class="text-gray-9" id="companyReg"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Reg No</p>
											<p class="text-gray-9" id="regNo"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Phone Number</p>
											<p class="text-gray-9" id="companyNo"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Address</p>
											<p class="text-gray-9" id="companyAddress"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Email</p>
											<p class="text-gray-9" id="emailId"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Gst No</p>
											<p class="text-gray-9" id="gstNo"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Pan no</p>
											<p class="text-gray-9" id="panNo"></p>
										</div>
									</div>
                                    <div class="col-md-4">
										<div class="mb-3">
											<p class="fs-12 mb-0">Closed Date</p>
											<p class="text-gray-9" id="closingDate"></p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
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
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    window.userLatitude = position.coords.latitude;
                    window.userLongitude = position.coords.longitude;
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
        function addCopmany(){
            $('#addcompany').modal('show');
        }
        function closeModal(){
            $('#companyForm')[0].reset();
            $('#addcompany').modal('hide');
        }

        $(document).ready(function() {
            var url = "{{ url('admin/master/fetch') }}/company/0";
            var onDraw = function() {};
            var options = [{
                    "data": null,
                    render: function(data, type, full, meta) {
                        return `<span style="font-size:11px; font-weight:600; color:#475569;">${meta.row + meta.settings._iDisplayStart + 1}</span>`;
                    }
                },
                {
                    "data": "company_name",
                    render: function(data, type, row) {

                        let checked = row.status == "active" ? "checked" : "";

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
                    "data": "reg_no",
                },
                {
                    "data": "reg_date",
                    render : function(data,type,full,meta){
                        return dateFormat(full.reg_date);
                    }
                },
                {
                    "data": "phone_no",
                },
                {
                    "data": "email_id",
                },
                {
                    "data" : "address"
                },
                {
                    "data": null,
                    render: function(data, type, full, meta) {
                        if (full.closed_date == undefined || full.closed_date == null || full.closed_date ==
                            "") {
                            return '-';
                        } else {
                            return dateFormat(full.closed_date);
                        }
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        if (full.status == "active") {
                            var out = `<span class="badge badge-success bg-success">Active</span>`;
                        } else if (full.status == "inactive") {
                            var out = `<span class="badge badge-danger bg-danger">Closed</span>`;
                        }
                        return out;
                    }
                },
                {
                    "data": "status",
                    render: function(data, type, full, meta) {
                        return `<div class="action-icon d-inline-flex">
                            <a href="javascript:void(0);" class="p-2 d-flex align-items-center border rounded me-2" onclick="viewData(${full.id})"><i class="ti ti-eye"></i></a>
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

            $('#companyForm').validate({
                rules: {
                    company_name: {
                        required: true
                    },
                    reg_date: {
                        required: true
                    },
                    reg_no: {
                        required: true
                    },
                    email_id: {
                        required: true,
                        email: true
                    },
                    mobile: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    pan_no: {
                        required: true
                    },
                    gst_no: {
                        required: true
                    },
                    address: {
                        required: true
                    },
                    status: {
                        required: true
                    }
                },
                messages: {
                    company_name: {
                        required: "Company Name Required"
                    },
                    reg_date: {
                        required: "Registration Date Required"
                    },
                    reg_no: {
                        required: "Registration No Required"
                    },
                    email_id: {
                        required: "Email Required",
                        email: "Enter Email in example@example.com format"
                    },
                    mobile: {
                        required: "Mobile No Required",
                        digits: "Enter numbers only",
                        minlength: "Mobile number must be exactly 10 digits",
                        maxlength: "Mobile number must be exactly 10 digits"
                    },
                    pan_no: {
                        required: "PAN Card Required"
                    },
                    gst_no: {
                        required: "GST No Required"
                    },
                    address: {
                        required: "Address Required"
                    },
                    status: {
                        required: "Status Required"
                    }
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass('text-danger','red');
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    $('#companyForm').append('<input type="hidden" name="actionType" value="InsertCompany">');
                    var form = $('#companyForm');
                    form.ajaxSubmit({
                        dataType: 'json',
                        beforeSubmit: function() {
                            form.find('button[type="submit"]').html('Please wait...').attr('disabled',true).addClass('btn-secondary');
                        },
                        complete:function(){
                            form.find('button[type="submit"]').html('Add Company').attr('disabled',false).removeClass('btn-secondary');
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
                                    $('#addcompany').modal('hide');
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
                            text: xhr.responseJSON?.message || "Unable to process your request. Please try again later.",
                            icon: "error"
                        });
                        }
                    });
                }
            });

            $(document).on('change', '.image-sign', function() {
                const file = this.files[0];
                if (!file) {
                    return;
                }
                if (file.size > 4 * 1024 * 1024) {
                    alert('Image size should be below 4 MB.');
                    $(this).val('');
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image.');
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    $('.frames').html(
                        `
                    <img src="${e.target.result}" class="img-fluid" style="width:100%; height:100%; object-fit:cover;"> `
                        );
                };

                reader.readAsDataURL(file);
            });

            $(document).on('click', '.profile-uploader .btn-secondary', function() {
                $('.image-sign').val('');
                $('.frames').html(`<i class="ti ti-photo"></i>`);
            });

            $(document).on('change', '.toggle-status', function() {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 'active' : 'inactive';

                $.ajax({
                    url: "{{ route('company') }}",
                    type: 'POST',
                    data: {
                        id: id,
                        status: status,
                        actionType: 'toggleSavingPlanStatus'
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
                            text: xhr.responseJSON?.message || "Unable to process your request. Please try again later.",
                            icon: "error"
                        });
                    }
                });
            });
        });

        function viewData(id){
            let actionType = "companyView";
            $.ajax({
                url: "{{ route('company') }}",
                type: 'post',
                data: {id: id,actionType : actionType},
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                beforeSend: function() {
                    Swal.fire({
                        title: 'Please wait...',
                        text: 'Loading Company Data...',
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
                    if (res.status === "Success" || res.statucCode === "0x200") {
                        $('button[type="submit"]').html('Update');
                        let data = res.data;
                        if (data) {
                            $('#company_id').text(data.id);
                            $('#companyName').text(data.company_name);
                            $('#companyStatus').text(data.status);
                            $('#regNo').text(data.reg_no);
                            $('#companyAddress').text(data.address);
                            $('#closingDate').text(data.closing_date || "");
                            $('#companyReg').text(dateFormat(data.reg_date));
                            $('#emailId').text(data.email_id);
                            $('#companyNo').text(data.phone_no);
                            $('#panNo').text(data.pan_no);
                            $('#gstNo').text(data.gst_no);
                            if (data.logo) {
                                $('.frames').html(` <img src="{{ asset('public/uploads/clinic/company/logo') }}/${data.logo}" class="img-fluid" style="width:100%; height:100%; object-fit:cover;"> `);
                            } else {
                                $('.frames').html(` <i class="ti ti-photo"></i> `);
                            }

                            $('.modal-title').text('Company Details');
                            $('#companydetail').modal('show');
                        } else {
                            $('#company_id').text('');
                            $('#companyName').text('');
                            $('#companyStatus').text('');
                            $('#regNo').text('');
                            $('#companyAddress').text('');
                            $('#closingDate').text('');
                            $('companyReg').text('');
                            $('#emailId').text('');
                            $('#companyNo').text('');
                            $('#panNo').text('');
                            $('#gstNo').text('');
                            $('#companydetail').modal('hide');
                        }
                    } else {
                        $(res.errors, function(field, error) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('.is-invalid');

                            if (input.next('.validation-errors').length === 0) {
                                input.after('<p class="text-danger validation-errors">' +error[0] + '</p>');
                            }
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Failed',
                            text: res.messages,
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: xhr.responseJSON?.messages ||  'Something went wrong. Please try again.'
                    });
                    console.error(xhr.responseText);
                }
            });
        }

        function editData(id){
            let actionType = "companyEdit";
            $.ajax({
                url: "{{ route('company') }}",
                type: 'post',
                data: {id: id,actionType : actionType},
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                beforeSend: function() {
                    Swal.fire({
                        title: 'Please wait...',
                        text: 'Loading Company Data...',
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
                    if (res.status === "Success" || res.statucCode === "0x200") {
                        $('button[type="submit"]').html('Update');
                        let data = res.data;
                        if (data) {
                            $('#company_id').val(data.id);
                            $('#company_name').val(data.company_name);
                            $('#reg_date').val(dateFormat(data.reg_date));
                            $('#reg_no').val(data.reg_no);
                            $('#email_id').val(data.email_id);
                            $('#mobile').val(data.phone_no);
                            $('#pan_no').val(data.pan_no);
                            $('#gst_no').val(data.gst_no);
                            $('#address').val(data.address);
                            $('#status').val(data.status);

                            if (data.logo) {
                                $('.frames').html(` <img src="{{ asset('public/uploads/clinic/company/logo') }}/${data.logo}" class="img-fluid" style="width:100%; height:100%; object-fit:cover;"> `);
                            } else {
                                $('.frames').html(` <i class="ti ti-photo"></i> `);
                            }

                            $('.modal-title').text('Edit Company');
                            $('#addcompany').modal('show');
                        } else {
                            $('#company_id').val('');
                            $('#company_name').val('');
                            $('#reg_date').val('');
                            $('#reg_no').val('');
                            $('#email_id').val('');
                            $('#mobile').val('');
                            $('#pan_no').val('');
                            $('#gst_no').val('');
                            $('#address').val('');
                            $('#status').val('');
                            $('#addcompany').modal('hide');
                        }
                    } else {
                        $(res.errors, function(field, error) {
                            let input = $('[name="' + field + '"]');
                            input.addClass('.is-invalid');

                            if (input.next('.validation-errors').length === 0) {
                                input.after('<p class="text-danger validation-errors">' +error[0] + '</p>');
                            }
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Failed',
                            text: res.messages,
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: xhr.responseJSON?.messages ||  'Something went wrong. Please try again.'
                    });
                    console.error(xhr.responseText);
                }
            });
        }
    </script>
@endpush
