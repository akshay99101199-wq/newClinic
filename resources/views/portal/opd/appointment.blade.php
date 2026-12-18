@extends('portal.layouts.app')
@section('title', 'Appointment')
@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="page-header">
                <div class="add-item d-flex">
                    <div class="page-title">
                        <h4>Add Appointment</h4>
                        <h6>Create new Appointment</h6>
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
                    <a href="{{ route('pages', ['type' => 'opddashboard']) }}" class="btn btn-secondary"><i
                            data-feather="arrow-left" class="me-2"></i>Back to List</a>
                </div>
            </div>
            <form action="{{ route('appointments') }}" id="patientForm" method="Post" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="accordions-items-seperate" id="accordionExample">
                    <div class="accordion-item border mb-4">
                        <h2 class="accordion-header" id="headingOne">
                            <div class="accordion-button bg-white" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                aria-controls="collapseOne">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-inline-flex align-items-center"><i
                                            class="ti ti-users text-primary me-2"></i><span>Patient Information</span></h5>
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
                                                <h6 class="mb-1">Patient Image</h6>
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
                                            <div class="input-blocks">
                                                <label>Appointment Date<span class="text-danger ms-1">*</span></label>
                                                <div class="input-groupicon calender-input">
                                                    <i data-feather="calendar" class="info-img"></i>
                                                    <input type="text" name="joining_date" id="joining_date"
                                                        class="datetimepicker form-control" placeholder="Select Date">
                                                </div>
                                            </div>
                                        </div>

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
                                                        class="text-danger ms-1"></span></label>
                                                <input type="text" name="last_name" id="last_name" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Relation<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select name="relation" id="relation" class="form-select">
                                                    <option value="" selected>Select Relation</option>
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
                                                <input type="text" name="father_name" id="father_name"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email<span
                                                        class="text-danger ms-1"></span></label>
                                                <input type="email" name="email" id="email"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Number<span
                                                        class="text-danger ms-1">*</span></label>
                                                <input type="text" name="mobile" id="mobile"
                                                    class="form-control">
                                            </div>
                                        </div>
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
                                            <div class="input-blocks">
                                                <label class="form-label">Age</label>
                                                <div class="input-groupicon calender-input">
                                                    <i data-feather="calendar" class="info-img"></i>
                                                    <input type="text" name="age" id="age"
                                                        class="datetimepicker form-control" placeholder="Select Date">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Gender<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="form-select" name="gender" id="gender">
                                                    <option value="" selected>Select Gender</option>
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
                                                <select class="form-select" name="branchId" id="branchId">
                                                    <option value="" selected>Select Branch</option>
                                                    @if (!empty($branches))
                                                        @foreach ($branches as $branch)
                                                            <option value="{{ $branch->id }}">{{ $branch->company_name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Doctor<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="form-select" name="designation" id="designation">
                                                    <option value="" selected>Select Designation</option>
                                                    @if (!empty($users))
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}">{{ $user->emp_code .' - '. $user->name .'-'. $user->last_name }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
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
                                            class="feather-edit text-primary me-2"></i><span>Consultancy Fees</span></h5>
                                </div>
                            </div>
                        </div>
                        <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="heading6"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <div class="pass-info">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="mb-3 input-blocks mb-md-0 mb-sm-3">
                                                <label class="form-label">Payment Type<span
                                                        class="text-danger ms-1">*</span></label>
                                                <select class="form-select" name="paymenttype" id="paymenttype">
                                                    <option value="" selected>Select Type</option>
                                                    <option value="LR001">Cash</option>
                                                  @if(!empty($banks))
                                                  @foreach($banks as $row)
                                                    <option value="{{$row->ledger_code}}">{{$row->ledger_namw}}</opt>
                                                    @endforeach
                                                  @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="input-blocks mb-md-0 mb-sm-3">
                                                <label>Fee<span class="text-danger ms-1">*</span></label>
                                                <div class="pass-group">
                                                    <input type="text" name="fee_amount" id="fee_amount"
                                                        class="pass-input form-control" value="">
                                                </div>
                                            </div>
                                        </div>
                                        {{--  <div class="col-lg-2 col-md-6">
                                            <div class="input-blocks mb-0">
                                                <label>Gst(%) if Applicable</label>
                                                <div class="pass-group">
                                                    <input type="text" class="pass-inputa form-control" value=""
                                                        name="get_pecentage" id="get_pecentage">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-6">
                                            <div class="input-blocks mb-0">
                                                <label>Gst Amount</label>
                                                <div class="pass-group">
                                                    <input type="text" class="pass-inputa form-control" value=""
                                                        name="gst_amount" id="gst_amount">
                                                </div>
                                            </div>
                                        </div>  --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="input-blocks mb-0">
                                                <label>Total Amount</label>
                                                <div class="pass-group">
                                                    <input type="text" readonly class="pass-inputa form-control" value=""
                                                        name="total_amount" id="total_amount">
                                                </div>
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
                                            class="feather-edit text-primary me-2"></i><span>Medical History</span></h5>
                                </div>
                            </div>
                        </div>
                        <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="heading6"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body border-top">
                                <div class="pass-info">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-blocks mb-md-0 mb-sm-3">
                                                <label>Chief Complaints / Symptoms<span class="text-danger ms-1">*</span></label>
                                                <div class="pass-group">
                                                    <input type="text" name="symptoms" id="symptoms"
                                                        class="pass-input form-control" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="input-blocks mb-md-0 mb-sm-3">
                                                <label>Existing Medical Conditions<span class="text-danger ms-1">*</span></label>
                                                <div class="pass-group">
                                                    <input type="text" name="old_diseases" id="old_diseases"
                                                        class="pass-input form-control" value="">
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
                    <button type="submit" class="btn btn-primary">Add Patient</button>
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
            $('#fee_amount,#get_pecentage').on('input',function(event){
                event.preventDefault();
                let feeAmount = $('#fee_amount').val();
                {{--  let gstPercentage = $('#get_pecentage').val();
               
                if(gstPercentage > 0){
                    let gstAmount = (parseFloat(feeAmount) * parseFloat(gstPercentage) / 100);
                    total = parseFloat(feeAmount);
                    $('#gst_amount').val(gstAmount);
                    $('#total_amount').val(total);
                }else{
                    total = feeAmount;
                    $('#gst_amount').val();
                    $('#get_pecentage').val(0);  --}}
                    $('#total_amount').val(feeAmount);
                {{--  }   --}}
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

            $('#patientForm').validate({
                rules: {
                    first_name: {
                        required: true
                    },
                },
                messages: {
                    first_name: {
                        required: "First Name Required"
                    },
                },
                errorElement: 'p',
                errorPlacement: function(error, element) {
                    error.addClass('text-danger', 'red');
                    error.insertAfter(element);
                },
                submitHandler: function() {
                    $('#patientForm').append(
                        '<input type="hidden" name="actionType" value="patientInsertUpdate">');
                    var form = $('#patientForm');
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
        });
    </script>
@endpush
