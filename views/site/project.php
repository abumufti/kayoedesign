<?php

/** @var yii\web\View $this */
use app\models\MuvtiContact;
use app\models\MuvtiAbout;
use yii\helpers\Url;

$this->title = 'KayoeDesign';

?>


  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/page-title-bg.jpg);">
      <div class="container position-relative">
        <h1><?=$project['name']?></h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.html">Layanan</a></li>
            <li class="current">Detail Projek</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Project Details Section -->
    <section id="project-details" class="project-details section">

      <div class="container" data-aos="fade-up">

        <div class="portfolio-details-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper align-items-center">

            <div class="swiper-slide">
              <img src="<?=$project['image1']?>" alt="">
            </div>

            <div class="swiper-slide">
              <img src="<?=$project['image2']?>" alt="">
            </div>

            <div class="swiper-slide">
              <img src="<?=$project['image3']?>" alt="">
            </div>

          </div>
          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>
          <div class="swiper-pagination"></div>
        </div>

        <div class="row justify-content-between gy-4 mt-4">

          <div class="col-lg-8" data-aos="fade-up">
            <div class="portfolio-description">
              <h2>Deskripsi</h2>
              <?=$project['description']?>
            </div>
          </div>

          <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <div class="portfolio-info">
              <h3>Informasi Projek</h3>
              <ul>
                <li><strong>Kategori</strong><?=$product['type']?></li>
                <li><strong>Klien</strong> <?=$project['client']?></li>

              </ul>
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Project Details Section -->

  </main>