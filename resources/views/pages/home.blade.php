@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <section class="intro">
        <div class="wrap intro-grid">
            <div class="intro-text">
                <p class="eyebrow">مشغل فخّار فلسطيني</p>
                <h1>من طين الخليل <span>إلى بيتك</span></h1>
                <p class="description">نشكّل الطين على الدولاب ونلوّنه باليد، من أوّل فنجان قهوة في الصباح لآخر صحن على سفرة العيلة.</p>
                <div class="actions">
                    <a class="button" href="{{ route('products.index') }}">تصفّح القطع <span aria-hidden="true">←</span></a>
                    <a class="plain-link" href="{{ route('about') }}">حكاية المشغل</a>
                </div>
            </div>
            <div class="hero-art">
                <img class="arch" src="{{ asset('images/vessels.jpg') }}" alt="ثلاث مزهريات فخّارية بلون الرمل">
                <img class="inset" src="{{ asset('images/wheel.jpg') }}" alt="تشكيل الطين باليد على الدولاب">
                <img class="sun" src="{{ asset('images/sun.svg') }}" alt="">
            </div>
        </div>
    </section>

    <section class="wrap collections">
        <div class="section-title">
            <h2>مجموعات طِينة</h2>
            <a class="text-link" href="{{ route('products.index') }}">كل القطع <span aria-hidden="true">←</span></a>
        </div>
        <div class="tiles">
            @foreach ($covers as $key => $cover)
                <a class="collection" href="{{ route('products.category', $key) }}">
                    <img src="{{ asset('images/'.$cover) }}" alt="">
                    <span>{{ config('studio.categories.'.$key) }}</span>
                    <span class="circle-arrow" aria-hidden="true">←</span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
