
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة المنتجات - Tech Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Tech Store
        </a>

        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
                المتجر
            </a>

            <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-sm">
                إدارة التصنيفات
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>إدارة المنتجات</h2>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + إضافة منتج جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>اسم المنتج</th>
                            <th>التصنيف</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>
                                <td>{{ $product->id }}</td>

                                <td class="fw-bold">
                                    {{ $product->name }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $product->categoryRelation->name ?? 'بدون تصنيف' }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($product->price, 2) }}
                                </td>

                                <td>
                                    {{ $product->quantity }}
                                </td>

                                <td>
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="btn btn-info btn-sm">
                                        التفاصيل
                                    </a>

                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="btn btn-warning btn-sm">
                                        تعديل
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            حذف
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    لا توجد منتجات حاليًا.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">
        العودة إلى المتجر
    </a>

</div>

</body>
</html>
