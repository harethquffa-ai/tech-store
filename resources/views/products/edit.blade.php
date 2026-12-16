<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تعديل المنتج</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-4">تعديل المنتج</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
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
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $product->name) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">التصنيف</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">اختاري التصنيف</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}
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
                            value="{{ old('price', $product->price) }}"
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
                            value="{{ old('quantity', $product->quantity) }}"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">وصف المنتج</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                    >{{ old('description', $product->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    حفظ التعديلات
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary px-4">
                    إلغاء
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
