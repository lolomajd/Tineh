@extends('layouts.app')

@section('title', 'تواصل معنا')

@section('content')
    <section class="wrap story split">
        <div>
            <p class="eyebrow">تواصل معنا</p>
            <h1>أهلًا فيك بالمشغل</h1>
            <p class="description">إذا عجبتك قطعة وحاب تعرف أكثر عنها، ابعتلنا اسمها أو رقمها برسالة. ولزيارة المشغل، راسلنا قبل ما تيجي حتى نحدّد موعد.</p>
            <dl class="specs">
                <div><dt>المكان</dt><dd>الخليل، فلسطين</dd></div>
                <div><dt>أيام العمل</dt><dd>السبت إلى الخميس</dd></div>
                <div><dt>البريد</dt><dd><a dir="ltr" href="mailto:{{ config('studio.email') }}">{{ config('studio.email') }}</a></dd></div>
            </dl>
            <a class="button" href="mailto:{{ config('studio.email') }}">اكتب لنا <span aria-hidden="true">←</span></a>
        </div>
        <img class="feature-photo" src="{{ asset('images/workshop.jpg') }}" alt="رفوف وأدوات في مشغل للفخّار">
    </section>
@endsection
