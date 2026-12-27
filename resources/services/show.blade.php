<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $service->name }}</title>
</head>
<body>
    <h2>{{ $service->name }}</h2>
    <p><strong>التصنيف:</strong> {{ $service->category }}</p>
    <p><strong>سعر الوحدة:</strong> {{ $service->unit_price }}</p>
    <p><strong>الحالة:</strong> {{ $service->is_active ? 'متاحة' : 'غير متاحة' }}</p>
    <p><strong>الوصف:</strong> {{ $service->description ?? '-' }}</p>

    <a href="{{ route('services.index') }}">العودة للخدمات</a>
</body>
</html>
