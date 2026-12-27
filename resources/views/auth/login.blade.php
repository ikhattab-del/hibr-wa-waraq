<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <h2>تسجيل الدخول</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>البريد الإلكتروني</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>كلمة المرور</label><br>
            <input type="password" name="password" required>
        </div>
        <div>
            <label><input type="checkbox" name="remember"> تذكرني</label>
        </div>
        <button type="submit">دخول</button>
    </form>

    <p>ما عندك حساب؟ <a href="{{ route('register') }}">إنشاء حساب جديد</a></p>
</body>
</html>
