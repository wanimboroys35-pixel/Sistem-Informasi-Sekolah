<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SMP YPK Kotaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass-bg: rgba(255,255,255,0.1);
            --glass-border: rgba(255,255,255,0.2);
            --shadow-lg: 0 25px 50px -12px rgba(0,0,0,0.25);
        }
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #0f0f23 0%, #1a0033 50%, #2d1b69 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .stars { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: -1; }
        .stars::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(2px 2px at 20px 30px, #eee, transparent), radial-gradient(2px 2px at 40px 70px, #fff, transparent), radial-gradient(1px 1px at 90px 40px, #fff, transparent), radial-gradient(1px 1px at 130px 80px, #ddd, transparent); background-size: 100px 100px, 50px 50px, 100px 100px, 200px 200px; animation: twinkling 3s infinite linear; }
        @keyframes twinkling { 0%, 100% { opacity: 0.8; } 50% { opacity: 1; } }
        .auth-container { min-height: 100vh; display: flex; align-items: center; }
        .auth-card { backdrop-filter: blur(20px); background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 24px; box-shadow: var(--shadow-lg); animation: floatIn 1s ease-out; position: relative; overflow: hidden; }
        @keyframes floatIn { from { transform: translateY(30px) scale(0.95); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
        .auth-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: var(--primary-gradient); }
        .logo-section { text-align: center; padding-bottom: 2rem; border-bottom: 1px solid var(--glass-border); }
        .logo { width: 80px; height: 80px; border-radius: 20px; object-fit: cover; box-shadow: 0 10px 30px rgba(255,255,255,0.1); }
        .title { color: white; font-weight: 800; font-size: 2.5rem; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; }
        .subtitle { color: rgba(255,255,255,0.8); font-weight: 500; font-size: 1.1rem; }
        .form-floating { position: relative; }
        .form-floating > .form-control { border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border-radius: 16px; padding: 1.2rem 1rem 0.5rem; color: white; height: calc(3.5rem + 2px); }
        .form-floating > .form-control:focus { border-color: rgba(255,255,255,0.5); box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25); background: rgba(255,255,255,0.1); }
        .form-floating > .form-control::placeholder { color: rgba(255,255,255,0.6); }
        .form-floating > label { color: rgba(255,255,255,0.7); padding: 1.2rem 1rem 0.5rem; font-weight: 500; }
        .btn-register { background: var(--primary-gradient); border: none; border-radius: 16px; padding: 1rem 2.5rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(102,126,234,0.4); }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 15px 40px rgba(102,126,234,0.5); }
        .link-login { color: #a78bfa; font-weight: 600; transition: color 0.3s; }
        .link-login:hover { color: #c084fc; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="stars"></div>
    <div class="auth-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5 col-lg-6 col-md-8">
                    <div class="auth-card p-5">
                        <div class="logo-section">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNznjmULrRlqmzahKBSHxdZMFWOSSwjTiFbQ&s" alt="Logo" class="logo mb-4">
                            <h1 class="title">Daftar Akun</h1>
                            <p class="subtitle opacity-75 mb-0">Buat akun siswa untuk PPDB</p>
                        </div>
                        @if ($errors->any())
                            <div class="alert alert-danger shadow-sm p-3 mb-4 rounded-2">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success shadow-sm p-3 mb-4 rounded-2">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('register.submit') }}">
                            @csrf
                            <div class="form-floating mb-4">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                                <label for="name">Nama Lengkap</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                                <label for="email">Email</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password">Password</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" required>
                                <label for="password_confirmation">Konfirmasi Password</label>
                            </div>
                            <button type="submit" class="btn-register w-100 mb-4">
                                <i class="fas fa-user-plus me-2"></i>Buat Akun Baru
                            </button>
                            <div class="text-center">
                                <p class="mb-0 opacity-75">Sudah punya akun? <a href="/login" class="link-login">Masuk sekarang</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
