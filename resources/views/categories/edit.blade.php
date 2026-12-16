<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعديل المنتج - Tech Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Tech Store</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-warning">
            <h4 class="mb-0">تعديل المنتج</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">التصنيف</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">اختاري التصنيف</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="number" step="0.01" min="0" name="price"
                           class="form-control"
                           value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الكمية</label>
                    <input type="number" min="0" name="quantity"
                           class="form-control"
                           value="{{ old('quantity', $product->quantity) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف المنتج</label>
                    <textarea name="description" class="form-control"
                              rows="4">{{ old('description', $product->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-warning">حفظ التعديلات</button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    إلغاء
                </a>
            </form>

        </div>
    </div>
</div>

</body>
</html>