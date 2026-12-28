@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <section class="wrap detail">
        <a class="text-link back" href="{{ route('products.index') }}"><span aria-hidden="true">→</span> رجوع إلى القطع</a>
        <div class="split">
            <img class="feature-photo" src="{{ asset('images/'.$product['image']) }}" alt="{{ $product['name'] }}">
            <div class="detail-text">
                <p class="eyebrow">قطعة رقم {{ $product['id'] }}</p>
                <h1>{{ $product['name'] }}</h1>
                <div class="product-price">
                    {{ $product['price'] }} ₪
                    @if ($product['price'] < 50)
                        <span class="offer">عرض خاص</span>
                    @endif
                </div>
                <p class="description">{{ $product['description'] }}</p>
                <dl class="specs">
                    <div>
                        <dt>التصنيف</dt>
                        <dd><a href="{{ route('products.category', $product['category']) }}">{{ config('studio.categories.'.$product['category']) }}</a></dd>
                    </div>
                    <div><dt>القياس</dt><dd>{{ $product['size'] }}</dd></div>
                    <div><dt>اللون</dt><dd>{{ $product['color'] }}</dd></div>
                </dl>
                <div class="actions">
                    <a href="{{ route('contact') }}" class="button">تواصل معنا <span aria-hidden="true">←</span></a>
                    <a href="{{ route('care') }}" class="plain-link">العناية بالقطعة</a>
                </div>
            </div>
        </div>
    </section>
@endsection
