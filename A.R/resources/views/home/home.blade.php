@extends('home.app')

@section('title', 'خانه')

@section('content')
    <!-- Hero -->
    <section class="text-center text-white d-flex align-items-center"
             style="height:100vh; background:url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover no-repeat;">
        <div class="bg-dark bg-opacity-75 w-100 h-100 d-flex flex-column justify-content-center">
            <h1 class="display-4 fw-bold">طعم واقعی غذا</h1>
            <p class="lead mb-4">بهترین تجربه غذایی در شهر شما</p>
            <a href="{{ url('/menu') }}" class="btn btn-custom btn-lg px-5">مشاهده منو</a>
        </div>
    </section>
@endsection
