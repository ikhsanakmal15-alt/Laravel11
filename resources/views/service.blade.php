@extends('layouts.app')

@section('title', 'Service - Sinar Jaya Teknik')

@section('content')
<section id="services" class="py-5 bg-light">
  <div class="container">
    <!-- Header Section -->
    <div class="text-center mb-5">
      <small class="text-muted">DESKRIPSI LAYANAN KAMI</small>
      <h2 class="fw-bold">Jangan Biarkan Panas Mengganggu Hari Anda</h2>
      <p class="text-muted">Dapatkan AC Anda dalam kondisi optimal dengan Jasa Service AC Murah & Bergaransi dari Sinar Jaya Servis!</p>
    </div>

    <!-- Services Cards Row -->
    <div class="row g-4">
      <!-- Cuci AC Card -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card service-card shadow-sm h-100 text-center">
          <img src="{{ asset('images/service-ac.png') }}" class="card-img-top img-fluid" alt="Cuci AC">
          <div class="card-body text-start">
            <h5 class="card-title fw-bold">Cuci AC 0,5 - 1 PK</h5>
            <h6 class="text-success fw-bold">Rp 75.000</h6>
            <p class="card-text">Layanan yang dikerjakan oleh teknisi:</p>
            <ul class="list-unstyled ps-3">
              <li>• Pembersihan Indoor</li>
              <li>• Pembersihan Outdoor</li>
              <li>• Pembersihan Filter Udara</li>
              <li>• Pembersihan Drainase AC</li>
              <li>• Pembersihan Cassing/Body</li>
              <li>• Pembersihan Blower Indoor & Outdoor</li>
              <li>• Pembersihan Sisa Pekerjaan</li>
            </ul>
          </div>
          <div class="card-footer bg-white">
            <a href="https://wa.me/6285242008058" target="_blank" class="btn btn-success w-100">
              <i class="fab fa-whatsapp me-2"></i>Whatsapp
            </a>
          </div>
        </div>
      </div>

      <!-- Pengecekan AC Card -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card service-card shadow-sm h-100 text-center">
          <img src="{{ asset('images/service-kulkas.png') }}" class="card-img-top img-fluid" alt="Pengecekan AC">
          <div class="card-body text-start">
            <h5 class="card-title fw-bold">Pengecekan AC 0,5 - 1 PK</h5>
            <h6 class="text-success fw-bold">Rp 75.000</h6>
            <p class="card-text">Layanan pengecekan meliputi:</p>
            <ul class="list-unstyled ps-3">
              <li>• Pengecekan Tekanan Freon</li>
              <li>• Pengecekan Kompresor</li>
              <li>• Pengecekan Kebocoran AC</li>
              <li>• Pengecekan Error AC</li>
              <li>• Pengecekan Modul PCB</li>
              <li>• Pengecekan Sirkulasi Refrigerant</li>
              <li>• Menentukan Kerusakan Dengan Akurat</li>
              <li>• Konfirmasi Biaya Perbaikan Dengan Budget Low</li>
            </ul>
          </div>
          <div class="card-footer bg-white">
            <a href="https://wa.me/6285242008058" target="_blank" class="btn btn-success w-100">
              <i class="fab fa-whatsapp me-2"></i>Whatsapp
            </a>
          </div>
        </div>
      </div>

      <!-- Pemasangan AC Card -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card service-card shadow-sm h-100 text-center">
          <img src="{{ asset('images/service-mesin-cuci.png') }}" class="card-img-top img-fluid" alt="Pemasangan AC">
          <div class="card-body text-start">
            <h5 class="card-title fw-bold">Pemasangan AC 0,5 - 1 PK</h5>
            <h6 class="text-success fw-bold">Rp 275.000</h6>
            <p class="card-text">Layanan pemasangan meliputi:</p>
            <ul class="list-unstyled ps-3">
              <li>• Pemasangan Indoor & Outdoor</li>
              <li>• Pemasangan Stop Kontak & Breaket</li>
              <li>• Pemasangan Kabel AC & Pengkonekan Pipa</li>
              <li>• Pembobokan & Vacuum AC Jika Diperlukan (Jasa terpisah)</li>
              <li>• Panduan Penggunaan</li>
            </ul>
          </div>
          <div class="card-footer bg-white">
            <a href="https://wa.me/6285242008058" target="_blank" class="btn btn-success w-100">
              <i class="fab fa-whatsapp me-2"></i>Whatsapp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@push('styles')
<style>
.service-card img {
  max-width: 85%;
  height: auto;
  margin: 0 auto;
  display: block;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  transition: transform 0.4s ease;
}
.service-card img:hover {
  transform: scale(1.05) rotateY(2deg);
}

.service-card ul li {
  margin-bottom: 5px;
  line-height: 1.4;
}

@media (max-width: 768px) {
  .service-card img { max-width: 70%; }
}
</style>
@endpush
@endsection
