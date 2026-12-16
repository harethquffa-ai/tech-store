<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tech Store - متجرك الإلكتروني</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #101d35;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: bold;
            color: #00d4ff !important;
        }

        .hero {
            background: linear-gradient(135deg, #101d35, #174b77);
            color: white;
            padding: 75px 20px;
            text-align: center;
            border-radius: 0 0 35px 35px;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .hero p {
            color: #d5e6f5;
            font-size: 18px;
        }

        .search-box {
            max-width: 600px;
            margin: 25px auto 0;
        }

        .section-title {
            color: #101d35;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 22px 10px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            height: 100%;
        }

        .category-card .icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .product-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-icon {
            background: #e8f4fc;
            font-size: 65px;
            padding: 35px;
            text-align: center;
        }

        .product-card .card-body {
            padding: 20px;
        }

        .price {
            color: #087fba;
            font-size: 21px;
            font-weight: bold;
        }

        .btn-tech {
            background: #087fba;
            color: white;
            border-radius: 8px;
        }

        .btn-tech:hover {
            background: #075d8b;
            color: white;
        }

        footer {
            background: #101d35;
            color: white;
            padding: 25px;
            margin-top: 60px;
            text-align: center;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            TECH STORE
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">
                        الرئيسية
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        إدارة المنتجات
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categories.index') }}">
                        التصنيفات
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<section class="hero">

    <div class="container">

        <h1>مرحباً بك في Tech Store</h1>

        <p>
            اكتشف أحدث الأجهزة الإلكترونية والتقنيات بأفضل الأسعار
        </p>

        <form action="{{ route('home') }}" method="GET" class="search-box">

            <div class="input-group">

                <input
                    type="text"
                    name="search"
                    class="form-control form-control-lg"
                    placeholder="ابحث عن هاتف أو لابتوب أو سماعات..."
                    value="{{ request('search') }}"
                >

                <button class="btn btn-info btn-lg" type="submit">
                    بحث
                </button>

            </div>

        </form>

    </div>

</section>

<div class="container mt-5">

    <h3 class="section-title">تسوق حسب التصنيف</h3>

    <div class="row g-3 mb-5">

        @php
            $categoryIcons = [
                'الهواتف' => '📱',
                'اللابتوبات' => '💻',
                'السماعات' => '🎧',
                'الإكسسوارات' => '⌚',
            ];
        @endphp

        @foreach(\App\Models\Category::orderBy('name')->get() as $category)

            <div class="col-6 col-md-3">

                <a href="{{ route('home', ['search' => $category->name]) }}"
                   class="text-decoration-none text-dark">

                    <div class="category-card">

                        <div class="icon">
                            {{ $categoryIcons[$category->name] ?? '📦' }}
                        </div>

                        <h5>{{ $category->name }}</h5>

                        <small class="text-muted">
                            {{ $category->products()->count() }} منتج
                        </small>

                    </div>

                </a>

            </div>

        @endforeach

    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="section-title mb-0">
            أحدث المنتجات
        </h3>

        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
            إدارة المنتجات
        </a>

    </div>

    <div class="row g-4">

        @forelse($products as $product)

            @php
                $categoryName = $product->categoryRelation->name ?? 'بدون تصنيف';

                $icons = [
                    'الهواتف' => '📱',
                    'اللابتوبات' => '💻',
                    'السماعات' => '🎧',
                    'الإكسسوارات' => '⌚',
                ];

                $icon = $icons[$categoryName] ?? '📦';
            @endphp

            <div class="col-md-6 col-lg-4">

                <div class="card product-card">

                    <div class="product-icon">
                        {{ $icon }}
                    </div>

                    <div class="card-body">

                        <span class="badge bg-info text-dark mb-2">
                            {{ $categoryName }}
                        </span>

                        <h5 class="card-title fw-bold">
                            {{ $product->name }}
                        </h5>

                        <p class="text-muted">
                            {{ $product->description ?? 'لا يوجد وصف لهذا المنتج' }}
                        </p>

                        <p class="price mb-2">
                            ${{ number_format($product->price, 2) }}
                        </p>

                        <p class="text-muted">
                            الكمية المتوفرة: {{ $product->quantity }}
                        </p>

                        <a href="{{ route('products.show', $product->id) }}"
                           class="btn btn-tech w-100">
                            عرض التفاصيل
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info text-center p-4">

                    @if(request('search'))
                        لا توجد منتجات تطابق كلمة البحث.
                    @else
                        لا توجد منتجات حاليًا في المتجر.
                    @endif

                </div>

            </div>

        @endforelse

    </div>

</div>

<footer>
    <p class="mb-1">Tech Store © 2026</p>
    <small>متجرك الإلكتروني للأجهزة والتقنيات الحديثة</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
