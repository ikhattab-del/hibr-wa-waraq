<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل خدمة</title>
</head>
<body>
    <h2>تعديل خدمة: {{ $service->name }}</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('services.update', $service) }}">
        @csrf
        @method('PUT')
        <div>
            <label>اسم الخدمة</label><br>
            <input type="text" name="name" value="{{ old('name', $service->name) }}" required>
        </div>
        <div>
            <label>التصنيف (category)</label><br>
            <input type="text" name="category" value="{{ old('category', $service->category) }}" required>
        </div>
        <div>
            <label>سعر الوحدة (unit_price)</label><br>
            <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price', $service->unit_price) }}" required>
        </div>
        <div>
            <label>الوصف</label><br>
            <textarea name="description">{{ old('description', $service->description) }}</textarea>
        </div>
        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))>
                متاحة للطلب
            </label>
        </div>
        <button type="submit">تحديث</button>
        <a href="{{ route('services.index') }}">إلغاء</a>
    </form>
</body>
</html>
