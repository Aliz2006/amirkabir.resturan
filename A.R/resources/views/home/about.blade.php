@extends('home.app')

@section('title', 'درباره ما')

@section('content')
    <section class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1551218808-94e220e084d2" class="img-fluid rounded shadow" alt="about">
            </div>
            <div class="col-md-6 mt-4 mt-md-0">
                <h2 class="fw-bold">درباره ما</h2>
                <p class="text-muted">
                    رستوران خفن با سال‌ها تجربه در پخت غذاهای ایرانی و فرنگی، بهترین کیفیت و طعم را برای شما به ارمغان می‌آورد.
                </p>
                <a href="{{ url('/contact') }}" class="btn btn-custom">رزرو میز</a>
            </div>
        </div>
    </section>
@endsection
