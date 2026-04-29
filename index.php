<?php
$url = 'http://localhost/armatravel.web.id';
$url = 'https://armatravel.web.id';
$get_year = date('Y');
$brand = 'Arma Travel';
$title = $brand . " - Travel Kediri Surabaya Terbaik No. 1";
$desc = $brand . " menawarkan jasa travel Kediri Surabaya dengan harga murah";
$copywrite = $desc . ". Travel dengan sistem door to door, pemesanan mudah via whatsapp.";
$logo = $url . '/logo.jpg';
$logo_text = $url . '/logo-text.jpg';

$telp1 = '0818-0511-7150';
// $telp2 = '';
$alamat = 'Lenjet, Prigi, Kec. Kebonagung, Kabupaten Demak, Jawa Tengah 59583';
$iframe = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.97868587219!2d110.6836945!3d-7.0117894!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7095755061a87b%3A0x66b50df4f54e25e0!2sAndika%20trevel!5e0!3m2!1sid!2sid!4v1744384934754!5m2!1sid!2sid';

function res_telp($telp)
{
  $telp = str_replace('-', '', $telp);
  $telp = preg_replace('/^0/', '62', $telp, 1);
  return $telp;
}
$res_telp1 = res_telp($telp1);
$res_telp2 = isset($telp2) ? res_telp($telp2) : null;
$link_telp1 = 'tel:' . $res_telp1;
$link_telp2 = isset($telp2) ? 'tel:' . $res_telp1 : null;
$link_whatsapp1 = 'https://api.whatsapp.com/send/?phone=' . res_telp($telp1) . '&text=Halo+admin+' . $url . '&type=phone_number&app_absent=0';
$link_whatsapp2 = isset($telp2) ? 'https://api.whatsapp.com/send/?phone=' . res_telp($telp2) . '&text=Halo+admin+' . $url . '&type=phone_number&app_absent=0' : null;


$rute =
  [
    'Travel Kediri Surabaya',
    'Travel Jombang Surabaya',
    'Travel Tulungagung Jember',
    'Travel Tulungagung Banyuwangi',
    'Travel Kediri Jember',
    'Travel Kediri Banyuwangi',
    'Travel Surabaya Tulungagung',

    'Travel Surabaya Kediri',
    'Travel Surabaya Jombang',
    'Travel Jember Tulungagung',
    'Travel Banyuwangi Tulungagung',
    'Travel Jember Kediri',
    'Travel Banyuwangi Kediri',
    'Travel Tulungagung Surabaya',
  ];

$section =
  [
    ['Beranda', ''],
    ['Keunggulan', 'keunggulan'],
    ['Rute', 'rute'],
    ['Galeri', 'galeri'],
    ['FAQ', 'pertanyaan'],
  ];

$galeri =
  [
    '1.jpg',
    '2.jpg',
    '3.jpg',
    '4.jpg',
    '5.jpg',
    '6.jpg'
  ];

$fasilitas =
  [
    'Antar jemput alamat (door to door)',
    'Driver profesional dan berpengalaman',
    'Full ac dan musik'
  ];

$armada =
  [
    '1.jpg',
    '2.jpg',
    '3.jpg',
    '4.jpg',
    '5.jpg',
    '6.jpg'
  ];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="google-site-verification" content="HQ0dPGhU3P5LXwnoCTsTLKOXuddF1-t1bfEsQAmrQ80" />
  <meta name="author" content="Toko Nias DJbless" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />

  <title><?= $title ?></title>
  <meta name="description" content="<?= $desc ?>" />

  <meta property="og:title" content="<?= $title ?>" />
  <meta property="og:description" content="<?= $desc ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?= $url ?>/" />
  <meta property="og:image" content="<?= $logo ?>" />

  <link rel="apple-touch-icon" href="<?= $logo ?>" />
  <link rel="icon" size="16x16" href="<?= $logo ?>" />
  <link rel="icon" size="32x32" href="<?= $logo ?>" />
  <link rel="icon" size="180x180" href="<?= $logo ?>" />
  <link rel="shortcut icon" href="<?= $logo ?>" />
  <meta property="og:locale" content="id_ID" />
  <meta property="og:site_name" content="<?= $brand ?>" />
  <link rel="canonical" href="<?= $url ?>/" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Alice&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="<?= $url ?>/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
