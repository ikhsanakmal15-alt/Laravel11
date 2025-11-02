@extends('layouts.app')

@section('title', 'Kontak - Sinar Jaya Teknik')

@section('content')
<section id="contact" class="py-5 bg-light text-dark">
  <div class="container">
    <!-- Header -->
    <div class="text-center mb-5">
      <small class="text-muted">KONTAK</small>
      <h2 class="fw-bold">Hubungi Kami</h2>
      <p class="text-muted">Hubungi kami untuk mendapatkan informasi lebih lanjut. Tim Sinar Jaya AC siap melayani Anda dengan cepat dan profesional.</p>
    </div>

    <div class="row g-4">
      <!-- Info Kontak & Maps -->
      <div class="col-lg-5">
        <h3 class="fw-bold mb-3">Informasi Kontak</h3>
        <p>Butuh bantuan untuk servis AC atau cold storage? Tim Sinar Jaya AC siap memberikan solusi terbaik.</p>
        <ul class="list-unstyled text-muted mt-3">
          <li class="mb-2"><i class="fas fa-phone me-2 text-success"></i>0812-1925-9891</li>
          <li class="mb-2"><i class="fas fa-envelope me-2 text-success"></i>contact@sinarjayateknik.com</li>
          <li><i class="fas fa-map-marker-alt me-2 text-success"></i>Jl. Haji Nawi II No 12 A, Cilandak, Jakarta Selatan</li>
        </ul>

        <div class="mt-4 d-flex gap-3">
          <a href="#" class="text-dark fs-5"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-dark fs-5"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-dark fs-5"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-dark fs-5"><i class="fab fa-youtube"></i></a>
        </div>

        <!-- Google Maps Embed -->
        <div class="mt-4">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.3896048937795!2d106.8145726758863!3d-6.265035595493754!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1f9b0fef3c7%3A0x7e8238b6e2e51b5!2sJl.%20Haji%20Nawi%20II%20No.12A%2C%20Cilandak%2C%20Jakarta%20Selatan!5e0!3m2!1sid!2sid!4v1709300000000!5m2!1sid!2sid" 
            width="100%" 
            height="300" 
            style="border:0; border-radius:12px;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>

      <!-- Form Kontak -->
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4">
          <h3 class="fw-bold mb-4">Kirim Pesan</h3>
          <form id="contactForm">
            <div class="row mb-3">
              <div class="col-md-6 mb-3 mb-md-0">
                <input type="text" name="fullName" class="form-control" placeholder="Nama Anda" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="E-mail Anda" required>
              </div>
            </div>
            <div class="mb-3">
              <input type="text" name="subject" class="form-control" placeholder="Subjek" required>
            </div>
            <div class="mb-3">
              <textarea name="message" rows="5" class="form-control" placeholder="Pesan Anda (opsional)"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">Kirim Pesan →</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

@push('styles')
<style>
#contact .card {
  border-radius: 15px;
  padding: 30px;
}

#contact .form-control {
  padding: 10px 14px;
  font-size: 0.95rem;
}

#contact button.btn {
  padding: 12px 0;
  font-size: 1.05rem;
  transition: all 0.3s ease;
}

#contact button.btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

#contact iframe {
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
</style>
@endpush
@endsection
