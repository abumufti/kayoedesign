<?php

/** @var yii\web\View $this */
use app\models\MuvtiContact;
use app\models\MuvtiAbout;
use yii\helpers\Url;

$this->title = 'KayoeDesign';
?>

<main class="main">

  <!-- Hero Section -->
  <section id="home" class="hero section dark-background">

    <div class="info d-flex align-items-center">
      <div class="container">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-12 text-center">
            <h2 style="font-family: Syne, sans-serif;"><?= $slides['slogan'] ?></h2>
            <h3 style="font-family: Syne, sans-serif;"><?= $slides['pesan'] ?></h3>
            <a href="#footer" class="btn-get-started">Hubungi Kami</a>
          </div>
        </div>
      </div>
    </div>

    <div id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

      <div class="carousel-item">
        <img src="<?= $slides['image1'] ?>" alt="">
      </div>

      <div class="carousel-item active">
        <img src="<?= $slides['image2'] ?>" alt="">
      </div>

      <div class="carousel-item">
        <img src="<?= $slides['image3'] ?>" alt="">
      </div>

      <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
      </a>

      <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
      </a>

    </div>
  </section><!-- /Hero Section -->

  <!-- Clients Section -->
  <section id="clients" class="clients section light-background">
    <div class="container" data-aos="zoom-in">
      <div class="swiper init-swiper">
        <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 600,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": "auto",
            "pagination": {
              "el": ".swiper-pagination",
              "type": "bullets",
              "clickable": true
            },
            "breakpoints": {
              "320": {
                "slidesPerView": 2,
                "spaceBetween": 40
              },
              "480": {
                "slidesPerView": 3,
                "spaceBetween": 60
              },
              "640": {
                "slidesPerView": 4,
                "spaceBetween": 80
              },
              "992": {
                "slidesPerView": 5,
                "spaceBetween": 120
              },
              "1200": {
                "slidesPerView": 6,
                "spaceBetween": 120
              }
            }
          }
        </script>

        <div class="swiper-wrapper align-items-center">
        <?php foreach ($iklans as $p =>$value) { ?>
          <div class="swiper-slide"><img src="<?=$value['image']; ?>" class="img-fluid" alt="<?=$value['name']; ?>"></div>
        <?php } ?>
        </div>
      </div>
    </div>
  </section><!-- /Clients Section -->

  
  <!-- Product Section -->
  <section id="product" class="constructions section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Layanan</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">
          <?php foreach ($products as $p =>$value) { ?>
          <div class="col-lg-6" data-aos="fade-up" >
            <div class="card-item">
              <div class="row">
                <div class="col-xl-5">
                  <div class="card-bg"><img src="<?= $value['image'] ?>" alt="<?= $value['type']?>"></div>
                </div>
                <div class="col-xl-7 d-flex align-items-center">
                  <div class="card-body">
                    <h4 class="card-title"><?= $value['type']?></h4>
                    <p><?= $value['description'] ?></p>
                    <hr>
                    <a href="<?= Url::toRoute('/product?item='.$value['id']); ?>" class="readmore stretched-link pull-right"><span>Details</span> <i class="bi bi-arrow-right"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- End Card Item -->
          <?php } ?>

        </div>

      </div>

  </section>
  <!-- /Constructions Section -->

  <?php $contact = MuvtiContact::findOne(["id" =>"1"]);?>
  <!-- Contact Section -->
  <section id="contact" class="contact section dark-background" data-aos="fade-up">

      <!-- Section Title -->
      <div class="container section-title">
        <h2  style="color:#fff">Kontak</h2>
      </div><!-- End Section Title -->

      <div class="container contact-top">
  
  <div class="row gy-4" style="text-align: center;">

    <div class="col-lg-4 col-md-6">
      <div class="info-box mb-4">
        <a href="#" target="_blank">
          <h3><i class="bi bi-house-heart"></i> Alamat</h3>
          <p><?=$contact->address;?></p>
        </a>
      </div>
    </div>

    <div class="col-lg-4 col-md-6">
    <div class="info-box  mb-4">
      <a href="<?=$contact->tiktok;?>">
      <h3><i class="bi bi-tiktok"></i> Tiktok</h3>
      <p>@kayoedesign</p>
    </a>
    </div>
  </div>

  <div class="col-lg-4 col-md-6">
    <div class="info-box  mb-4">
      <a href="mailto:<?=$contact->email;?>">
      <h3><i class="bi bi-envelope"></i> Email</h3>
      <p><?=$contact->email;?></p>
    </a>
    </div>
  </div>
  </div>
  <div class="row gy-4" style="text-align: center;">
  <div class="col-lg-4 col-md-6">
    <div class="info-box  mb-4">
      <a href="<?=$contact->instagram;?>" target="_blank">
      <h3><i class="bi bi-instagram"></i> Instagram</h3>
      <p>@kayoedesign</p>
      </a>
    </div>
  </div>

  <div class="col-lg-4 col-md-6">
    <div class="info-box  mb-4">
      <a href="<?=$contact->facebook;?>">
      <h3><i class="bi bi-facebook"></i> Facebook</h3>
      <p>@kayoedesign</p>
    </a>
    </div>
  </div>

    <div class="col-lg-4 col-md-6">
    <div class="info-box  mb-4">
      <a href="<?=$contact->image;?>">
      <h3 style=" font-size: 24px;margin: 0;font-weight: 700;font-family: Satisfy;color: var(--color-primary);">
        <i></i><?=$contact->company;?></h3>
      <p style="color : #ffffff">supported by</p>
      <img src="<?=$contact->image;?>" alt="" style="height: 70px; border-radius: 4px;">
    </a>
    </div>
  </div>


  </div>
  </div>
  </section><!-- /Contact Section -->


</main>