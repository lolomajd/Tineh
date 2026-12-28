<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'الرئيسية') | طينة</title>
    <link rel="icon" href="{{ asset('images/mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="wrap navigation" aria-label="التنقل الرئيسي">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/mark.svg') }}" width="41" height="45" alt="">
                طِينة
            </a>
            <div class="links">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>الرئيسية</a>
                <a href="{{ route('products.index') }}" @class(['active' => request()->routeIs('products.*')])>القطع</a>
                <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>من نحن</a>
                <a href="{{ route('care') }}" @class(['active' => request()->routeIs('care')])>العناية بالفخّار</a>
            </div>
            <a href="{{ route('contact') }}" @class(['contact-link', 'active' => request()->routeIs('contact')])>
                تواصل معنا
                <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M16 16 4 4m0 11V4h11"/>
                </svg>
            </a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-content">
            <span>© {{ date('Y') }} مشغل طِينة للفخّار</span>
            <span class="ornament" aria-hidden="true"></span>
            <span>الخليل، فلسطين</span>
        </div>
    </footer>
</body>
</html>
