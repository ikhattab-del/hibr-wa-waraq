<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الخدمات والأسعار</title>
</head>
<body>
    <h2>الخدمات والأسعار</h2>

    <div style="margin-bottom: 12px;">
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('users.index') }}">المستخدمون</a> |
        @endif

        @if (in_array(auth()->user()->role, ['admin', 'staff']))
            <a href="{{ route('services.create') }}">+ إضافة خدمة</a> |
        @endif

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">تسجيل الخروج</button>
        </form>
    </div>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>الخدمة</th>
                <th>التصنيف</th>
                <th>سعر الوحدة</th>
                <th>الحالة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category }}</td>
                    <td>{{ $service->unit_price }}</td>
                    <td>{{ $service->is_active ? 'متاحة' : 'غير متاحة' }}</td>
                    <td>
                        <a href="{{ route('services.show', $service) }}">تفاصيل</a>

                        @if (in_array(auth()->user()->role, ['admin', 'staff']))
                            | <a href="{{ route('services.edit', $service) }}">تعديل</a>
                            |
                            <form method="POST" action="{{ route('services.destroy', $service) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('متأكدة من حذف الخدمة؟')">حذف</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا توجد خدمات مضافة حالياً.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
