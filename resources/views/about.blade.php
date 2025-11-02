@extends('layouts.app')

@section('title', 'Tentang Kami - Sinar Jaya Teknik')

@section('content')
<section id="about" class="py-5 bg-light position-relative">
  <div class="container">
    <!-- Header Section -->
    <div class="text-center mb-5">
      <small class="text-muted">TENTANG KAMI</small>
      <h2 class="fw-bold">Sinar Jaya AC</h2>
      <p class="text-muted">Hubungi kami untuk mendapatkan informasi lebih lanjut.</p>
      <a href="{{ route('contact') }}" class="btn btn-success btn-lg mt-3">Call Us: 0812-1925-9891</a>
    </div>

    <!-- Main Content Row -->
    <div class="row align-items-center g-5">
      <!-- Text Column -->
      <div class="col-lg-6 fade-up">
        <h3 class="fw-bold mb-3">Sebuah Pilihan Tepat Untuk Pendinginan Ruangan Anda</h3>
        <p>Sinar Jaya AC adalah penyedia layanan profesional di bidang servis AC dan cold storage. Kami melayani berbagai kebutuhan pendinginan, mulai dari rumah tangga, perkantoran, hingga skala industri. Dengan tim teknisi berpengalaman dan peralatan lengkap, kami berkomitmen memberikan hasil kerja yang rapi, cepat, dan memuaskan.</p>
        
        <!-- Icon Labels / Wilayah Layanan -->
        <div class="mt-4">
          <h5 class="fw-bold mb-2">Wilayah Layanan Sinar Jaya AC</h5>
          <ul class="list-unstyled text-muted">
            <li><i class="fas fa-map-marker-alt text-success me-2"></i>Jakarta Selatan</li>
            <li><i class="fas fa-map-marker-alt text-success me-2"></i>Jakarta Pusat</li>
            <li><i class="fas fa-map-marker-alt text-success me-2"></i>Jakarta Utara</li>
            <li><i class="fas fa-map-marker-alt text-success me-2"></i>Jakarta Timur</li>
            <li><i class="fas fa-map-marker-alt text-success me-2"></i>Jakarta Barat</li>
          </ul>
        </div>

        <!-- Konsultasi -->
        <div class="mt-3">
          <p class="fw-bold text-success"><i class="fas fa-phone me-2"></i>Konsultasi dan Survey Gratis: 0812-1925-9891</p>
        </div>
      </div>

      <!-- Image Column -->
      <div class="col-lg-6 position-relative fade-up">
        <img src="{{ asset('images/about-ac.png') }}" alt="Tentang Kami" class="img-fluid rounded shadow">
        
        <!-- Award Box -->
        <div class="award-box d-flex align-items-center gap-2 position-absolute bottom-0 end-0 p-3 bg-white rounded shadow">
          <i class="fas fa-award fa-2x text-success"></i>
          <div>
            <h6 class="mb-0 fw-bold">Pemenang Penghargaan</h6>
            <small class="text-muted">Diakui atas keunggulan layanan kami</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistics / Experience -->
    <div class="row text-center mt-5">
      <div class="col-md-4 mb-3">
        <h3 class="fw-bold">15</h3>
        <p class="text-muted">Tahun Pengalaman</p>
      </div>
      <div class="col-md-4 mb-3">
        <h3 class="fw-bold">850</h3>
        <p class="text-muted">Proyek Selesai</p>
      </div>
      <div class="col-md-4 mb-3">
        <h3 class="fw-bold">240</h3>
        <p class="text-muted">Klien Puas</p>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center mt-4">
      <a href="{{ route('contact') }}" class="btn btn-success btn-lg">Hubungi Tim Kami</a>
    </div>
  </div>
</section>

<!-- Optional CSS tambahan -->
@push('styles')
<style>
#about img { 
  max-width: 100%; 
  height: auto; 
  display: block; 
  margin: 0 auto; 
  border-radius: 20px; 
  box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
  transition: transform 0.5s ease; 
}
#about img:hover { transform: scale(1.05) rotateY(3deg); }

.award-box { 
  max-width: 300px; 
  animation: floaty 3s ease-in-out infinite; 
}
@keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }

@media (max-width: 768px){
  #about .row { flex-direction: column-reverse; text-align: center; }
  #about .award-box { position: relative; margin: 20px auto 0; }
}
</style>
@endpush
@endsection
