<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMP YPK Kotaraja</title>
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
        .btn-login { background: var(--primary-gradient); border: none; border-radius: 16px; padding: 1rem 2.5rem; font-weight: 600; font-size: 1.1rem; transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(102,126,234,0.4); }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 15px 40px rgba(102,126,234,0.5); }
        .link-register { color: #a78bfa; font-weight: 600; transition: color 0.3s; }
        .link-register:hover { color: #c084fc; text-decoration: underline; }
        .floating-shapes { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: -1; overflow: hidden; }
        .shape { position: absolute; border-radius: 50%; background: rgba(255,255,255,0.05); animation: float 20s infinite linear; }
        .shape:nth-child(1) { width: 80px; height: 80px; top: 10%; left: 10%; animation-delay: 0s; animation-duration: 25s; }
        .shape:nth-child(2) { width: 120px; height: 120px; top: 60%; right: 10%; animation-delay: -10s; animation-duration: 30s; }
        .shape:nth-child(3) { width: 60px; height: 60px; bottom: 20%; left: 20%; animation-delay: -5s; animation-duration: 22s; }
        @keyframes float { 0% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(180deg); } 100% { transform: translateY(0px) rotate(360deg); } }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <div class="auth-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-4 col-lg-5 col-md-7">
                    <div class="auth-card p-4 p-lg-5">
                        <div class="logo-section">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNznjmULrRlqmzahKBSHxdZMFWOSSwjTiFbQ&s" alt="Logo" class="logo mb-3">
                            <h1 class="title">SMP YPK Kotaraja</h1>
                            <p class="subtitle opacity-75 mb-0">Silahkan login untuk melanjutkan</p>
                        </div>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if(session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif
                        <form method="POST" action="/login">
                            @csrf
                            <div class="form-floating mb-4">
                                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                                <label for="email">Email</label>
                            </div>
                            <div class="form-floating mb-4">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password">Password</label>
                            </div>
                            <div class="d-flex justify-content-end mb-4">
                                <a href="#" class="small text-white-50">Lupa Password?</a>
                            </div>
                            <button type="submit" class="btn-login w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
                            </button>
                            <div class="text-center">
                                <p class="mb-0 opacity-75">Belum punya akun? <a href="/register" class="link-register">Daftar sekarang</a></p>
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
