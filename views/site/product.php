<?php

/** @var yii\web\View $this */
use app\models\MuvtiContact;
use app\models\MuvtiAbout;
use yii\helpers\Url;

$this->title = 'KayoeDesign -'.$item['type'];
?>

<main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(<?=$item['image']?>);">
      <div class="container position-relative">
        <h1><?=$item['type']?></h1>
        <p><?=$item['description']?></p>
      </div>
    </div><!-- End Page Title -->

    <!-- Projects Section -->
    <section id="projects" class="projects section">

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
            <?php foreach ($subCategories as $p =>$value) { ?>
            <li data-filter=".filter-<?=str_replace(' ', '', $value['name'])?>"><?=$value['name']?></li>
            <?php } ?>
          </ul><!-- End Portfolio Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <?php foreach ($projects as $p =>$value) { ?>

            <?php if($value['image1'] !='-'){ ?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-<?=str_replace(' ', '', $value['name'])?>">
              <div class="portfolio-content h-100">
                <img src="<?= $value['image1'];?>" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4><?= $value['name'];?></h4>
                  <p><?= $value['client'];?></p>
                  <a href="<?= $value['image1'];?>" title="<?= $value['name'];?>" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="<?= Url::toRoute('/project?item='.$value['id']);?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->
            <?php } ?>

            <?php if($value['image2'] !='-'){ ?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-<?=str_replace(' ', '', $value['name'])?>">
              <div class="portfolio-content h-100">
                <img src="<?= $value['image2'];?>" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4><?= $value['name'];?></h4>
                  <p><?= $value['client'];?></p>
                  <a href="<?= $value['image2'];?>" title="<?= $value['name'];?>" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="<?= Url::toRoute('/project?item='.$value['id']);?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->
            <?php } ?>

            <?php if($value['image3'] !='-'){ ?>
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-<?=str_replace(' ', '', $value['name'])?>">
              <div class="portfolio-content h-100">
                <img src="<?= $value['image3'];?>" class="img-fluid" alt="">
                <div class="portfolio-info">
                  <h4><?= $value['name'];?></h4>
                  <p><?= $value['client'];?></p>
                  <a href="<?= $value['image3'];?>" title="<?= $value['name'];?>" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                  <a href="<?= Url::toRoute('/project?item='.$value['id']);?>" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
            <!-- End Portfolio Item -->
            <?php } ?>

            <?php } ?>
          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Projects Section -->

</main>
