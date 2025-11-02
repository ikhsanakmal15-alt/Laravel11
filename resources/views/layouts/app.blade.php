<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Sinar Jaya Teknik')</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
  :root {
    --primary-dark: #212529;
    --accent-green: #25D366;
  }

  /* ===== Navbar ===== */
  .navbar {
    transition: all 0.4s ease;
    backdrop-filter: blur(12px);
    background: rgba(255, 255, 255, 0.7);
  }
  .navbar.scrolled {
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    background: rgba(255, 255, 255, 0.95);
  }
  .navbar-brand img {
    height: 45px;
    filter: drop-shadow(2px 2px 4px rgba(0,0,0,0.2));
  }
  .navbar-light .nav-link {
    font-weight: 500;
    color: #000;
    position: relative;
  }
  .navbar-light .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background: var(--primary-dark);
    left: 0;
    bottom: 0;
    transition: width 0.3s;
  }
  .navbar-light .nav-link:hover::after { width: 100%; }

  /* ===== Footer ===== */
  footer {
    background: #111;
    color: #ccc;
    font-size: 0.95rem;
  }
  footer .jam-kerja {
    background: #1c1c1c;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
  }
  footer h6 { color: #fff; }
  footer a:hover { color: var(--accent-green); text-decoration: underline; }

  /* ===== WhatsApp Floating Button ===== */
  #whatsappButton {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: var(--accent-green);
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 2rem;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    cursor: pointer;
    z-index: 1000;
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.08); }
    100% { transform: scale(1); }
  }
  #whatsappPopup {
    position: fixed;
    bottom: 110px;
    right: 30px;
    width: 320px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 1000;
  }

  /* ===== Animasi Fade-Up ===== */
  .fade-up {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s ease-out;
  }
  .fade-up.show {
    opacity: 1;
    transform: translateY(0);
  }

  @media (max-width: 768px) {
    .navbar-brand img { height: 40px; }
  }
  </style>
</head>

<body>
  <!-- ===== Navbar ===== -->
  <nav id="navbar" class="navbar navbar-expand-lg navbar-light fixed-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ url('/') }}">
        <img src="{{ asset('images/LOGO.PNG') }}" alt="Logo"> Sinar Jaya Teknik
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('service') }}">Layanan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
        </ul>
        <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
          @guest
          <a href="{{ route('login') }}" class="btn btn-outline-dark me-2">Login</a>
          <a href="{{ route('register') }}" class="btn btn-dark">Register</a>
          @else
          @endguest
        </div>
      </div>
    </div>
  </nav>

  <!-- Spacer untuk navbar fixed -->
  <div style="height: 90px;"></div>

  <!-- ===== Konten Halaman ===== -->
  <main class="page-content fade-container">
    @yield('content')
  </main>

  <!-- ===== Footer ===== -->
  <footer class="bg-dark text-light pt-5 pb-4 text-center">
    <div class="container">
      <div class="jam-kerja fade-up">
        <p class="mb-1 fw-bold">Servis AC dan Cold Storage Unggulan dan Terpercaya</p>
        <p class="mb-0">Sen - Jum: 08.00 - 22.00 WIB | Sab - Min: 09.00 - 21.00 WIB</p>
      </div>
      <div class="row fade-up">
        <div class="col-md-3 mb-3">
          <h6 class="text-white fw-bold">Sinar Jaya Teknik</h6>
          <ul class="list-unstyled small">
            <li><a href="#" class="text-light d-flex align-items-center"><i class="fab fa-facebook-f me-2"></i>Facebook</a></li>
            <li><a href="#" class="text-light d-flex align-items-center"><i class="fab fa-twitter me-2"></i>Twitter</a></li>
            <li><a href="#" class="text-light d-flex align-items-center"><i class="fab fa-instagram me-2"></i>Instagram</a></li>
            <li><a href="#" class="text-light d-flex align-items-center"><i class="fab fa-youtube me-2"></i>YouTube</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-3">
          <h6 class="text-white fw-bold">Menu</h6>
          <ul class="list-unstyled small">
            <li><a href="{{ url('/') }}" class="text-light">Beranda</a></li>
            <li><a href="{{ route('about') }}" class="text-light">Tentang Kami</a></li>
            <li><a href="{{ route('service') }}" class="text-light">Layanan</a></li>
            <li><a href="{{ route('contact') }}" class="text-light">Kontak</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-3">
          <h6 class="text-white fw-bold">Layanan Kami</h6>
          <ul class="list-unstyled small">
            <li>Service AC</li>
            <li>Penjualan AC</li>
            <li>Instalasi AC</li>
            <li>Service Kulkas</li>
          </ul>
        </div>
        <div class="col-md-3 mb-3">
          <h6 class="text-white fw-bold">Kontak Kami</h6>
          <p class="small mb-1">📍 Jl. Haji Nawi II No 12 A, Cilandak, Jakarta Selatan</p>
          <p class="small mb-1">📞 +62 852-4200-8058</p>
          <p class="small mb-0">✉️ contact@sinarjayateknik.com</p>
        </div>
      </div>
      <div class="text-center mt-3 small text-muted fade-up">&copy; 2025 Sinar Jaya Teknik — All Rights Reserved</div>
    </div>
  </footer>

  <!-- ===== WhatsApp ===== -->
  <div id="whatsappButton"><i class="fab fa-whatsapp"></i></div>
  <div id="whatsappPopup">
    <header class="bg-success text-white p-2">Chat dengan Kami</header>
    <textarea id="popupMessage" class="p-2" placeholder="Tulis pesan Anda..."></textarea>
    <button id="sendPopupWA" class="btn btn-success rounded-0">Kirim</button>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Navbar Scroll Effect
  window.addEventListener("scroll", () => {
    document.getElementById("navbar").classList.toggle("scrolled", window.scrollY > 20);
  });

  // ==== Fade-up Animasi Otomatis untuk Semua Elemen Halaman ====
  function initFadeUp() {
    document.querySelectorAll("main *:not(script):not(style)").forEach(el => {
      el.classList.add("fade-up");
    });
  }
  initFadeUp();

  const fadeElems = document.querySelectorAll(".fade-up");
  window.addEventListener("scroll", () => {
    fadeElems.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) el.classList.add("show");
    });
  });

  // WhatsApp Popup
  const waBtn = document.getElementById("whatsappButton");
  const waPopup = document.getElementById("whatsappPopup");
  waBtn.addEventListener("click", () => {
    waPopup.style.display = waPopup.style.display === "flex" ? "none" : "flex";
  });
  document.getElementById("sendPopupWA").addEventListener("click", () => {
    const msg = document.getElementById("popupMessage").value.trim();
    if (!msg) return alert("Tulis pesan Anda!");
    window.open(`https://wa.me/6285242008058?text=${encodeURIComponent(msg)}`, "_blank");
    document.getElementById("popupMessage").value = "";
    waPopup.style.display = "none";
  });
  </script>
</body>
</html>
