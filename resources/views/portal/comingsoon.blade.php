<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Coming Soon Hospital</title>

	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

	<style>
		body {
			margin: 0;
			padding: 0;
			font-family: 'Segoe UI', sans-serif;
			background: #f8fbff;
		}

		.error-section {
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 40px 0;
			overflow: hidden;
			background: linear-gradient(135deg, #f8fbff, #eef7ff);
		}

		.error-image img {
			width: 100%;
			max-width: 600px;
			height: auto;
			object-fit: contain;
		}


		.coming-content {
			width: 100%;
			text-align: center;
			padding: 30px 20px;
		}

		/* Coming Soon Heading */
		.coming-title {
			font-size: clamp(45px, 5vw, 76px);
			font-weight: 800;
			color: #103b70;
			letter-spacing: 0px;
			margin-bottom: 22px;
			line-height: 1.15;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		}

		.coming-title span {
			color: #0879e8;
		}

		/* Description */
		.coming-description {
			font-size: 19px;
			line-height: 1.6;
			color: #526582;
			max-width: 550px;
			margin: 0 auto 35px;
		}

		/* Be Ready Button */
		.coming-ready {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 15px;
			min-width: 260px;
			padding: 18px 35px;
			border-radius: 50px;
			background: #dceaff;
			color: #064a99;
			font-size: 21px;
			font-weight: 700;
		}

		.coming-ready i {
			font-size: 25px;
		}

		/* Footer */
		.coming-footer {
			margin-top: 30px;
		}

		.coming-divider {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 20px;
			margin-bottom: 18px;
		}

		.coming-divider span {
			width: 150px;
			height: 2px;
			background: #c9dcf4;
		}

		.coming-divider i {
			color: #103b70;
			font-size: 17px;
		}

		.coming-footer p {
			color: #103b70;
			font-size: 20px;
			font-style: italic;
			font-weight: 500;
		}

		.error-actions {
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 16px;
		}

		.error-home-btn,
		.error-service-btn {
			width: 280px;
			max-width: 100%;
			padding: 15px 20px;
			border-radius: 50px;
			display: inline-flex;
			justify-content: center;
			align-items: center;
			gap: 12px;
			text-decoration: none;
			font-size: 16px;
			font-weight: 700;
			transition: all .3s ease;
		}

		.error-home-btn {
			background: linear-gradient(135deg, #168ce5, #0755a5);
			color: #fff;
			box-shadow: 0 7px 18px rgba(15, 110, 195, .2);
		}

		.error-home-btn:hover {
			background: #103b70;
			color: #fff;
			transform: translateY(-3px);
		}

		/* Tablet */
		@media (max-width: 991px) {
			.coming-title {
				font-size: 55px;
			}

			.coming-footer {
				margin-top: 50px;
			}
		}

		/* Mobile */
		@media (max-width: 767px) {
			.coming-content {
				padding: 15px 5px;
			}

			.coming-title {
				font-size: 45px;
				letter-spacing: -2px;
			}

			.coming-description {
				font-size: 15px;
			}

			.coming-ready {
				min-width: 220px;
				font-size: 18px;
				padding: 15px 25px;
			}

			.coming-footer {
				margin-top: 40px;
			}

			.coming-divider span {
				width: 75px;
			}

			.coming-footer p {
				font-size: 17px;
			}
		}
	</style>
</head>

<body>

	<section class="error-section">
		<div class="container">
			<div class="row align-items-center justify-content-center g-4">

				<!-- Left Side Image -->
				<div class="col-lg-6 col-md-6 col-12">
					<div class="error-image text-center">
						<img src="{{asset('public/assets/images/comingsoon.png')}}"
							alt="Illustration">
					</div>
				</div>

				<!-- Right Side Content -->
				<div class="col-lg-6 col-md-6 col-12">
					<div class="coming-content">

						<h1 class="coming-title">
							Coming <span>Soon</span>
						</h1>


						<p class="coming-description">
							We're building something exceptional to make healthcare
							management smarter, simpler, and more efficient.
							Stay tuned for an enhanced experience!
						</p>
						<div class="coming-ready">
							<i class="fa-solid fa-rocket"></i>
							<span>Be Ready!</span>
						</div>

						 <div class="error-actions mt-5">

                            <a href="{{ route('home') }}" class="error-home-btn">
                                <i class="fa-solid fa-house"></i>
                                Go Back to Dashboard
                            </a>

                        </div>

						<div class="coming-footer">
							<div class="coming-divider">
								<span></span>
								<i class="fa-solid fa-heart"></i>
								<span></span>
							</div>

							<p>Thanks for your patience!</p>
						</div>

					</div>
				</div>

			</div>
		</div>
	</section>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>