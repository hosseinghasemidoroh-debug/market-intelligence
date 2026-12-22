<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ورود مدیر | Market Intelligence</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-sm border-0" style="width:100%;max-width:430px">
        <div class="card-body p-4 p-md-5">
            <h1 class="h4 mb-2">ورود به پنل مدیریت</h1>
            <p class="text-secondary mb-4">سامانه هوشمندی اطلاعات بازار</p>
            @if($errors->any())
                <div class="alert alert-danger">ایمیل یا رمز عبور صحیح نیست.</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">ایمیل</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">رمز عبور</label>
                    <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                    <label class="form-check-label" for="remember">مرا به خاطر بسپار</label>
                </div>
                <button class="btn btn-primary w-100">ورود</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
