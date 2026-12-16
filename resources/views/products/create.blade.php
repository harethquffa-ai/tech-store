<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إضافة منتج - Tech Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Tech Store
        </a>

        <a href="{{ route('products.index') }}" class="btn btn-outline-light">
            إدارة المنتجات
        </a>
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="card shadow-sm mx-auto" style="max-width: 850px;">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">إضافة منتج جديد</h3>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="أدخل اسم المنتج"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">التصنيف</label>

                    <select name="category_id" class="form-select" required>

                        <option value="">اختاري التصنيف</option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">السعر ($)</label>

                        <input
                            type="number"
                            name="price"
                            class="form-control"
                            step="0.01"
                            min="0"
                            value="{{ old('price') }}"
                            placeholder="أدخل السعر"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">الكمية</label>

                        <input
                            type="number"
                            name="quantity"
                            class="form-control"
                            min="0"
                            value="{{ old('quantity') }}"
                            placeholder="أدخل الكمية"
                            required
                        >
                    </div>

                </div>

                <div class="mb-4">
                    <label class="form-label">وصف المنتج</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="5"
                        placeholder="اكتب وصف المنتج..."
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ المنتج
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    إلغاء
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
