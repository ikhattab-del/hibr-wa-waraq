<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة خدمة</title>
</head>
<body>
    <h2>إضافة خدمة جديدة</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('services.store') }}">
        @csrf
        <div>
            <label>اسم الخدمة</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>التصنيف (category)</label><br>
            <input type="text" name="category" value="{{ old('category') }}" required>
        </div>
        <div>
            <label>سعر الوحدة (unit_price)</label><br>
            <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price') }}" required>
        </div>
        <div>
            <label>الوصف</label><br>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', 1))>
                متاحة للطلب
            </label>
        </div>
        <button type="submit">حفظ</button>
        <a href="{{ route('services.index') }}">إلغاء</a>
    </form>
</body>
</html>
