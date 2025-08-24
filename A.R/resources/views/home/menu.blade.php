@extends('home.app')

@section('title', 'منو')

@section('content')
    <section class="container py-5">
        <h2 class="fw-bold text-center mb-5">منوی محبوب</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <img src="https://images.unsplash.com/photo-1604908177522-040bb69bbdeb" class="card-img-top" alt="پیتزا">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">پیتزا مخصوص</h5>
                        <p class="text-muted">پنیر، سوسیس، قارچ</p>
                        <span class="text-warning fw-bold">150,000 تومان</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <img src="https://images.unsplash.com/photo-1550547660-d9450f859349" class="card-img-top" alt="برگر">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">برگر ویژه</h5>
                        <p class="text-muted">گوشت، پنیر، سالاد</p>
                        <span class="text-warning fw-bold">120,000 تومان</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow h-100">
                    <img src="https://images.unsplash.com/photo-1606788075761-210b5f0d56c7" class="card-img-top" alt="پاستا">
                    <div class="card-body text-center">
                        <h5 class="fw-bold">پاستا ایتالیایی</h5>
                        <p class="text-muted">سس مخصوص و پنیر پارمزان</p>
                        <span class="text-warning fw-bold">180,000 تومان</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
