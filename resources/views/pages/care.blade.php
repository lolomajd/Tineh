@extends('layouts.app')

@section('title', 'العناية بالفخّار')

@section('content')
    <section class="wrap story split">
        <div>
            <p class="eyebrow">دليل طِينة</p>
            <h1>العناية بالفخّار</h1>
            <ol class="tips">
                <li>
                    <h2>بعد الاستخدام</h2>
                    <p>اغسل القطعة بماء فاتر وصابون خفيف. استخدم إسفنجة ناعمة حتى تظلّ طبقة الطلاء سليمة.</p>
                </li>
                <li>
                    <h2>بين السخن والبارد</h2>
                    <p>اترك القطعة تبرد قبل غسلها. وتجنّب نقلها من الثلّاجة مباشرة إلى مصدر حرارة.</p>
                </li>
                <li>
                    <h2>على الرفّ</h2>
                    <p>نشّف القاعدة جيدًا، وحطّ قطعة قماش خفيفة بين الأطباق المكدّسة حتى ما تخدش بعضها.</p>
                </li>
            </ol>
            <a class="text-link" href="{{ route('contact') }}">عندك سؤال عن قطعة؟ تواصل معنا <span aria-hidden="true">←</span></a>
        </div>
        <img class="feature-photo" src="{{ asset('images/care.jpg') }}" alt="أكواب وأطباق فخّارية مرتّبة على طاولة خشبية">
    </section>
@endsection
