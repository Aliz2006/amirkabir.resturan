<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عضویت | رستوران طلایی</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #e63946;
            --primary-hover: #c1121f;
            --secondary: #f2fddf;
            --accent: #a8dadc;
            --dark: #1d3557;
        }

        body {
            background-color: var(--secondary);
            font-family: 'Vazir', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .signup-card {
            max-width: 500px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .signup-header {
            background-color: var(--primary);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(230, 57, 70, 0.25);
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .food-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: #6c757d;
        }

        .divider::before, .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }

        .divider::before {
            margin-left: 10px;
        }

        .divider::after {
            margin-right: 10px;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-4">
    <div class="container">
        <div class="signup-card mx-auto">
            <div class="signup-header">
                <svg class="mx-auto" width="64" height="64" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/>
                </svg>
                <h2 class="mt-3 mb-1">رستوران طلایی</h2>
                <p class="mb-0 opacity-90">به خانواده ما بپیوندید</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <form action="{{ Route('create.user') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="Name" class="form-label">نام</label>
                            <input name="name" type="text" class="form-control form-control-lg" id="Name" placeholder="نام خود را وارد کنید" required>
                        </div>
                        <div class="col-md-6">
                            <label for="lastName" class="form-label">نام خانوادگی</label>
                            <input name="family" type="text" class="form-control form-control-lg" id="family" placeholder="نام خانوادگی خود را وارد کنید" required>
                        </div>

                        <div class="col-12">
                            <label for="phone" class="form-label">شماره تلفن</label>
                            <div class="input-group">
                                <span class="input-group-text">+98</span>
                                <input name="phone" type="tel" class="form-control form-control-lg" id="phone" placeholder="9123456789" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">email</label>
                            <div class="input-group">
                                <input name="email" type="email" class="form-control form-control-lg" id="phone" placeholder="" >
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="password" class="form-label">رمز عبور</label>
                            <input name="password" type="password" class="form-control form-control-lg" id="password" placeholder="رمز عبور خود را وارد کنید" required>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">آدرس</label>
                            <textarea name="addres" class="form-control form-control-lg" id="address" rows="3" placeholder="آدرس کامل خود را وارد کنید"></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 d-flex align-items-center justify-content-center">
                                <svg class="food-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/>
                                </svg>
                                عضویت
                            </button>
                        </div>

                        <div class="col-12">
                            <div class="divider">یا</div>
                        </div>

                        <div class="col-12 text-center">
                            <p class="mb-0">قبلا حساب کاربری دارید؟ <a href="{{ route('login') }}" class="text-primary text-decoration-none">ورود</a></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
