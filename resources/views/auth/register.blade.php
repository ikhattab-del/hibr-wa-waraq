<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب</title>
</head>
<body>
    <h2>إنشاء حساب جديد</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div>
            <label>الاسم</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>البريد الإلكتروني</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>المنطقة (اختياري)</label><br>
            <input type="text" name="area" value="{{ old('area') }}">
        </div>
        <div>
            <label>كلمة المرور</label><br>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>تأكيد كلمة المرور</label><br>
            <input type="password" name="password_confirmation" required>
        </div>
        <button type="submit">تسجيل</button>
    </form>

    <p>عندك حساب؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
</body>
</html>
