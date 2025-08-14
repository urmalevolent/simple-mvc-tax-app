<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman <?=$data['judul']?></title>
    <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> -->
     <link rel="stylesheet" href="<?= BASEURL; ?>/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/styles.css">
    
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top"> <!-- Tambahkan sticky-top di sini -->
  <div class="container-fluid container">
    <a class="navbar-brand" href="<?= BASEURL; ?>/home">
      <img src="<?= BASEURL; ?>/img/tax.png" alt="Logo SukaPajak" style="width: 30px; height: auto; margin-right: 10px;">
      SukaPajak
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="<?= BASEURL ?>/daftar"><i class="fas fa-user"></i> Daftar</a>
        <a class="nav-link" href="<?= BASEURL ?>/pajak"><i class="fas fa-file-invoice"></i> Laporan Pajak</a>
        <a class="nav-link" href="<?= BASEURL ?>/about"><i class="fas fa-info-circle"></i> About </a>
      </div>
    </div>
  </div>
</nav>


</body>
</html>
