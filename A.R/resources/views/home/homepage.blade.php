<!-- resources/views/home.blade.php -->

    <!-- Navbar -->
@extends('home.app')

    <!-- Hero -->
    @section('content')
    <section id="home" class="text-center text-white d-flex align-items-center" style="height:100vh; background:url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover no-repeat;">
        <div class="bg-dark bg-opacity-75 w-100 h-100 d-flex flex-column justify-content-center">
            <h1 class="display-4 fw-bold">طعم واقعی غذا</h1>
            <p class="lead mb-4">بهترین تجربه غذایی در شهر شما</p>
            <a href="{{ Route('home.menu') }}" class="btn btn-warning btn-lg fw-bold">مشاهده منو</a>
        </div>
    </section>

    <!-- Menu -->
    <section id="menu" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-5">منوی محبوب</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="https://images.unsplash.com/photo-1604908177522-040bb69bbdeb" class="card-img-top" alt="پیتزا">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">پیتزا مخصوص</h5>
                            <p class="card-text text-muted">پنیر، سوسیس، قارچ</p>
                            <span class="text-warning fw-bold">150,000 تومان</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349" class="card-img-top" alt="برگر">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">برگر ویژه</h5>
                            <p class="card-text text-muted">گوشت، پنیر، سالاد</p>
                            <span class="text-warning fw-bold">120,000 تومان</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow h-100">
                        <img src="https://images.unsplash.com/photo-1606788075761-210b5f0d56c7" class="card-img-top" alt="پاستا">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">پاستا ایتالیایی</h5>
                            <p class="card-text text-muted">سس مخصوص و پنیر پارمزان</p>
                            <span class="text-warning fw-bold">180,000 تومان</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1551218808-94e220e084d2" class="img-fluid rounded shadow" alt="about">
                </div>
                <div class="col-md-6 mt-4 mt-md-0">
                    <a href="{{ Route('home.about') }}" class="btn btn-warning btn-lg fw-bold"><h2 class="fw-bold">درباره ما</h2></a>
                    <p class="text-muted">
                        رستوران خفن با سال‌ها تجربه در پخت غذاهای ایرانی و فرنگی، بهترین کیفیت و طعم را برای شما به ارمغان می‌آورد.
                    </p>
                    <a href="#contact" class="btn btn-warning fw-bold">رزرو میز</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-5 bg-light">
        <div class="container text-center">
            <a href="{{ Route('home.call') }}" class="btn btn-warning btn-lg fw-bold"><h2 class="fw-bold mb-4">تماس با ما</h2></a>
            <p class="text-muted mb-4">برای رزرو میز یا سفارش با ما در ارتباط باشید</p>
            <form class="row g-3 justify-content-center">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="نام شما">
                </div>
                <div class="col-md-6">
                    <input type="email" class="form-control" placeholder="ایمیل">
                </div>
                <div class="col-12">
                    <textarea class="form-control" rows="4" placeholder="پیام شما"></textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-warning fw-bold px-5">ارسال</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@endsection
