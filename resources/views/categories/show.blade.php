<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تفاصيل التصنيف - Tech Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Tech Store</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 650px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">تفاصيل التصنيف</h4>
        </div>

        <div class="card-body">
            <h5>اسم التصنيف</h5>
            <p>{{ $category->name }}</p>

            <h5>الوصف</h5>
            <p>{{ $category->description ?? 'لا يوجد وصف' }}</p>

            <h5>عدد المنتجات</h5>
            <p>{{ $category->products()->count() }}</p>

            <hr>

            <a href="{{ route('categories.edit', $category->id) }}"
               class="btn btn-warning">تعديل التصنيف</a>

            <a href="{{ route('categories.index') }}"
               class="btn btn-secondary">العودة للتصنيفات</a>
        </div>
    </div>
</div>

</body>
</html>