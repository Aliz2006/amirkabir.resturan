@extends('home.app')

@section('title', 'تماس با ما')

@section('content')
    <section class="container py-5 text-center">
        <h2 class="fw-bold mb-4">تماس با ما</h2>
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
                <button class="btn btn-custom px-5">ارسال</button>
            </div>
        </form>
    </section>
@endsection
