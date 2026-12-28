@extends('layouts.app')

@section('title', $category ? config('studio.categories.'.$category) : 'القطع')

@section('content')
    <section class="wrap catalog">
        <div class="page-heading">
            <p class="eyebrow">من المشغل</p>
            <h1>قطع الفخّار</h1>
            <nav class="filters" aria-label="تصفية القطع حسب التصنيف">
                <a href="{{ route('products.index') }}" @class(['active' => !$category])>الكل</a>
                @foreach (config('studio.categories') as $key => $name)
                    <a href="{{ route('products.category', $key) }}" @class(['active' => $category === $key])>{{ $name }}</a>
                @endforeach
            </nav>
        </div>

        <div class="tiles">
            @forelse ($products as $product)
                <article @class(['piece', 'featured' => $loop->first])>
                    <div class="piece-photo">
                        <img src="{{ asset('images/'.$product['image']) }}" alt="{{ $product['name'] }}">
                        <span class="number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        @if ($product['price'] < 50)
                            <span class="offer">عرض خاص</span>
                        @endif
                    </div>
                    <div class="piece-info">
                        <div>
                            <h2>{{ $product['name'] }}</h2>
                            <span class="price">{{ $product['price'] }} ₪</span>
                        </div>
                        <a class="details" href="{{ route('products.show', $product['id']) }}" aria-label="تفاصيل {{ $product['name'] }}">
                            التفاصيل <span aria-hidden="true">←</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty text-center">
                    <img src="{{ asset('images/mark.svg') }}" alt="" width="60">
                    <p>لا يوجد عناصر حالياً</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
