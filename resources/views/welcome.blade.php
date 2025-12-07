<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SMP Negeri 1 Pirime - Landing Page</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
html, body { margin:0; padding:0; font-family:'Segoe UI',sans-serif; scroll-behavior: smooth; overflow-x:hidden; }

/* Navbar */
.navbar { transition: background 0.3s, backdrop-filter 0.3s; }
.navbar.scrolled { background: rgba(0,0,0,0.85) !important; backdrop-filter: blur(6px); }
.navbar-brand img { height:45px; margin-right:10px; }
.navbar-nav .nav-link { color:white !important; font-weight:500; transition: color 0.3s; }
.navbar-nav .nav-link:hover { color:#ff6a00 !important; }

/* Welcome Section */
#welcome {
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
    position: relative;
    overflow: hidden;
}
#welcome::before { content:''; position:absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6); z-index:0; }

/* Parallax layers */
#welcome .layer { position:absolute; width:100%; height:100%; background-size:cover; background-position:center; }
#welcome .layer.bg1 { background-image:url('{{ asset("images/bg.jpg") }}'); z-index: -2; }
#welcome .layer.bg2 { background-image:url('{{ asset("images/bg2.jpg") }}'); z-index: -1; opacity:0.4; }

.welcome-box {
    position: relative; z-index:1;
    background: rgba(0,0,0,0.5);
    padding:60px 40px; border-radius:20px;
    box-shadow:0 0 60px rgba(0,0,0,0.5); max-width:550px; width:90%;
}
.welcome-box h1 { font-size:3rem; margin-bottom:20px; font-weight:700; }
.welcome-box p { font-size:1.3rem; margin-bottom:30px; }
.btn-gradient {
    background: linear-gradient(45deg,#ff6a00,#2575fc,#6a11cb);
    color:white; border:none; font-weight:bold; width:160px; margin:8px; padding:12px 0;
    border-radius:14px; transition: transform 0.3s, box-shadow 0.3s;
}
.btn-gradient:hover { transform: scale(1.1); box-shadow:0 10px 25px rgba(0,0,0,0.6); }

/* Section */
section {
    padding:80px 0; color: #fff; text-align: center;
    position: relative; z-index:1; background-attachment: fixed;
    background-position: center; background-size: cover; overflow: hidden;
}
section::before { content:''; position:absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); z-index:-1; }
section h2 { font-size:2.4rem; margin-bottom:40px; text-shadow:2px 2px 6px rgba(0,0,0,0.7); font-weight:700; }
section p { max-width:800px; margin:auto 0 40px; text-shadow:1px 1px 5px rgba(0,0,0,0.5); }

