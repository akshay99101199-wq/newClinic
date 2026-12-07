
@extends('portal.layouts.app')

@section('title', 'Update Employee')

@section('content')
<div class="page-wrapper">
    <div class="content">

        <div class="page-header">
            <div class="page-title">
                <h4>Update Employee</h4>
                <h6>Update Employee Information</h6>
            </div>

            <div class="page-btn">
                <a href="{{ route('pages', ['type' => 'employee']) }}"
                   class="btn btn-secondary">
                    <i data-feather="arrow-left" class="me-2"></i>
                    Back to List
                </a>
            </div>
        </div>

        <form action="{{ route('employee') }}"
              id="employeeForm"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="id" value="{{ $data->id }}">
            <input type="hidden" name="actionType" value="InsertEmployee">

            {{-- EMPLOYEE INFORMATION --}}
            <div class="accordion-item border mb-4">
                <div class="accordion-header">
                    <div class="accordion-button bg-white">
                        <h5>
                            <i class="ti ti-users text-primary me-2"></i>
                            Employee Information
                        </h5>
                    </div>
                </div>

                <div class="accordion-body border-top">

                    {{-- PROFILE IMAGE --}}
                    <div class="d-flex align-items-center flex-wrap bg-light rounded p-3 mb-4">

                        <div class="avatar avatar-xxl rounded-circle border me-3 frames"
                             style="width:100px;height:100px;overflow:hidden;">

                            @if(!empty($data->profile))
                                <img src="{{ asset('public/uploads/clinic/employee/image-sign/'.$data->profile) }}"
                                     class="img-fluid"
                                     style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <i class="ti ti-photo"></i>
                            @endif
                        </div>

                        <div>
                            <h6>Employee Image</h6>
                            <p class="fs-12">Image should be below 4 MB</p>

                            <input type="file"
                                   name="image-sign"
                                   id="image-sign"
                                   class="form-control"
                                   accept="image/*">

                            <button type="button"
                                    class="btn btn-secondary btn-sm mt-2"
                                    id="cancelImage">
                                Remove Selected Image
                            </button>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">First Name *</label>
                            <input type="text"
                                   name="first_name"
                                   class="form-control"
                                   value="{{ old('first_name', $data->name) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Last Name *</label>
                            <input type="text"
                                   name="last_name"
                                   class="form-control"
                                   value="{{ old('last_name', $data->last_name) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Relation *</label>
                            <select name="relation" class="form-select" required>
                                <option value="">Select Relation</option>
                                @foreach(['father'=>'Father','mother'=>'Mother','husband'=>'Husband'] as $key => $value)
                                    <option value="{{ $key }}"
                                        {{ old('relation', $data->relation) == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Father/Mother/Husband Name *</label>
                            <input type="text"
                                   name="father_name"
                                   class="form-control"
                                   value="{{ old('father_name', $data->father_name) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $data->email) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Contact Number *</label>
                            <input type="text"
                                   name="mobile"
                                   class="form-control"
                                   value="{{ old('mobile', $data->mobile) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Date of Birth *</label>
                            <input type="date"
                                   name="date_of_birth"
                                   class="form-control"
                                   value="{{ old('date_of_birth', $data->date_of_birth) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Gender *</label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                @foreach(['Male','Female','Other'] as $gender)
                                    <option value="{{ $gender }}"
                                        {{ old('gender', $data->gender) == $gender ? 'selected' : '' }}>
                                        {{ $gender }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Branch *</label>
                            <select name="branchId" class="form-select" required>
                                <option value="">Select Branch</option>
                                @foreach($branches ?? [] as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ old('branchId', $data->clinic_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Joining Date *</label>
                            <input type="date"
                                   name="joining_date"
                                   class="form-control"
                                   value="{{ old('joining_date', $data->joining_date) }}"
                                   required>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Department *</label>
                            <select name="department" class="form-select" required>
                                <option value="">Select Department</option>
                                @foreach($departments ?? [] as $depart)
                                    <option value="{{ $depart->id }}"
                                        {{ old('department', $data->department) == $depart->id ? 'selected' : '' }}>
                                        {{ $depart->department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Designation *</label>
                            <select name="designation" class="form-select" required>
                                <option value="">Select Designation</option>
                                @foreach($roles ?? [] as $role)
                                    <option value="{{ $role->id }}"
                                        {{ old('designation', $data->role_id) == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Blood Group *</label>
                            <select name="blood_group" class="form-select" required>
                                <option value="">Select Blood Group</option>
                                @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $group)
                                    <option value="{{ $group }}"
                                        {{ old('blood_group', $data->blood_group) == $group ? 'selected' : '' }}>
                                        {{ $group }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">Aadhar No</label>
                            <input type="text"
                                   name="aadhar_no"
                                   class="form-control"
                                   value="{{ old('aadhar_no', $data->aadharcard) }}">
                        </div>

                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="form-label">PAN No</label>
                            <input type="text"
                                   name="pan_no"
                                   class="form-control"
                                   value="{{ old('pan_no', $data->pancard) }}">
                        </div>

                    </div>
                </div>
            </div>

            {{-- ADDRESS INFORMATION --}}
            <div class="accordion-item border mb-4">
                <div class="accordion-button bg-white">
                    <h5>
                        <i data-feather="map-pin" class="text-primary me-2"></i>
                        Address Information
                    </h5>
                </div>

                <div class="accordion-body border-top">
                    <div class="row">

                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text"
                                   name="address"
                                   class="form-control"
                                   value="{{ old('address', $data->address) }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-select">
                                <option value="">Select Country</option>
                                @foreach($countries ?? [] as $country)
                                    <option value="{{ $country->id }}"
                                        {{ old('country', $data->country) == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Pin Code</label>
                            <input type="text"
                                   name="pincode"
                                   class="form-control"
                                   value="{{ old('pincode', $data->pincode) }}">
                        </div>

                    </div>
                </div>
            </div>

            {{-- EMERGENCY INFORMATION --}}
            <div class="accordion-item border mb-4">
                <div class="accordion-button bg-white">
                    <h5>
                        <i data-feather="info" class="text-primary me-2"></i>
                        Emergency Information
                    </h5>
                </div>

                <div class="accordion-body border-top">
                    <div class="row">

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Emergency Contact 1</label>
                            <input type="text"
                                   name="eng_first"
                                   class="form-control"
                                   value="{{ old('eng_first', $data->eng_first) }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Relation</label>
                            <input type="text"
                                   name="relation_first"
                                   class="form-control"
                                   value="{{ old('relation_first', $data->relation_first) }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text"
                                   name="relation_first_name"
                                   class="form-control"
                                   value="{{ old('relation_first_name', $data->relation_first_name) }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Emergency Contact 2</label>
                            <input type="text"
                                   name="emg_scnd_number"
                                   class="form-control"
                                   value="{{ old('emg_scnd_number', $data->emg_scnd_number) }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Relation</label>
                            <input type="text"
                                   name="emg_scd_relation"
                                   class="form-control"
                                   value="{{ old('emg_scd_relation', $data->emg_scd_relation) }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text"
                                   name="emg_scnd_name"
                                   class="form-control"
                                   value="{{ old('emg_scnd_name', $data->emg_scnd_name) }}">
                        </div>

                    </div>
                </div>
            </div>

            {{-- BANK INFORMATION --}}
            <div class="accordion-item border mb-4">
                <div class="accordion-button bg-white">
                    <h5>
                        <i class="ti ti-building-bank text-primary me-2"></i>
                        Bank Information
                    </h5>
                </div>

                <div class="accordion-body border-top">
                    <div class="row">

                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text"
                                   name="bank_name"
                                   class="form-control"
                                   value="{{ old('bank', $data->bank) }}">
                        </div>

                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="text"
                                   name="account"
                                   class="form-control"
                                   value="{{ old('account', $data->account) }}">
                        </div>

                        <div class="col-lg-3 mb-3">
                            <label class="form-label">IFSC</label>
                            <input type="text"
                                   name="ifsc"
                                   class="form-control"
                                   value="{{ old('ifsc', $data->ifsc) }}">
                        </div>

                        <div class="col-lg-3 mb-3">
                            <label class="form-label">Branch</label>
                            <input type="text"
                                   name="branch"
                                   class="form-control"
                                   value="{{ old('branch', $data->branch) }}">
                        </div>

                    </div>
                </div>
            </div>

            {{-- PASSWORD --}}
            {{--  <div class="accordion-item border mb-4">
                <div class="accordion-button bg-white">
                    <h5>
                        <i data-feather="lock" class="text-primary me-2"></i>
                        Password
                    </h5>
                </div>  --}}

                {{--  <div class="accordion-body border-top">
                    <p class="text-muted">
                        Leave password fields blank if you don't want to change the password.
                    </p>

                    <div class="row">

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   autocomplete="new-password" value="{{ $data->password }}">
                        </div>

                        <div class="col-lg-4 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password"
                                   name="confirm_password"
                                   id="confirm_password"
                                   class="form-control"
                                   autocomplete="new-password">
                        </div>

                    </div>
                </div>  --}}
            {{--  </div>  --}}

            {{-- BUTTONS --}}
            <div class="text-end mb-3">
                <button type="button"
                        class="btn btn-secondary me-2"
                        onclick="window.location.reload()">
                    Reset
                </button>

                <button type="submit"
                        id="submitEmployee"
                        class="btn btn-primary">
                    Update Employee
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function () {

    // IMAGE PREVIEW
    $('#image-sign').on('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        if (file.size > 4 * 1024 * 1024) {
            Swal.fire('Error', 'Image size must be below 4 MB.', 'error');
            $(this).val('');
            return;
        }

        if (!file.type.startsWith('image/')) {
            Swal.fire('Error', 'Please select a valid image.', 'error');
            $(this).val('');
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            $('.frames').html(
                '<img src="' + e.target.result + '" ' +
                'style="width:100%;height:100%;object-fit:cover;">'
            );
        };

        reader.readAsDataURL(file);
    });

    // CANCEL SELECTED IMAGE
    $('#cancelImage').on('click', function () {
        $('#image-sign').val('');
    });

    // FORM VALIDATION
    $('#employeeForm').validate({

        rules: {
            first_name: {
                required: true
            },
            last_name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            mobile: {
                required: true
            },
            password: {
                minlength: 6
            },
            confirm_password: {
                equalTo: '#password'
            }
        },

        messages: {
            first_name: {
                required: 'First name is required.'
            },
            last_name: {
                required: 'Last name is required.'
            },
            email: {
                required: 'Email is required.',
                email: 'Enter a valid email address.'
            },
            mobile: {
                required: 'Contact number is required.'
            },
            password: {
                minlength: 'Password must be at least 6 characters.'
            },
            confirm_password: {
                equalTo: 'Passwords do not match.'
            }
        },

        errorElement: 'p',

        errorPlacement: function (error, element) {
            error.addClass('text-danger');
            error.insertAfter(element);
        },

        submitHandler: function (form) {

            const submitButton = $('#submitEmployee');

            submitButton
                .prop('disabled', true)
                .text('Please wait...');

            $(form).ajaxSubmit({

                dataType: 'json',

                success: function (res) {

                    if (
                        res.statuscode == '0x200' ||
                        res.status == 'Success'
                    ) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: res.message || 'Employee updated successfully.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(function () {
                            window.location.href =
                                "{{ route('pages', ['type' => 'employee']) }}";
                        });

                    } else {

                        if (res.errors) {

                            $.each(res.errors, function (field, errors) {

                                const input = $('[name="' + field + '"]');

                                input.addClass('is-invalid');

                                input.next('.validation-errors').remove();

                                input.after(
                                    '<p class="text-danger validation-errors">' +
                                    errors[0] +
                                    '</p>'
                                );
                            });

                        } else {

                            Swal.fire(
                                'Error',
                                res.message || 'Unable to update employee.',
                                'error'
                            );
                        }
                    }
                },

                error: function (xhr) {

                    Swal.fire(
                        'Error',
                        xhr.responseJSON?.message ||
                        'Something went wrong. Please try again.',
                        'error'
                    );
                },

                complete: function () {

                    submitButton
                        .prop('disabled', false)
                        .text('Update Employee');
                }
            });

            return false;
        }
    });

});
</script>
@endpush
