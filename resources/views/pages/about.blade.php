@extends('layouts.app')

@section('title', 'من نحن')

@section('content')
    <section class="wrap story split">
        <div>
            <p class="eyebrow">من نحن</p>
            <h1>حكاية طِينة</h1>
            <p class="description">بدأت حكايتنا في الخليل بطقم قهوة لبيت العيلة. يومها، كان كل واحد فينا يعرف كوبه من ميل الحافة أو نقطة لون على الجنب.</p>
            <p class="description">في مشغلنا الصغير، نترك للطين هالاختلاف. نشكّل كل قطعة على الدولاب، ونستنى لحدّ ما تنشف قبل الحرق الأول. بعدها نضيف اللون ونرجعها للفرن مرّة ثانية.</p>
            <a class="button" href="{{ route('products.index') }}">شوف القطع <span aria-hidden="true">←</span></a>
        </div>
        <img class="feature-photo" src="{{ asset('images/studio.jpg') }}" alt="يد حرفيّ تشكّل كوبًا على دولاب الفخّار">
    </section>
@endsection
