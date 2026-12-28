<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-card">
            <p class="eyebrow">Admin Website Desa</p>
            <h1>Masuk Dashboard</h1>
            <p class="login-lead">Silakan login untuk mengelola konten website Desa Pesing.</p>

            @if ($errors->any())
                <div class="alert error-alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <label>
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                </label>
                <label>
                    <span>Sandi</span>
                    <input type="password" name="password" required>
                </label>
                <button type="submit">Login Admin</button>
            </form>
            <a class="login-back" href="{{ route('home') }}">Kembali ke website</a>
        </section>
    </main>
</body>
</html>