/* Card */
.card { background: rgba(0,0,0,0.65); border:none; color:#fff; transition: transform 0.4s, box-shadow 0.4s; }
.card img { border-radius:12px; }
.card:hover { transform: scale(1.08); box-shadow:0 15px 35px rgba(0,0,0,0.6); }

/* Footer */
footer { background: rgba(0,0,0,0.85); backdrop-filter: blur(5px); color:#ccc; text-align:center; padding:25px 0; }
footer a { color:#ff6a00; margin:0 10px; transition: transform 0.3s; }
footer a:hover { transform: scale(1.2); }

/* Fade-Up Animation */
.fade-up { opacity:0; transform:translateY(25px); transition: all 0.8s ease-out; }
.fade-up.visible { opacity:1; transform:translateY(0); }

/* Back to Top */
#backToTop {
    position: fixed; bottom:30px; right:30px;
    background: #ff6a00; color:white; border:none;
    padding:12px 16px; border-radius:50%; font-size:18px;
    box-shadow:0 5px 15px rgba(0,0,0,0.4);
    cursor:pointer; display:none; z-index:9999;
    transition: transform 0.3s, opacity 0.3s;
}
#backToTop:hover { transform: scale(1.2); }

/* Mobile */
@media (max-width:480px){
    .welcome-box { padding:40px 25px; }
    .welcome-box h1 { font-size:2rem; }
    .btn-gradient { width:140px; font-size:0.95rem; }
    section h2 { font-size:1.8rem; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#welcome">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo Sekolah"><span>SMP Negeri 1 Pirime</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="#welcome">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
            <li class="nav-item"><a class="nav-link" href="#guru">Guru & Fasilitas</a></li>
            <li class="nav-item"><a class="nav-link" href="#prestasi">Prestasi</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
        </ul>
    </div>
</div>
</nav>

<!-- Welcome Section -->
<section id="welcome">
    <div class="layer bg1"></div>
    <div class="layer bg2"></div>
    <div class="welcome-box">
        <h1>Selamat Datang</h1>
        <p>SMP Negeri 1 Pirime<br>Sistem Informasi Sekolah</p>
        <a href="{{ route('login') }}" class="btn btn-gradient"><i class="fa fa-sign-in-alt"></i> Login</a>
        <a href="{{ route('register') }}" class="btn btn-gradient"><i class="fa fa-user-plus"></i> Register</a>
    </div>
</section>

<!-- Profil Sekolah -->
<section id="profil" class="fade-up" style="background-image:url('{{ asset("images/school-building.jpg") }}');">
<div class="container">
<h2>Profil Sekolah</h2>
<p>Mengedepankan pendidikan berkualitas dan karakter siswa unggul, kreatif, dan berprestasi.</p>
<div class="row align-items-center mt-4">
    <div class="col-md-6 mb-4"><img src="{{ asset('images/pirime.jpg') }}" class="img-fluid rounded shadow" alt="Sekolah"></div>
    <div class="col-md-6 mb-4 text-start">
        <h5>Visi</h5>
        <p>Menjadi sekolah unggul dalam prestasi akademik dan non-akademik.</p>
        <h5>Misi</h5>
        <p>Mendidik siswa berkarakter, kreatif, disiplin, dan berprestasi.</p>
    </div>
</div>
</div>
</section>

<!-- Guru & Fasilitas -->
<section id="guru" class="fade-up" style="background-image:url('{{ asset("images/bg-guru.jpg") }}');">
<div class="container">
<h2>Guru & Fasilitas</h2>
<div class="row">
    <div class="col-md-4 mb-4"><div class="card p-3 shadow"><img src="{{ asset('images/guru1.jpg') }}" class="img-fluid" alt="Guru 1"><h5 class="mt-2">Bapak A</h5></div></div>
    <div class="col-md-4 mb-4"><div class="card p-3 shadow"><img src="{{ asset('images/guru2.jpg') }}" class="img-fluid" alt="Guru 2"><h5 class="mt-2">Ibu B</h5></div></div>
    <div class="col-md-4 mb-4"><div class="card p-3 shadow"><img src="{{ asset('images/library.jpg') }}" class="img-fluid" alt="Perpustakaan"><h5 class="mt-2">Perpustakaan</h5></div></div>
</div>
</div>
</section>

<!-- Prestasi Siswa -->
<section id="prestasi" class="fade-up" style="background-image:url('{{ asset("images/bg-prestasi.jpg") }}');">
<div class="container">
<h2>Prestasi Siswa</h2>
<div class="row">
    <div class="col-md-4 mb-4"><div class="card p-3 shadow"><img src="{{ asset('images/prestasi1.jpg') }}" class="img-fluid" alt="Prestasi 1"><h5 class="mt-2">Juara Matematika</h5></div></div>
    <div class="col-md-4 mb-4"><div class="card p-3 shadow"><img src="{{ asset('images/prestasi2.jpg') }}" class="img-fluid" alt="Prestasi 2"><h5 class="mt-2">Juara OSN</h5></div></div>
    <div class="col-md-4 mb-4"><div class="card p-3 shadow"><img src="{{ asset('images/prestasi3.jpg') }}" class="img-fluid" alt="Prestasi 3"><h5 class="mt-2">Juara Futsal</h5></div></div>
</div>
</div>
</section>

<!-- Back to Top Button -->
<button id="backToTop"><i class="fa fa-arrow-up"></i></button>

<!-- Footer -->
<footer>
&copy; {{ date('Y') }} SMP Negeri 1 Pirime. All Rights Reserved. | Kontak: 08123456789
<br>
<a href="#"><i class="fab fa-facebook-f"></i></a>
<a href="#"><i class="fab fa-instagram"></i></a>
<a href="#"><i class="fab fa-twitter"></i></a>
<a href="#"><i class="fab fa-youtube"></i></a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar blur saat scroll
window.addEventListener('scroll', () => {
    document.querySelector('.navbar').classList.toggle('scrolled', window.scrollY > 50);
    document.getElementById('backToTop').style.display = window.scrollY > 300 ? 'block' : 'none';
});

// Back to Top scroll
document.getElementById('backToTop').addEventListener('click', ()=>{ window.scrollTo({top:0, behavior:'smooth'}); });

// Fade-up animation
const fadeEls = document.querySelectorAll('.fade-up');
window.addEventListener('scroll', ()=>{
    fadeEls.forEach(el=>{
        const rect = el.getBoundingClientRect();
        if(rect.top < window.innerHeight - 100){el.classList.add('visible');}
    });
});

// Smooth scroll navbar
document.querySelectorAll('.nav-link[href^="#"]').forEach(link => {
    link.addEventListener('click', function(e){
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if(target){ target.scrollIntoView({behavior:'smooth'}); }
    });
});

// Parallax layer movement
window.addEventListener('scroll', ()=>{
    const scrolled = window.scrollY;
    document.querySelector('.layer.bg1').style.transform = `translateY(${scrolled * 0.2}px)`;
    document.querySelector('.layer.bg2').style.transform = `translateY(${scrolled * 0.5}px)`;
});
</script>
</body>
</html>
