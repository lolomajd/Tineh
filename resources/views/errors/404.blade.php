@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <section class="wrap missing text-center">
        <div class="error-code" dir="ltr" aria-label="404">
            4<img src="{{ asset('images/moon.jpg') }}" alt="0">4
        </div>
        <h1>الصفحة غير موجودة</h1>
        <p class="description">يمكن تغيّر الرابط، أو القطعة اللي بتدور عليها مش موجودة في المجموعة.</p>
        <div class="actions justify-content-center">
            <a class="button" href="{{ route('products.index') }}">تصفّح القطع <span aria-hidden="true">←</span></a>
            <a class="plain-link" href="{{ route('home') }}">الرجوع للرئيسية</a>
        </div>
    </section>
@endsection
