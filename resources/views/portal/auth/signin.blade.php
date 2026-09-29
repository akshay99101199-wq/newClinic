<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Clinic and Hospital Management Software for managing patients, doctors, appointments, prescriptions, billing, pharmacy, laboratory, and hospital operations efficiently.">
    <meta name="keywords"
        content="hospital management software, clinic management software, hospital software, clinic software, hospital management system, clinic management system, patient management software, doctor appointment software, hospital billing software, pharmacy management software, laboratory management software, healthcare management software, patient record management, medical software">
    <meta name="author" content="Dhronix Bharat Technologies">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hospital & Clinic Management Software | Dhronix</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/assets/img/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/assets/img/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}">

</head>

<body class="account-page">
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper bg-img">
                <div class="login-content authent-content">
                    <form id="loginForm">
                        <div class="login-userset">
                            <div class="login-logo logo-normal">
                                <img src="{{ asset('public/assets/img/logo.svg') }}" alt="img">
                            </div>
                            <a href="{{ route('login') }}" class="login-logo logo-white">
                                <img src="{{ asset('public/assets/img/logo-white.svg') }}" alt="Img">
                            </a>
                            <div class="login-userheading">
                                <h3>Sign In</h3>
                                <h4 class="fs-16">Access the Clinic Care panel using your mobile and passcode.</h4>
                            </div>
                            <input type="hidden" name="longitude" value="">
                            <input type="hidden" name="latitude" value="">
                            <div class="mb-3">

                                <label class="form-label">
                                    Financial Year <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <select class="form-select" id="financialYears" name="financialYears" required>
                                        <option value="" selected disabled>Select Financial Year</option>

                                        @foreach ($financialYears as $row)
                                            <option value="{{ $row->id }}">
                                                {{ $row->fy_name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mobile <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="text" name="mobile" id="mobile"
                                        class="form-control border-end-0">
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-phone"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger"> *</span></label>
                                <div class="pass-group">
                                    <input type="password" name="password" id="password"
                                        class="pass-input form-control">
                                    <span class="ti toggle-password ti-eye-off text-gray-9"></span>
                                </div>
                            </div>
                            <div class="mb-3">

                            <div class="formdata"></div>
                            </div>

                            <div class="form-login authentication-check">
                                <div class="row">
                                    <div class="col-12 d-flex align-items-center justify-content-between">
                                        <div class="custom-control custom-checkbox">
                                            <label class="checkboxs ps-4 mb-0 pb-0 line-height-1 fs-16 text-gray-6">
                                                <input type="checkbox" class="form-control">
                                                <span class="checkmarks"></span>Remember me
                                            </label>
                                        </div>
                                        <div class="text-end">
                                            <a class="text-orange fs-16 fw-medium"
                                                href="{{ route('forgetindex') }}">Forgot
                                                Password?</a>
                                        </div>

                                    </div>
                                </div>


                            </div>
                            {{--  <div class="form-login">
                                <button type="submit" class="btn btn-primary w-100">Sign In</button>
                            </div>  --}}
                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Sign In</button>
                            </div>
                            {{--  <div class="form-setlogin or-text">
                                   <h4>OR</h4>
                               </div>
                               <div class="mt-2">
                                   <div class="d-flex align-items-center justify-content-center flex-wrap">
                                       <div class="text-center me-2 flex-fill">
                                           <a href="javascript:void(0);"
                                               class="br-10 p-2 btn btn-info d-flex align-items-center justify-content-center">
                                               <img class="img-fluid m-1" src="assets/img/icons/facebook-logo.svg" alt="Facebook">
                                           </a>
                                       </div>
                                       <div class="text-center me-2 flex-fill">
                                           <a href="javascript:void(0);"
                                               class="btn btn-white br-10 p-2  border d-flex align-items-center justify-content-center">
                                               <img class="img-fluid m-1" src="assets/img/icons/google-logo.svg" alt="Facebook">
                                           </a>
                                       </div>
                                       <div class="text-center flex-fill">
                                           <a href="javascript:void(0);"
                                               class="bg-dark br-10 p-2 btn btn-dark d-flex align-items-center justify-content-center">
                                               <img class="img-fluid m-1" src="assets/img/icons/apple-logo.svg" alt="Apple">
                                           </a>
                                       </div>
                                   </div>
                               </div>  --}}
                            <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
                                <p>Copyright &copy; 2026 Dhronix Bharat Technologies</p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <div class="modal fade" id="passwordResetModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content shadow-lg border-0 rounded-3">
                <div class="modal-header bg-light border-bottom pb-3">
                    <h5 class="modal-title fw-semibold">Forgot Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <form id="passwordRequestForm" action="#" method="post">
                        <b>
                            <p class="text-danger"></p>
                        </b>
                        <input type="hidden" name="type" value="request">
                        {{ csrf_field() }}
                        <div class="form-group my-1">
                            <label class="fw-medium">Mobile</label>
                            <input type="text" name="mobile" class="form-control my-1"
                                placeholder="Enter Mobile Number" required>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100 fw-semibold py-2" type="submit">Reset
                                Request</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content shadow-lg border-0 rounded-3">
                <!-- Header -->
                <div class="modal-header bg-light border-bottom pb-3">
                    <h5 class="modal-title fw-semibold">
                        <i class="bi bi-lock me-2 text-primary"></i>
                        Reset Password
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 py-3">
                    <form id="passwordForm" action="#" method="post">
                        <b>
                            <p class="text-danger"></p>
                        </b>
                        <input type="hidden" name="mobile">
                        <input type="hidden" name="type" value="reset">
                        {{ csrf_field() }}

                        <!-- OTP -->
                        <div class="form-group mb-3">
                            <label class="fw-medium">Reset Token</label>
                            <div class="input-group mt-1">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-key text-primary"></i>
                                </span>
                                <input type="text" name="token" class="form-control" placeholder="Enter OTP"
                                    required pattern="[0-9]*" maxlength="6" minlength="6">
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="form-group mb-3">
                            <label class="fw-medium">New Password</label>
                            <div class="input-group mt-1">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-lock text-primary"></i>
                                </span>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Enter New Password" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-primary w-100 fw-semibold py-2" type="submit">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                Reset Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="modal-footer bg-light border-0 justify-content-center">
                    <small class="text-muted">
                        Remember your password?
                        <a href="javascript:void(0)" class="text-primary fw-semibold" data-bs-dismiss="modal">
                            Login here
                        </a>
                    </small>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('public/assets/js/feather.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/script.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script>
        $(document).ready(function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {

                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    var longitude = $("#loginForm").find('[name="longitude"]').val(lng);
                    var latitude = $("#loginForm").find('[name="latitude"]').val(lat);
                    $('[name="longitude"]').val(position.coords.longitude);
                    $('[name="latitude"]').val(position.coords.latitude);
                })
            }

            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Initiating Session',
                    html: 'Verifying credentials and security tokens...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "{{ route('authLogin') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                            swal.close();
                            if (data.status == "Login") {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Successfully logged in.',
                                    showConfirmButton: false,
                                    timer: 1200
                                }).then(function() {
                                    window.location.href = "{{ route('home') }}";
                                });
                            } else if (data.status == "otpsent" || data.status == "preotp") {
                                $('div.formdata').append(`
                                    <div class="form-group">
                                        <label for="otp">OTP</label>
                                        <div class="password-group text-end">
                                            <a class="text-orange fs-16 fw-medium" href="javascript:void(0)" onclick="OTPRESEND()">Resend OTP</a>
                                        </div>
                                        <input type="password" class="form-control" placeholder="Enter OTP" name="otp" required>
                                    </div>`);

                                if (data.status == "preotp") {
                                    $('b.successText').text('Please use previous OTP sent on your mobile.');
                                    setTimeout(function() {
                                        $('b.successText').text('');
                                    }, 5000);
                                }
                            }
                        },
                    error: () => Swal.fire({
                        icon: 'warning',
                        title: 'Gateway Error',
                        text: 'Retry in a few seconds'
                    })
                });
            });


        });



        function OTPRESEND() {
            let financialYears = $('#financialYears').val();
            let mobile = $('#mobile').val();
            let password = $('input[name="password"]').val();
            if (mobile.length > 0) {
                $.ajax({
                        url: "{{ route('authLogin') }}",
                        type: 'post',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'financialYears' : financialYears,
                            'mobile': mobile,
                            'password': password,
                            'otp': "resend"
                        },
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Wait!',
                                text: 'Please wait, we are working on your request',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading()
                                }
                            });
                        },
                        complete: function() {
                            Swal.close();
                        }
                    })
                    .done(function(data) {
                        if (data.status == "otpsent") {
                            $('b.successText').text('Otp sent successfully');
                            setTimeout(function() {
                                $('b.successText').text('');
                            }, 5000);
                        } else {
                            $('b.errorText').text(data.message || 'Failed to resend OTP.');
                            setTimeout(function() {
                                $('b.errorText').text('');
                            }, 5000);
                        }
                    })
                    .fail(function() {
                        $('b.errorText').text('Something went wrong, try again');
                        setTimeout(function() {
                            $('b.errorText').text('');
                        }, 5000);
                    });
            } else {
                $('b.errorText').text('Enter your registered mobile number');
                setTimeout(function() {
                    $('b.errorText').text('');
                }, 5000);
            }
        }

    </script>

</body>

</html>