</head>

<body>
  <!-- header -->
  <header>
    <nav class="navbar navbar-expand-lg my-2">
      <div class="container px-4">
        <a class="navbar-brand" href="<?= $url ?>">
          <img class="logo-text" src="<?= $logo_text ?>" alt="<?= $brand ?>" /></a>
        <button class="navbar-toggler btn btn-outline-info shadow" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarScroll">
          <ul class="navbar-nav gap-2 ms-auto my-2 my-lg-0 navbar-nav-scroll menu">
            <?php foreach ($section as $item) {
              echo '<li class="nav-item">
                            <a
                              class="nav-link text-body-tertiary fw-semibold"
                              href="#' . $item[1] . '"
                              >' . $item[0] . '
                            </a>
                        </li>';
            } ?>
          </ul>

          <a class="ms-lg-5 btn btn-outline-info rounded-3 shadow px-4" href="<?= $link_whatsapp1 ?>" target="_blank">Pesan</a>
        </div>
      </div>
    </nav>
  </header>
  <!-- header -->

  <!-- main -->
  <main>
    <!-- baner -->
    <section class="container px-4 my-5">
      <div class="px-2 py-5 bg-body-tertiary text-center rounded-3">
        <h1 class="text-body-emphasis col-md-8 col-xxl-6 mx-auto display-5 text-uppercase"><?= $brand ?></h1>
        <p class="col-lg-6 col-10 mx-auto text-muted">
          <?= $copywrite ?>
        </p>
        <div class="d-inline-flex gap-3 mb-5">
          <a href="#rute" class="btn rounded-0 py-2 px-4 btn-info d-flex gap-2 align-items-center my-button">
            Rute & Harga</a>
          <a href="<?= $link_whatsapp1 ?>" target="_blank" class="btn rounded-0 py-2 px-4 btn-outline-info d-flex gap-2 align-items-center my-button">
            Pesan</a>
        </div>
      </div>
    </section>
    <!-- baner -->

    <section class="spasi"></section>

    <!-- keunggulan -->
    <section>
      <div class="container px-4 text-center">
        <img src="<?= $url ?>/travel-ilus.webp" alt="ilusi" class="img-fluid" />
      </div>
      <div class="z-n1 bg-info-subtle" id="content-keunggulan">
        <div class="container px-4">
          <div class="spasi-2"></div>
          <h2 class="fs-1 text-center pt-5" id="keunggulan">
            Keunggulan Travel Kediri Surabaya Nganjuk Pare
          </h2>
          <p class="pb-4 col-lg-8 mx-auto text-center text-muted">
            Berikut alasan mengapa anda harus memilih kami jika ingin
            bepergian.
          </p>
          <div class="row pb-3 pt-3">
            <div class="col-md-6 col-xl-3 mb-5 mt-3">
              <div class="h-100 rounded-2 bg-body text-center shadow-sm daftar-keunggulan">
                <div class="bg-info-subtle border-5 border-white border d-inline-flex rounded-circle icon-keunggulan">
                  <i class="fa-regular fa-money-bill-1 fa-2xl m-auto text-secondary"></i>
                </div>
                <div class="px-4 px-md-2 text-keunggulan">
                  <h2 class="fs-4">Murah</h2>
                  <p class="text-muted">
                    Kami memberikan harga yang relatif murah dan bersaing
                    dengan agen lain.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-3 mb-5 mt-3">
              <div class="h-100 rounded-2 bg-body text-center shadow-sm daftar-keunggulan">
                <div class="bg-info-subtle border-5 border-white border d-inline-flex rounded-circle icon-keunggulan">
                  <i class="fa-solid fa-gauge-high fa-2xl m-auto text-secondary"></i>
                </div>
                <div class="px-4 px-md-2 text-keunggulan">
                  <h2 class="fs-4">Cepat</h2>
                  <p class="text-muted">
                    Ingin bepergian dadakan? Kami solusinya, hanya dengan
                    pesan tiket di whatsapp sudah bisa berangkat.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-3 mb-5 mt-3">
              <div class="h-100 rounded-2 bg-body text-center shadow-sm daftar-keunggulan">
                <div class="bg-info-subtle border-5 border-white border d-inline-flex rounded-circle icon-keunggulan">
                  <i class="fa-regular fa-id-card fa-2xl m-auto text-secondary"></i>
                </div>
                <div class="px-4 px-md-2 text-keunggulan">
                  <h2 class="fs-4">Profesional</h2>
                  <p class="text-muted">
                    Seluruh driver sangat berpengalamantelah dan memiliki
                    surat izin mengemudi
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-3 mb-5 mt-3">
              <div class="h-100 rounded-2 bg-body text-center shadow-sm daftar-keunggulan">
                <div class="bg-info-subtle border-5 border-white border d-inline-flex rounded-circle icon-keunggulan">
                  <i class="fa-solid fa-shield-heart fa-2xl m-auto text-secondary"></i>
                </div>
                <div class="px-4 px-md-2 text-keunggulan">
                  <h2 class="fs-4">Nyaman</h2>
                  <p class="text-muted">
                    Kami selalu mengutamakan kenyaman dan keselamatan
                    penumpang selama perjalanan
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- keunggulan -->

    <!-- rute dan harga -->
    <section class="container px-4 pt-5" id="rute">
      <h2 class="fs-1 text-center" id="keunggulan">
        Rute Travel
      </h2>
      <p class="pb-4 col-lg-8 mx-auto text-center text-muted">
        Kami melayani rute untuk luar kota dengan harga yang relatif murah.
        Ayo pesan sekarang secara online via whatsapp!
      </p>
      <div class="row">
        <?php foreach ($rute as $item => $key) {
          echo '<div class="col-lg-4 col-md-6 mb-5">
                    <div class="card h-100shadow-sm daftar-rute">
                      <img
                        src="' . $logo . '"
                        class="card-img-top my-thumbnail object-fit-fill"
                        alt="' . $key . ' dengan harga murah dari ' . $brand . '"
                      />
                      <div class="card-body p-4">
                        <h3 class="fs-5 card-title">
                          ' . $key . '
                        </h3>
                        <p class="card-text text-muted">
                          Pesan ' . $key . ', harga nego ke admin!
                        </p>
                        <a
                          href="' . $link_whatsapp1 . '"
                          target="_blank"
                          class="btn btn-danger rounded-1 shadow w-100"
                          >Pesan Sekarang</a
                        >
                      </div>
                    </div>
                </div>';
        } ?>

      </div>
    </section>
    <!-- rute dan harga -->

    <!-- galeri -->
    <section class="bg-body-tertiary py-5" id="galeri">
      <div class="container px-4">
        <h2 class="fs-1 text-center" id="keunggulan">
          Galeri Album
        </h2>
        <p class="pb-4 col-lg-8 mx-auto text-center text-muted">
          Jadilah bagian dari kami dengan menjadi penumpang.
        </p>
        <div class="bg-body shadow-sm rounded-3 p-3 pb-0">
          <div class="row">
            <?php foreach ($galeri as $item => $key) {
              echo '<div class="col-lg-4 col-md-6 mb-4 position-relative">
                            <img
                            style="aspect-ratio: 4/5 !important; object-fit: fill;"
                              src="' . $url . '/galeri/' . $key . '"
                              alt="Galeri ' . $item + 1 . ' ' . $brand . '"
                              class="img-fluid my-thumbnail rounded-3"
                            />
                            <a href="' . $url . '/galeri/' . $key . '" class="stretched-link"></a>
                          </div>';
            } ?>
          </div>
        </div>
      </div>
    </section>
    <!-- galeri -->

    <!-- melayani -->
    <section>
      <div class="container px-4 py-5">
        <div class="row">
          <div class="col-md-5">
            <img src="<?= $logo ?>" class="img-fluid" alt="Layanan dari <?= $brand ?>">
          </div>
          <div class="col-md-7">
            <h2 class="fs-1" id="keunggulan">
              Layanan Kami
            </h2>
            <p class="col-md-8 text-muted">
              Kami akan terus berusaha memberikan layanan <a target="_blank" href="https://biotrans.id/rute/travel-surabaya-kediri/">Travel Surabaya Kediri</a> yang terbaik kepada anda, seperti:
            </p>
            <ol class="list-group list-group-numbered">
              <li class="list-group-item border-0 ps-0">Carter Reguler</li>
              <li class="list-group-item border-0 ps-0">Carter Drop</li>
              <li class="list-group-item border-0 ps-0">Antar Jemput Bandara</li>
              <li class="list-group-item border-0 ps-0">Antar Jemput Tanjung Perak</li>
              <li class="list-group-item border-0 ps-0">Kirim Paket</li>
              <li class="list-group-item border-0 ps-0">Wisata</li>
            </ol>
            <p class="col-md-8 text-muted">
              Percayakan <strong><?= $rute[0] ?? "travel" ?></strong> anda kepada kami. Kami siap membantu anda.
            </p>
          </div>
        </div>
      </div></a>
    </section>
    <!-- melayani -->

    <!-- armada -->
    <section class="bg-body-tertiary py-5">
      <div class="container px-4">
        <h2 class="fs-1 text-center" id="keunggulan">
          Armada <?= $brand ?>
        </h2>
        <p class="pb-4 col-lg-8 mx-auto text-center text-muted">
          Kami memiliki beberapa jenis aramda yang akan membantu perjalanan anda.
        </p>

        <!-- Slider main container -->
        <div id="swiper" class="swiper">
          <!-- Additional required wrapper -->
          <div class="swiper-wrapper">
            <!-- Slides -->
            <?php foreach ($armada as $item) {
              echo '<div class="swiper-slide position-relative">
                      <img src="' . $url . '/armada/' . $item . '" class="my-thumbnail rounded" alt="Armada ' . $brand . '">
                      <a href="' . $url . '/armada/' . $item . '" class="stretched-link"></a>
                    </div>';
            } ?>
          </div>
          <!-- If we need pagination -->
          <div class="swiper-pagination"></div>

          <!-- If we need navigation buttons -->
          <div class="swiper-button swiper-button-prev"></div>
          <div class="swiper-button swiper-button-next"></div>
        </div>

      </div>
    </section>
    <!-- armada -->

    <!-- pertanyaan -->
    <section class="container mb-5 pt-5 px-4" id="pertanyaan">
      <h2 class="fs-1 text-center" id="keunggulan">
        Pertanyaan Dari Pelanggan
      </h2>
      <p class="pb-4 col-lg-8 mx-auto text-center text-muted">
        Lihat apa saja yang sering mereka tanyakan tentang kami.
      </p>
      <div class="accordion row" id="accordionExample">
        <div class="col-md-6">
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Apa itu <?= $brand ?>?
              </button>
            </h3>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <strong><?= $brand ?></strong> merupakan salah satu penyedia jasa Travel terbaik, tepatnya rute
                <a class="text-decoration-none" target="_blank" href="https://jasatravel.web.id/rute-travel/dari-kediri/ke-kota-surabaya/510206/3578"><strong><?= $rute[0] ?></strong></a> dan sekitarnya. Kami memberikan
                layanan travel reguler dan carter dengan harga yang relaltif murah.<br /><br />
                Tidak hanya itu saja, apabila menggunakan layanan dari kami
                dijamin selamat sampai tujuan.
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 mt-3 mt-md-0 d-flex flex-column justify-content-between">
          <div class="col-12">
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  Melayani rute apa saja?
                </button>
              </h3>
              <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Kami melayani beberapa rute seperti:
                  <ol class="list-group list-group-numbered">
                    <?php
                    foreach ($rute as $item => $key) {
                      echo '<li class="list-group-item">' . $key . '</li>';
                    }
                    ?>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Apakah bisa melakukan pembatalan dan pengembalian dana?
                </button>
              </h3>
              <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Untuk masalah pembatalah keberangkatan pengembalian dana,
                  silahkan hubungi admin<br />
                  <strong class="text-danger text-12px">*syarat dan ketentuan berlaku</strong>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                  Jadwal keberangkatan Kapan?
                </button>
              </h3>
              <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Untuk jadwal keberangkatan kami melayani setiap hari, untuk
                  itu silahkan pesan tiket anda kapan pun dan dimana pun
                  melalui whatsapp dan diskusikan jam keberangkatan anda.
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                  Tersedia fasilitas apa saja?
                </button>
              </h3>
              <div id="collapsefive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                  Kami memberikan fasilitas seperti:
                  <ol class="list-group list-group-numbered">
                    <?php
                    foreach ($fasilitas as $item => $key) {
                      echo '<li class="list-group-item">'
                        . $key . '</li>';
                    }
                    ?>
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- pertanyaan -->
  </main>
  <!-- main -->

  <!-- footer -->
  <footer>
    <div class="bg-black">
      <div class="container px-4">
        <div>
          <div id="whatsapp-button">
            <?php if (isset($link_whatsapp1)) : ?>
              <a href="<?= $link_whatsapp1 ?>" target="_blank">
                <i class="fa-brands fa-whatsapp fa-fade text-light fa-2xl"></i>
              </a>
            <?php endif; ?>
            <?php if (isset($link_whatsapp2)) : ?>
              <a href="<?= $link_whatsapp2 ?>" target="_blank">
                <i class="fa-brands fa-whatsapp fa-fade text-light fa-2xl"></i>
              </a>
            <?php endif; ?>
          </div>
          <div class="row py-4">
            <div class="col-md-5 mb-3 pe-5">
              <h5 class="text-white fs-4">Pesan Tiket Anda</h5>
              <p class="mt-3 text-white-50 text-14px">
                <?= $copywrite ?>.
              </p>
            </div>

            <div class="col-md-3 mb-3 ps-md-4">
              <h5 class="text-white fs-6">Bagian</h5>
              <ul class="nav flex-column text-14px">
                <?php foreach ($section as $item) {
                  echo '<li class="nav-item mb-2">
                          <a
                            href="#' . $item[1] . '"
                            class="nav-link p-0 text-white-50"
                            >' . $item[0] . '
                          </a>
                        </li>';
                } ?>
              </ul>
            </div>

            <div class="col-md-4 mb-3">
              <h5 class="text-white fs-6">Hubungi Kami</h5>
              <ul class="nav flex-column text-14px">
                <?php if (isset($link_whatsapp1)) : ?>
                  <li class="nav-item mb-2">
                    <a href="<?= $link_whatsapp1 ?>" target="_blank" class="nav-link p-0 text-white-50"><i class="fa-brands fa-square-whatsapp text-secondary fa-lg me-2"></i><?= $telp1 ?></a>
                  </li>
                  <li class="nav-item mb-2">
                    <a href="tel:<?= res_telp($telp1) ?>" target="_blank" class="nav-link p-0 text-white-50"><i class="fa-solid fa-square-phone text-secondary fa-lg me-2"></i><?= $telp1 ?></a>
                  </li>
                <?php endif; ?>
                <?php if (isset($link_whatsapp2)) : ?>
                  <li class="nav-item mb-2">
                    <a href="<?= $link_whatsapp2 ?>" target="_blank" class="nav-link p-0 text-white-50"><i class="fa-brands fa-square-whatsapp text-secondary fa-lg me-2"></i><?= $telp2 ?></a>
                  </li>
                  <li class="nav-item mb-2">
                    <a href="tel:<?= res_telp($telp2) ?>" target="_blank" class="nav-link p-0 text-white-50"><i class="fa-solid fa-square-phone text-secondary fa-lg me-2"></i><?= $telp2 ?></a>
                  </li>
                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container px-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 pt-1 my-2">
        <p class="col-md-6 col-12 mb-0 text-center text-md-start text-secondary">
          © <?= $get_year ?>
          <a href="<?= $url ?>/" class="text-info text-decoration-none"><?= $brand ?></a>
        </p>
        <p class="col-md-6 col-12 mb-0 text-center text-md-end text-secondary">
          Dev by
          <a href="https://dionzebua.com" class="text-info text-decoration-none">Dion Zebua</a>
        </p>
      </div>
    </div>
  </footer>
  <!-- footer -->

  <script src="<?= $url ?>/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script>
    const swiperFeatured = new Swiper("#swiper", {
      slidesPerView: 1,
      slidesPerGroup: 1,
      spaceBetween: 20,
      grabCursor: true,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        990: {
          slidesPerView: 2,
        },
        1240: {
          slidesPerView: 3,
        },
      },
      autoplay: {
        delay: 2000,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
  </script>
</body>

</html>