
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تفاصيل المنتج - Tech Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Tech Store
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow-sm mx-auto" style="max-width: 750px;">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">تفاصيل المنتج</h4>
        </div>

        <div class="card-body">

            <h3 class="mb-4">{{ $product->name }}</h3>

            <hr>

            <div class="mb-3">
                <strong>التصنيف:</strong>
                <span class="badge bg-info text-dark">
                    {{ $product->categoryRelation->name ?? 'بدون تصنيف' }}
                </span>
            </div>

            <div class="mb-3">
                <strong>السعر:</strong>
                {{ number_format($product->price, 2) }}
            </div>

            <div class="mb-3">
                <strong>الكمية المتوفرة:</strong>
                {{ $product->quantity }}
            </div>

            <div class="mb-3">
                <strong>وصف المنتج:</strong>

                <p class="mt-2">
                    {{ $product->description ?? 'لا يوجد وصف لهذا المنتج' }}
                </p>
            </div>

            <hr>

            <a href="{{ route('products.edit', $product->id) }}"
               class="btn btn-warning">
                تعديل المنتج
            </a>

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                العودة للمنتجات
            </a>

        </div>

    </div>

</div>

</body>
</html>
