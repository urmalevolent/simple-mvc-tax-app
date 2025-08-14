
<div id="hero-carousel" class="carousel slide" data-bs-ride="carousel">
<div class="carousel-indicators">
    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">

    <div class="carousel-item active image-gallery">
      <img src="<?= BASEURL; ?>/img/aurora.jpg" class="d-block w-100 c-img" alt="...">
      <div class="carousel-caption top-0 mt-4 d-none d-md-block">
        <h1 class="display-1 fw-bolder text-capitalize">Ayo Segera laporkan Pajak anda</h1>
        <p class="mt-5 fs-3 text-uppercase">Jangan Menunda Bayar Pajak</p>
        <a class="btn btn-primary px-4 py-2 fs-5 mt-5" href="<?= BASEURL ?>/daftar">Daftar Sekarang</a>
      </div>
    </div>
    
    <div class="carousel-item image-gallery">
      <img src="<?= BASEURL; ?>/img/kalkulator.jpg" class="d-block w-100 c-img" alt="...">
      <div class="carousel-caption top-0 mt-4 d-none d-md-block">
        <h1 class="display-1 fw-bolder text-capitalize">Laporan Pajak Penduduk</h1>
        <p class="mt-5 fs-3 text-uppercase">Jangan Menunda Bayar Pajak </p>
        <a class="btn btn-primary px-4 py-2 fs-5 mt-5" href="<?= BASEURL ?>/pajak">Buka Laporan</a>
      </div>
    </div>

    <div class="carousel-item image-gallery">
      <img src="<?= BASEURL; ?>/img/boss.jpg" class="d-block w-100 c-img" alt="...">
      <div class="carousel-caption top-0 mt-4 d-none d-md-block">
        <h1 class="display-1 fw-bolder text-capitalize">Tentang <span style="color: red;">Suka Pajak</span></h1>
        <p class="mt-5 fs-3 text-uppercase">siapakah pendirinya?</p>
        <a class="btn btn-primary px-4 py-2 fs-5 mt-5" href="<?= BASEURL ?>/about">Buka Info</a>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content">
        <div class="col-md-6">
            <h1>Selamat Datang di <span style="color: green;">SukaPajak</span></h1>
            <p>Klik tombol dibawah untuk daftar!</p>
            <a href="<?= BASEURL ?>/daftar" class="btn btn-success btn-lg">Mulai Sekarang</a>
        </div>
        <div class="col-md-6">
            <img src="<?= BASEURL; ?>/img/pajak.png" alt="Gambar SukaPajak" class="hero-image">
        </div>
    </div>
</section>


<!-- Features Section -->
<section class="features py-5">
    <div class="container">
        <div class="row">
        <div class="container text-center mt-5">
   <h2 class="reason-title">
    3 alasan kenapa Suka Pajak software pajak terbaik di Indonesia
   </h2>
   <div class="row">
    <div class="col-md-4 reason-item">
     <img alt="" height="100" src="https://storage.googleapis.com/a1aa/image/3BUPIVet6FU9TKyvK6u1mV5y2ReCN6dbJgCUGEIjofpARerOB.jpg" width="100"/>
     <p>
      Lebih produktif dengan kolaborasi tim menggunakan aplikasi pajak online resmi yang dapat multi NPWP dan multi user
     </p>
    </div>
    <div class="col-md-4 reason-item">
     <img alt="" height="100" src="https://storage.googleapis.com/a1aa/image/0Ns9PcfA6wRKWCtYMb3naMXUqQogMc7XCNctPv9TSSlQkfqTA.jpg" width="100"/>
     <p>
      Hemat waktu dengan hitung otomatis, kirim faktur online dan fitur lainnya yang memudahkan kelola pajak Badan
     </p>
    </div>
    <div class="col-md-4 reason-item">
     <img alt="" height="100" src="https://storage.googleapis.com/a1aa/image/hWhSkqRmu7KrBZ0jNBWp7RosmA969BaIe9qYpH5CM8oRkfqTA.jpg" width="100"/>
     <p>
      Dokumen pajak sesuai regulasi dan aman karena mitra PJAP resmi DJP dengan standar keamanan data ISO 27001
     </p>
    </div>  
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
