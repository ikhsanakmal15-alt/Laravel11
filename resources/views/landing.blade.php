  <!DOCTYPE html>
  <html lang="id">
  <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sinar Jaya Teknik - Service AC Terdekat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  :root {
    --primary-dark: #212529;
    --accent-green: #25D366;
  }

  /* ===== Animasi Global ===== */
  .fade-up { opacity: 0; transform: translateY(40px); transition: all 0.8s ease-out; }
  .fade-up.show { opacity: 1; transform: translateY(0); }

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

  /* ===== Hero Section ===== */
  .hero {
    position: relative;
    background: linear-gradient(120deg, #ffffff 0%, #f8f9fa 100%);
    padding: 130px 0 100px;
    overflow: hidden;
  }
  .hero img {
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    transform: perspective(1000px) rotateY(0deg);
    transition: transform 0.6s ease;
  }
  .hero img:hover {
    transform: perspective(1000px) rotateY(8deg) scale(1.05);
  }
  .hero h1 {
    font-size: 2.8rem;
    background: linear-gradient(90deg, #000, #666);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* ===== Stats ===== */
  .hero-stats {
    display: flex;
    justify-content: space-around;
    margin-top: 30px;
  }
  .hero-stats div {
    text-align: center;
    transition: transform 0.3s;
  }
  .hero-stats div:hover { transform: translateY(-6px); }

  /* ===== Cards ===== */
  .card {
    border: none;
    transition: all 0.4s ease;
    border-radius: 18px;
  }
  .card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  }
  .card img { border-top-left-radius: 18px; border-top-right-radius: 18px; }

  /* ===== About Section ===== */
  #about {
    background: linear-gradient(180deg, #f8f9fa, #fff);
  }
  #about img {
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    transform: perspective(1000px) rotateY(-8deg);
    transition: transform 0.6s ease;
  }
  #about img:hover { transform: perspective(1000px) rotateY(0deg) scale(1.05); }
  #about .award-box {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: white;
    border-radius: 15px;
    padding: 12px 15px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    animation: floaty 3s ease-in-out infinite;
  }
  @keyframes floaty {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
  }

  /* ===== Contact Section ===== */
  #contact .card {
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  }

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

  /* ===== Responsive ===== */
  @media (max-width: 768px) {
    .hero { text-align: center; padding-top: 110px; }
    .hero-stats { flex-direction: column; gap: 20px; }
    .navbar-brand img { height: 40px; }
  }
  </style>
  </head>
  <body>

  <!-- ===== Navbar ===== -->
  <nav id="navbar" class="navbar navbar-expand-lg navbar-light fixed-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">
        <img src="{{ asset('images/LOGO.PNG') }}" alt="Logo"> Sinar Jaya Teknik
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('service') }}">Layanan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
        </ul>
        <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
          <a href="{{ route('login') }}" class="btn btn-outline-dark me-2">Login</a>
          <a href="{{ route('register') }}" class="btn btn-dark">Register</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Spacer -->
  <div style="height: 80px;"></div>

  <!-- ===== Hero Section ===== -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 fade-up">
          <h1 class="fw-bold mb-3">Jasa Service AC Terpercaya</h1>
          <p class="text-muted">Kami memberikan layanan terbaik untuk AC, kulkas, dan mesin cuci Anda, cepat, rapi, dan bergaransi.</p>
          <div class="mt-4">
            <a href="#contact" class="btn btn-dark me-2">Hubungi Sekarang</a>
            <a href="#services" class="btn btn-outline-dark"><i class="fas fa-play"></i> Lihat Layanan</a>
          </div>
          <div class="hero-stats mt-5">
            <div><h3>100+</h3><p>Proyek Berhasil</p></div>
            <div><h3>98%</h3><p>Kepuasan Klien</p></div>
            <div><h3>10+</h3><p>Tahun Pengalaman</p></div>
          </div>
        </div>
        <div class="col-lg-6 fade-up">
          <img src="{{ asset('images/hero.png') }}" alt="Hero" class="img-fluid">
        </div>
      </div>
    </div>
  </section>

  <!-- ===== About Section ===== -->
  <section id="about" class="py-5 position-relative">
    <div class="container">
      <div class="text-center mb-5 fade-up">
        <small class="text-muted">TENTANG</small>
        <h2 class="fw-bold">Tentang Sinar Jaya Teknik</h2>
        <p class="text-muted">Ahli service dan perawatan pendingin ruangan dengan pengalaman lebih dari 10 tahun.</p>
      </div>
      <div class="row align-items-center g-4 fade-up">
        <div class="col-lg-6">
          <h3 class="fw-bold mb-3">Solusi Tepat untuk Kenyamanan Rumah Anda</h3>
          <p>Kami memiliki tim teknisi bersertifikat dan berpengalaman dalam menangani berbagai masalah AC dan pendingin.</p>
          <a href="#contact" class="btn btn-success mt-3">Hubungi Tim Kami</a>
        </div>
        <div class="col-lg-6 position-relative">
          <img src="{{ asset('images/about-ac.png') }}" class="img-fluid" alt="About">
          <div class="award-box">
            <i class="fas fa-award text-success me-2"></i> <strong>Pemenang Layanan Terbaik</strong>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <small class="text-muted">LAYANAN</small>
        <h2 class="fw-bold">Layanan & Produk Kami</h2>
        <p class="text-muted">Kami menyediakan service AC, kulkas, mesin cuci, dan cold storage dengan kualitas terbaik.</p>
      </div>
      <div class="row g-4">
        <!-- Card AC -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm text-center">
            <img src="{{ asset('images/service-ac.png') }}" class="card-img-top img-fluid" alt="Service AC">
            <div class="card-body">
              <h5 class="card-title fw-bold">Service AC</h5>
              <p class="card-text">Layanan cepat dan profesional untuk semua merk AC.</p>
              <ul class="list-unstyled text-start mt-3">
                <li><i class="fas fa-check text-success me-2"></i>Cuci/Service AC</li>
                <li><i class="fas fa-check text-success me-2"></i>Bongkar Pasang AC</li>
                <li><i class="fas fa-check text-success me-2"></i>Tukar Tambah AC</li>
                <li><i class="fas fa-check text-success me-2"></i>Isi Freon</li>
              </ul>
            </div>
            <div class="card-footer bg-white">
              <a href="https://wa.me/6285242008058" target="_blank" class="btn btn-success w-100">
                <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
              </a>
            </div>
          </div>
        </div>
        <!-- Card Kulkas -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm text-center">
            <img src="{{ asset('images/service-kulkas.png') }}" class="card-img-top img-fluid" alt="Service Kulkas">
            <div class="card-body">
              <h5 class="card-title fw-bold">Service Kulkas</h5>
              <p class="card-text">Perbaikan cepat dan profesional untuk semua jenis kulkas.</p>
              <ul class="list-unstyled text-start mt-3">
                <li><i class="fas fa-check text-success me-2"></i>Undercounter Chiller/Freezer</li>
                <li><i class="fas fa-check text-success me-2"></i>Upright Freezer/Chiller</li>
                <li><i class="fas fa-check text-success me-2"></i>Ganti Kompresor</li>
                <li><i class="fas fa-check text-success me-2"></i>Service Kulkas</li>
              </ul>
            </div>
            <div class="card-footer bg-white">
              <a href="https://wa.me/6285242008058" target="_blank" class="btn btn-success w-100">
                <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
              </a>
            </div>
          </div>
        </div>
        <!-- Card Mesin Cuci -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm text-center">
            <img src="{{ asset('images/service-mesin-cuci.png') }}" class="card-img-top img-fluid" alt="Service Mesin Cuci">
            <div class="card-body">
              <h5 class="card-title fw-bold">Service Mesin Cuci</h5>
              <p class="card-text">Perbaikan dan instalasi pipa cepat dan profesional.</p>
              <ul class="list-unstyled text-start mt-3">
                <li><i class="fas fa-check text-success me-2"></i>Service Mesin Cuci</li>
                <li><i class="fas fa-check text-success me-2"></i>Service Water Heater</li>
                <li><i class="fas fa-check text-success me-2"></i>Pipa Instalasi</li>
                <li><i class="fas fa-check text-success me-2"></i>Perbaikan Modul</li>
                <li><i class="fas fa-check text-success me-2"></i>Kontrol Cold Storage</li>
              </ul>
            </div>
            <div class="card-footer bg-white">
              <a href="https://wa.me/6285242008058" target="_blank" class="btn btn-success w-100">
                <i class="fab fa-whatsapp me-2"></i>Hubungi Kami
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-5 bg-light text-dark">
    <div class="container">
      <div class="text-center mb-5">
        <small class="text-muted">KONTAK</small>
        <h2 class="fw-bold">Hubungi Kami</h2>
        <p class="text-muted">Silakan kirim pesan untuk pertanyaan, konsultasi, atau permintaan layanan.</p>
      </div>
      <div class="row g-4">
        <!-- Info -->
        <div class="col-md-5">
          <h3 class="fw-bold mb-3">Informasi Kontak</h3>
          <p>Kami siap menjawab pertanyaan Anda dan membantu kebutuhan layanan AC, kulkas, dan mesin cuci.</p>
          <ul class="list-unstyled text-muted mt-4">
            <li class="mb-2"><i class="fas fa-envelope me-2"></i>contact@sinarjayateknik.com</li>
            <li class="mb-2"><i class="fas fa-phone me-2"></i>+62 852-4200-8058</li>
            <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Haji Nawi II No 12 A, Cilandak, Jakarta Selatan</li>
          </ul>
          <div class="mt-3 d-flex gap-3">
            <a href="#" class="text-dark fs-5"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-dark fs-5"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-dark fs-5"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-dark fs-5"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <!-- Form -->
        <div class="col-md-7">
          <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold mb-4">Kirim Pesan</h3>
            <form id="contactForm">
              <div class="row mb-3">
                <div class="col-md-6"><input type="text" name="fullName" class="form-control" placeholder="Nama Lengkap" required></div>
                <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
              </div>
              <div class="mb-3"><input type="text" name="subject" class="form-control" placeholder="Subjek" required></div>
              <div class="mb-3"><textarea name="message" rows="5" class="form-control" placeholder="Pesan" required></textarea></div>
              <button type="submit" class="btn btn-dark w-100">Kirim Pesan →</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-light pt-5 pb-4 text-center">
    <div class="container">
      <div class="jam-kerja">
        <p class="mb-1 fw-bold">Servis AC dan Cold Storage Unggulan dan Terpercaya</p>
        <p class="mb-0">Sen - Jum: 08.00 - 22.00 WIB | Sab - Min: 09.00 - 21.00 WIB</p>
      </div>
      <div class="row">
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
            <li><a href="#" class="text-light">Beranda</a></li>
            <li><a href="#about" class="text-light">Tentang Kami</a></li>
            <li><a href="#services" class="text-light">Layanan</a></li>
            <li><a href="#contact" class="text-light">Kontak</a></li>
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
      <div class="text-center mt-3 small text-muted">&copy; 2025 Sinar Jaya Teknik — All Rights Reserved</div>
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
  // Navbar Scroll
  window.addEventListener("scroll", () => {
    document.getElementById("navbar").classList.toggle("scrolled", window.scrollY > 20);
  });

  // Animasi Scroll Fade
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
