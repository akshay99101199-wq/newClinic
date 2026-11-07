@extends('portal.layouts.app')
@section('title', 'Create Employee')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Add Employee</h4>
                        <h6>Create new Employee</h6>
                    </div>
                </div>
                <ul class="table-top-head">
                    <li class="me-2">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i class="ti ti-refresh"></i></a>
                    </li>
                    <li class="me-2">
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                                class="ti ti-chevron-up"></i></a>
                    </li>
                </ul>
                <div class="page-btn">
                    <a href="{{ route('pages',['type' => 'employee']) }}" class="btn btn-secondary"><i data-feather="arrow-left"
                            class="me-2"></i>Back to List</a>
                </div>
            </div>
            <form action="{{ route('employeeUpdateOrCreate') }}" id="employeeForm" method="Post"
                enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="accordions-items-seperate" id="accordionExample">
                    <div class="accordion-item border mb-4">
                        <h2 class="accordion-header" id="headingOne">
                            <div class="accordion-button bg-white" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                aria-controls="collapseOne">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-inline-flex align-items-center"><i
                                            class="ti ti-users text-primary me-2"></i><span>Employee Information</span></h5>
                                </div>
                            </div>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <input type="text" hidden name="id" id="id">
                                <div class="new-employee-field">
                                    <div
                                        class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                        <div
                                            class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                            <i class="ti ti-photo"></i>
                                        </div>
                                        <div class="profile-upload">
                                            <div class="mb-2">
                                                <h6 class="mb-1">Employee Image</h6>
                                                <p class="fs-12">Image should be below 4 mb</p>
                                            </div>
                                            <div class="d-flex align-items-center" id="#profile-uploader">
                                                <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                                    Upload
                                                    <input type="file" name="image-sign" id="image-sign"
                                                        class="form-control image-sign" multiple="">
                                                </div>
                                                <a href="javascript:void(0);" class="btn btn-secondary btn-sm">Cancel</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">First Name<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="first_name" id="first_name"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Last Name<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="last_name" id="last_name" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Relation<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select name="relation" id="relation" class="select">
                                                    <option value="Select" selected>Select Relation</option>
                                                    <option value="father">Father</option>
                                                    <option value="mother">Mother</option>
                                                    <option value="husband">Husband</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Father/Mother/Husband Name<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="father_name" id="father_name" class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="email" name="email" id="email" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Number<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="mobile" id="mobile" class="form-control">
                                            </div>
                                        </div>
                                        {{--  <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Emp Code<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="emp_code" id="emp_code" class="form-control">
                                            </div>
                                        </div>  --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="input-blocks">
                                                <label class="form-label">Date of Birth<span
                                                        class="text-danger ms-1">*</span></label>
                                                <div class="input-groupicon calender-input">
                                                    <i data-feather="calendar" class="info-img"></i>
                                                    <input type="text" name="date_of_birth" id="date_of_birth"
                                                        class="datetimepicker form-control" placeholder="Select Date">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Gender<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="select" name="gender" id="gender">
                                                    <option value="Select" selected>Select Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Branch<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="select" name="branchId" id="branchId">
                                                    <option value="Select" selected>Select Branch</option>
                                                    @if(!empty($branches))
                                                        @foreach ($branches as $branch)
                                                            <option value="{{ $branch->id }}">{{ $branch->company_name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="input-blocks">
                                                <label>Joining Date<span class="text-danger ms-1">*</span></label>
                                                <div class="input-groupicon calender-input">
                                                    <i data-feather="calendar" class="info-img"></i>
                                                    <input type="text" name="joining_date" id="joining_date"
                                                        class="datetimepicker form-control" placeholder="Select Date">
                                                </div>
                                            </div>
                                        </div>
                                        {{--  <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <div class="add-newplus">
                                                    <label class="form-label">Shift<span
                                                            class="text-danger ms-1">*</span></label>
                                                    <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#add_customer"><span><i data-feather="plus-circle"
                                                                class="plus-down-add"></i>Add new</span></a>
                                                </div>
                                                <select class="select">
                                                    <option>Select</option>
                                                    <option>Regular</option>
                                                </select>
                                            </div>
                                        </div>  --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Department<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="select" name="department" id="department">
                                                    <option value="" selected>Select</option>
                                                    <option value="Select" selected>Select Department</option>
                                                    @if(!empty($departments))
                                                        @foreach ($departments as $depart)
                                                            <option value="{{ $depart->id }}">{{ $depart->department }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Designation<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="select" name="designation" id="designation">
                                                    <option value="Select" selected>Select Designation</option>
                                                    @if(!empty($roles))
                                                        @foreach ($roles as $role)
                                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Blood Group<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="select" name="blood_group" id="blood_group">
                                                    <option value="Select" selected>Select Blood Group</option>
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                                            </div>
                                        </div>
                                         <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Aadhar No<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="aadhar_no" id="aadhar_no" class="form-control">
                                            </div>
                                        </div>
                                         <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pan No<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="pan_no" id="pan_no" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Editor -->
                                    {{--  <div class="col-lg-12">
                                        <div class="input-blocks summer-description-box transfer mb-3">
                                            <label>About</label>
                                            <div id="employeeAboutEditor" class="editor pages-editor"></div>
                                            <input type="hidden" name="about" id="employeeAbout">  --}}
                                            {{--  <p class="mt-1">Maximum 60 Characters</p>  --}}
                                        {{--  </div>
                                    </div>  --}}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-4">
                        <div class="accordion-header" id="headingThree">
                            <div class="accordion-button bg-white" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-controls="collapseThree">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-inline-flex align-items-center"><i data-feather="map-pin"
                                            class="feather-edit text-primary me-2"></i><span>Address Information</span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <div id="collapseThree" class="accordion-collapse collapse show" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <div class="other-info">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Address</label>
                                                <input type="text" name="address" id="address"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Country</label>
                                                <select class="select" name="country" id="country">
                                                    <option value="Select" selected>Select Country</option>
                                                    @if(!empty($countries))
                                                        @foreach ($countries as $row)
                                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        {{--  <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">State</label>
                                                <select class="select" name="state" id="state">
                                                    <option value="Select" selected>Select State</option>
                                                    @if(!empty($states))
                                                        @foreach ($states as $row)
                                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>  --}}
                                        {{--  <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">City</label>
                                                <select class="select" name="city" id="city">
                                                    <option value="Select" selected>Select City</option>
                                                    @if(!empty($cities))
                                                        @foreach ($cities as $row)
                                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>  --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pin Code</label>
                                                <input type="text" name="pincode" id="pincode"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-4">
                        <div class="accordion-header" id="heading4">
                            <div class="accordion-button bg-white" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-controls="collapseFour">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-inline-flex align-items-center"><i data-feather="info"
                                            class="feather-edit text-primary me-2"></i><span>Emergency Information</span>
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <div id="collapseFour" class="accordion-collapse collapse show" aria-labelledby="heading4"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <div class="other-info">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Emergency Contact Number 1</label>
                                                <input type="text" name="eng_first" id="eng_first"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Relation</label>
                                                <input type="text" name="relation_first" id="relation_first"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="relation_first_name" id="relation_first_name"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Emergency Contact Number 2</label>
                                                <input type="text" name="emg_scnd_number" id="emg_scnd_number"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Relation</label>
                                                <input type="text" name="emg_scd_relation" id="emg_scd_relation"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="emg_scnd_name" id="emg_scnd_name"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-4">
                        <div class="accordion-header" id="heading5">
                            <div class="accordion-button bg-white" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-controls="collapseFive">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-inline-flex align-items-center"><i
                                            class="ti ti-building-bank feather-edit text-primary me-2"></i><span>Bank
                                            Information</span></h5>
                                </div>
                            </div>
                        </div>
                        <div id="collapseFive" class="accordion-collapse collapse show" aria-labelledby="heading5"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <div class="other-info">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Bank Name</label>
                                                <input type="text" name="bank_name" id="bank_name"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Account Number</label>
                                                <input type="text" name="account" id="account"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">IFSC</label>
                                                <input type="text" name="ifsc" id="ifsc"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Branch</label>
                                                <input type="text" name="branch" id="branch"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-4">
                        <div class="accordion-header" id="heading6">
                            <div class="accordion-button bg-white" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-controls="collapseTwo">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-inline-flex align-items-center"><i data-feather="info"
                                            class="feather-edit text-primary me-2"></i><span>Password</span></h5>
                                </div>
                            </div>
                        </div>
                        <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="heading6"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <div class="pass-info">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="input-blocks mb-md-0 mb-sm-3">
                                                <label>Password</label>
                                                <div class="pass-group">
                                                    <input type="password" name="password" id="password"
                                                        class="pass-input form-control" value="">
                                                    <span class="fas toggle-password fa-eye-slash"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="input-blocks mb-0">
                                                <label>Confirm Password</label>
                                                <div class="pass-group">
                                                    <input type="password" class="pass-inputa form-control"
                                                        value="" name="confirm_password" id="confirm_password">
                                                    <span class="fas toggle-passworda fa-eye-slash"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end mb-3">
                    <button type="button" class="btn btn-secondary me-2" onclick="RestForm()">Reset</button>
                    <button type="submit" class="btn btn-primary">Add Employee</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript">
        function RestForm() {
            window.location.reload();
        }
        $(document).ready(function() {
            $('#relation',
                '#gender','#branchId','#department',
                '#designation','#blood_group','#country',
                '#state','#city')
            .on('change', function () {
                if ($(this).val() === 'Select') {
                    $(this).val('');
                }
            });

            $(document).on('change', '#image-sign', function() {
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

            $(document).on('click', '#profile-uploader .btn-secondary', function() {
                $('#image-sign').val('');
                $('.frames').html(`<i class="ti ti-photo"></i>`);
            });

            $('#employeeForm').validate({
                rules: {
                    first_name: {
                        required: true
                    },
                },
                messages: {
                    first_name: {
                        required: "Company Name Required"
                    },
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass('text-danger', 'red');
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    $('#employeeForm').append(
                        '<input type="hidden" name="actionType" value="InsertEmployee">');
                    var form = $('#employeeForm');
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
                                    $('#addcompany').modal('hide');
                                    $('#datatable').dataTable().api().ajax.reload();
                                });

                            } else {
                                $(res.errors, function(field, error) {
                                    let input = $('[name="' + field + '"]');
                                    input.addClass('.is-invalid');

                                    if (input.next('.validation-errors').length === 0) {
                                        input.after( '<p class="text-danger validation-errors">' + error[0] + '</p>');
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
