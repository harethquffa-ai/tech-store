<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إضافة تصنيف جديد</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="fw-bold mb-4">إضافة تصنيف جديد</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">اسم التصنيف</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="مثال: الشاشات"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف التصنيف</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        placeholder="اكتبي وصف التصنيف"
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ التصنيف
                </button>

                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
