<!DOCTYPE html>
<html lang="en">
<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Dreams POS is a powerful Bootstrap based Inventory Management Admin Template designed for businesses, offering seamless invoicing, project tracking, and estimates.">
	<meta name="keywords" content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
	<meta name="author" content="Dreams Technologies">
	<meta name="robots" content="index, follow">
	<title>@yield('title', 'Admin Panel')</title>

	<script src="{{ asset('public') }}/assets/js/theme-script.js"></script>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{ asset('public') }}/assets/img/favicon.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('public') }}/assets/img/apple-touch-icon.png">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{ asset('public') }}/assets/css/bootstrap.min.css">

	<!-- Datetimepicker CSS -->

	<!-- animation CSS -->
	<link rel="stylesheet" href="{{ asset('public') }}/assets/css/animate.css">

	<!-- Select2 CSS -->

	<!-- Datatable CSS -->
	<link rel="stylesheet" href="{{ asset('public') }}/assets/css/dataTables.bootstrap5.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/fontawesome/css/all.min.css">

	<!-- Daterangepikcer CSS -->

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/tabler-icons/tabler-icons.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ asset('public') }}/assets/css/style.css">

	<link rel="stylesheet" href="{{ asset('public') }}/assets/plugins/flatpickr/flatpickr.min.css">
</head>

<body>

	<div id="global-loader" >
		<div class="whirly-loader"> </div>
	</div>

	<!-- Main Wrapper -->
	<div class="main-wrapper">
        @include('portal.layouts.header')
        @include('portal.layouts.sidebar')
        @yield('content')
        @include('portal.layouts.footer')

	</div>
	<!-- /Main Wrapper -->


	<!-- Bootstrap Core JS -->
	<script src="{{ asset('public') }}/assets/js/bootstrap.bundle.min.js"></script>

	<!-- Feather Icon JS -->
	<script src="{{ asset('public') }}/assets/js/feather.min.js"></script>

	<!-- Slimscroll JS -->
	<script src="{{ asset('public') }}/assets/plugins/simplebar/simplebar.min.js"></script>

	<!-- Datatable JS -->
	<script src="{{ asset('public') }}/assets/js/datatable.js"></script>

	<!-- Chart JS -->
	{{--  <script src="{{ asset('public') }}/assets/plugins/apexchart/apexcharts.min.js"></script>
	<script src="{{ asset('public') }}/assets/plugins/apexchart/chart-data.js"></script>  --}}

	<!-- Chart JS -->
	<script src="{{ asset('public') }}/assets/plugins/chartjs/chart.min.js"></script>
	<script src="{{ asset('public') }}/assets/plugins/chartjs/chart-data.js"></script>

	<!-- Chart JS -->
	<script src="{{ asset('public') }}/assets/js/peity.js"></script>
	<script src="{{ asset('public') }}/assets/plugins/peity/chart-data.js"></script>

	<!-- Daterangepikcer JS -->



	<!-- Custom JS -->
	<script src="{{ asset('public') }}/assets/plugins/flatpickr/flatpickr.min.js"></script>
	<script src="{{ asset('public') }}/assets/js/daterangepicker.js"></script>
	<script src="{{ asset('public') }}/assets/js/script.js"></script>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function (position) {

            // Location globally available
            window.userLatitude = position.coords.latitude;
            window.userLongitude = position.coords.longitude;

            console.log(
                'Latitude:', window.userLatitude,
                'Longitude:', window.userLongitude
            );

        },
        function (error) {
            console.log('Location permission denied:', error.message);
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
}
</script>
</body>
</html>



