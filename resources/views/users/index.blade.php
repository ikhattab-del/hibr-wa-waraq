<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين والزبائن</title>
</head>
<body>
    <h2>المستخدمون والزبائن</h2>

    <div style="margin-bottom: 12px;">
        <a href="{{ route('services.index') }}">الخدمات</a> |
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">تسجيل الخروج</button>
        </form>
    </div>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" style="margin-bottom: 16px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث بالاسم، الإيميل، أو المنطقة">
        <select name="role">
            <option value="">كل الأدوار</option>
            <option value="customer" @selected(request('role') === 'customer')>زبون (customer)</option>
            <option value="staff" @selected(request('role') === 'staff')>فريق العمل (staff)</option>
            <option value="admin" @selected(request('role') === 'admin')>أدمن (admin)</option>
        </select>
        <button type="submit">تصفية</button>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>المنطقة</th>
                <th>الدور الحالي</th>
                <th>تغيير الدور</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->area ?? '-' }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <form method="POST" action="{{ route('users.updateRole', $user) }}">
                            @csrf
                            @method('PATCH')
                            <select name="role">
                                <option value="customer" @selected($user->role === 'customer')>customer</option>
                                <option value="staff" @selected($user->role === 'staff')>staff</option>
                                <option value="admin" @selected($user->role === 'admin')>admin</option>
                            </select>
                            <button type="submit">حفظ</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">لا يوجد مستخدمون مطابقون.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 12px;">
        {{ $users->links() }}
    </div>
</body>
</html>
