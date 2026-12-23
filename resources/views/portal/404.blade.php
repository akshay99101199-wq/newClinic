
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Hospital</title>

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
            max-width: 500px;
            height: auto;
            object-fit: contain;
        }

        .error-content {
            text-align: center;
            padding: 25px;
        }

        .error-number {
            font-size: clamp(110px, 13vw, 180px);
            font-weight: 900;
            line-height: 1;
            letter-spacing: -8px;
            color: #103b70;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .error-zero {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .error-zero i {
            position: absolute;
            font-size: 45px;
            color: #fff;
            letter-spacing: 0;
        }

        .error-wave {
            width: 85%;
            height: 8px;
            border-bottom: 6px solid #2796e8;
            border-radius: 50%;
            transform: rotate(-3deg);
            margin: 15px auto 25px;
        }

        .error-content h1 {
            font-size: clamp(28px, 4vw, 42px);
            color: #103b70;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .error-content p {
            font-size: 16px;
            line-height: 1.8;
            color: #66758c;
            max-width: 480px;
            margin: 0 auto 30px;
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

        .error-service-btn {
            background: transparent;
            border: 2px solid #103b70;
            color: #103b70;
        }

        .error-service-btn:hover {
            background: #103b70;
            color: #fff;
        }

        .error-or {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #103b70;
            font-weight: 600;
        }

        .error-or::before,
        .error-or::after {
            content: '';
            width: 65px;
            height: 2px;
            background: #b9d8f3;
        }

        /* Tablet */
        @media (max-width: 991px) {
            .error-image img {
                max-width: 400px;
            }

            .error-content {
                padding: 15px;
            }
        }

        /* Mobile */
        @media (max-width: 767px) {
            .error-section {
                padding: 30px 15px;
            }

            .error-image {
                text-align: center;
            }

            .error-image img {
                max-width: 300px;
            }

            .error-content {
                padding: 10px 0;
            }

            .error-number {
                font-size: 120px;
                letter-spacing: -5px;
            }

            .error-zero i {
                font-size: 25px;
            }

            .error-content h1 {
                font-size: 30px;
            }

            .error-content p {
                font-size: 14px;
            }
        }

        @media (max-width: 400px) {
            .error-number {
                font-size: 100px;
            }

            .error-content h1 {
                font-size: 26px;
            }

            .error-home-btn,
            .error-service-btn {
                width: 260px;
                font-size: 14px;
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
                        <img src="{{asset('public/assets/images/404.png')}}"
                             alt="Hospital Doctor Illustration">
                    </div>
                </div>

                <!-- Right Side Content -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="error-content">

                        <div class="error-number">
                            4
                            <span class="error-zero">
                                0
                            </span>
                            4
                        </div>

                        <div class="error-wave"></div>

                        <h1>Page Not Found!</h1>

                        <p>
                            Oops! The page you are looking for might have
                            been moved, deleted, or never existed.
                            Don't worry, let's get you back on track.
                        </p>

                        <div class="error-actions">

                            <a href="{{ route('home') }}" class="error-home-btn">
                                <i class="fa-solid fa-house"></i>
                                Go Back to Dashboard
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
