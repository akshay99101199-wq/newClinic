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
    <title>Hospital & Clinic Management Software | Dhronix</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/assets/img/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public/assets/img/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="account-page">

    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper forgot-pass-wrap bg-img">
                <div class="login-content authent-content">
                    <form id="passwordForm" onsubmit="return false;">
                        <div class="login-userset">
                            <div class="login-logo logo-normal">
                                <img src="{{ asset('public/assets/img/logo.svg') }}" alt="img">
                            </div>
                            <a href="{{ route('login') }}" class="login-logo logo-white">
                                <img src="{{ asset('public/assets/img/logo-white.svg') }}" alt="Img">
                            </a>
                        <input type="text" value="request" name="type" hidden class="form-control border-end-0">

                            <div class="login-userheading">
                                <h3>Forgot password?</h3>
                                <h4>If you forgot your password, well, then we’ll email you instructions to reset your
                                    password.</h4>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="text" value="" name="email" class="form-control border-end-0">
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-mail"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">

                            <div class="formdata"></div>
                            </div>
                            <div class="form-login">
                                <button type="submit" class="btn btn-login" onclick="OTPRESEND_RESET()">Sign Otp</button>
                            </div>
                            <div class="signinform text-center">
                                <h4>Return to<a href="{{ route('login') }}" class="hover-a"> Login </a></h4>
                            </div>

                            <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
                                <p>Copyright &copy; 2026 Dhronix Bharat Technolgies</p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->


    <!-- Bootstrap Core JS -->
    <script src="{{ asset('public/assets/js/feather.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/script.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {

                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                var longitude = $("#passwordForm").find('[name="longitude"]').val(lng);
                var latitude = $("#passwordForm").find('[name="latitude"]').val(lat);
                $('[name="longitude"]').val(position.coords.longitude);
                $('[name="latitude"]').val(position.coords.latitude);
            })
        }



function OTPRESEND_RESET() {

    let email = $('#passwordForm').find('input[name="email"]').val();

    if (email == '') {
        Swal.fire('Error', 'Please enter your email.', 'error');
        return;
    }

    $.ajax({
        url: "{{ route('authreset') }}",
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            type: 'request',
            email: email
        },

        beforeSend: function () {
            Swal.fire({
                title: 'Wait!',
                text: 'Sending OTP...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },

        success: function (data) {

            Swal.close();

            if (data.status == 'otpsent') {

                // Change type from request to verify
                $('input[name="type"]').val('verify');

                // Disable email after OTP is sent
                $('input[name="email"]').prop('readonly', true);

                // Add OTP field
                $('.formdata').html(`
                    <div class="form-group mb-3">

                        <label class="form-label">
                            OTP <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="otp"
                            class="form-control"
                            placeholder="Enter OTP"
                            maxlength="6"
                        >

                        <div class="text-end mt-2">
                            <a href="javascript:void(0)"
                               onclick="OTPRESEND_RESET()"
                               class="text-orange fs-16 fw-medium">
                                Resend OTP
                            </a>
                        </div>

                    </div>
                `);

                $('.form-login button')
                    .text('Verify OTP')
                    .attr('onclick', 'VERIFY_OTP()');

                Swal.fire({
                    icon: 'success',
                    title: 'OTP Sent',
                    text: 'OTP has been sent to your email.'
                });
            }
        },

        error: function (xhr) {

            Swal.close();

            let message = 'Something went wrong.';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            Swal.fire('Error', message, 'error');
        }
    });
}


function VERIFY_OTP() {

    let email = $('input[name="email"]').val();
    let otp   = $('input[name="otp"]').val();

    if (otp == '') {
        Swal.fire('Error', 'Please enter OTP.', 'error');
        return;
    }

    $.ajax({
        url: "{{ route('authreset') }}",
        type: "POST",

        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        data: {
            type: 'verify',
            email: email,
            otp: otp
        },

        beforeSend: function () {

            Swal.fire({
                title: 'Wait!',
                text: 'Verifying OTP...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

        },

        success: function (data) {

            Swal.close();

            if (data.status == 'verified') {

                // Change request type to reset
                $('input[name="type"]').val('reset');

                /*
                |--------------------------------------------------------------------------
                | OTP VERIFIED
                | Hide OTP and show password fields
                |--------------------------------------------------------------------------
                */

                $('.formdata').html(`

                    <div class="mb-3">

                        <label class="form-label">
                            New Password
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter new password"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Confirm Password
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirm new password"
                        >

                    </div>

                `);

                $('.form-login button')
                    .text('Reset Password')
                    .attr('onclick', 'RESET_PASSWORD()');

                Swal.fire({
                    icon: 'success',
                    title: 'OTP Verified',
                    text: 'Now enter your new password.'
                });
            }
        },

        error: function (xhr) {

            Swal.close();

            let message = 'Invalid OTP.';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            Swal.fire('Error', message, 'error');
        }
    });
}


function RESET_PASSWORD() {

    let email = $('input[name="email"]').val();
    let password = $('input[name="password"]').val();
    let password_confirmation =
        $('input[name="password_confirmation"]').val();

    if (password == '') {
        Swal.fire('Error', 'Please enter new password.', 'error');
        return;
    }

    if (password_confirmation == '') {
        Swal.fire('Error', 'Please confirm your password.', 'error');
        return;
    }

    if (password !== password_confirmation) {
        Swal.fire('Error', 'Passwords do not match.', 'error');
        return;
    }

    $.ajax({
        url: "{{ route('authreset') }}",
        type: "POST",

        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        data: {
            type: 'reset',
            email: email,
            password: password,
            password_confirmation: password_confirmation
        },

        beforeSend: function () {

            Swal.fire({
                title: 'Wait!',
                text: 'Resetting password...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

        },

        success: function (data) {

            Swal.close();

            if (data.status == 'TXN') {

                Swal.fire({
                    icon: 'success',
                    title: 'Password Reset',
                    text: 'Your password has been reset successfully.',
                    confirmButtonText: 'Go to Login'
                }).then(() => {

                    window.location.href =
                        "{{ route('login') }}";

                });
            }
        },

        error: function (xhr) {

            Swal.close();

            let message = 'Something went wrong.';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            Swal.fire('Error', message, 'error');
        }
    });
}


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
