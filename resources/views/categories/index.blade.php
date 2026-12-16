<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة التصنيفات - Tech Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Tech Store</a>

        <a href="{{ route('products.index') }}" class="btn btn-outline-light">
            المنتجات
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>إدارة التصنيفات</h2>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + إضافة تصنيف
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>اسم التصنيف</th>
                            <th>الوصف</th>
                            <th>عدد المنتجات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                            <tr>
                                <td>{{ $category->id }}</td>

                                <td class="fw-bold">
                                    {{ $category->name }}
                                </td>

                                <td>
                                    {{ $category->description ?? 'لا يوجد وصف' }}
                                </td>

                                <td>
                                    {{ $category->products_count }}
                                </td>

                                <td>

                                    <a href="{{ route('categories.show', $category->id) }}"
                                       class="btn btn-info btn-sm">
                                        التفاصيل
                                    </a>

                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="btn btn-warning btn-sm">
                                        تعديل
                                    </a>

                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف التصنيف؟')">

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
                                <td colspan="5" class="text-muted">
                                    لا توجد تصنيفات حاليًا.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">
        العودة للمتجر
    </a>

</div>

</body>
</html>
