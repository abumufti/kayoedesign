<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use app\models\MuvtiSeo;
use app\models\MuvtiContact;
use app\models\MuvtiProducts;
use yii\helpers\Url;

$products = MuvtiProducts::find()->where("status='approved'")->asArray()->all();


?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <?php $seo = MuvtiSeo::findOne(["id" =>"1"]);?>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="<?=$seo->description?>" name="description">
    <meta name="image_src" content="logo.png"/>
    <meta name="title" content="<?=$seo->title?>">
    <meta name="description" content="<?=$seo->description?>">
    <meta name="keywords" content="<?=$seo->keywords?>">
    <meta name="robots" content="index, follow">
    <meta name="msapplication-TileImage" content="ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="English">
    <title><?= Html::encode($this->title) ?></title>

    <!-- Favicons -->
    <link rel="icon" href="favicon.ico">
    <link rel="icon" type="image/png" sizes="192x192"  href="android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="57x57" href="apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="apple-icon-76x76.png">  
    <link rel="apple-touch-icon" sizes="114x114" href="apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-icon-180x180.png">
    <link rel="manifest" href="/manifest.json">
    <link rel="manifest" href="/site.webmanifest" crossorigin="use-credentials" />
    <link rel="amphtml" href="https://kayoedesign.co.id"/> 
    <link rel="mask-icon" href="safari-pinned-tab.svg" color="#5bbad5">
    <link rel="canonical" href="https://kayoedesign.co.id"/> 

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Satisfy:wght@400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400..800&display=swap" rel="stylesheet">
  
    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
    <!-- <script>document.addEventListener('contextmenu', event => event.preventDefault());</script> -->

    <!-- FB -->
    <meta property="og:title" content="<?=$seo->title?>" />
    <meta property="og:url" content="https://kayoedesign.co.id" />
    <meta property="og:type" content="website" />
    <meta property="og:description" content="<?=$seo->description?>" />
    <meta property="og:image" content="assets/img/logo.png" />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:heigt" content="608" />
    <meta property="og:site_name" content="kayoedesign.co.id"/>
    <meta property="fb:app_id" content=""/>  
    <meta property="fb:pages" content=""/> 

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:site" content="kayoedesign.co.id"/>
    <meta name="twitter:url" content="https://kayoedesign.co.id"/>
    <meta name="twitter:creator" content="KayoeDesign"/>
    <meta name="twitter:title" content="<?=$seo->title?>"/>
    <meta name="twitter:description" content="<?=$seo->description?>"/>
    <meta name="twitter:image" content="apple-icon-180x180.png"> 
   
</head>
<body class="index-page">
<?php $this->beginBody() ?>
<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

    <a href="<?= Url::home() ?>" class="logo d-flex align-items-center">
      <img src="assets/img/logo.png" alt="">
      <h1>KayoeDesign</h1><span></span>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a class="nav-link scrollto <?=Yii::$app->params['active'][0]?>" href="<?= Url::home(); ?>#home">Beranda</a></li>
        <li class="dropdown"><a class="nav-link scrollto <?=Yii::$app->params['active'][1]?>" href="<?= Url::home(); ?>#product"><span>Layanan</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
          <?php foreach ($products as $p =>$value) { ?>
            <li><a class="nav-link scrollto <?=Yii::$app->params[$value['type']]?>" href="<?= Url::toRoute('/product?item='.$value['id']); ?>"><?=$value['type'];?></a></li>
          <?php } ?>
          </ul>
        </li>
        <li><a class="nav-link scrollto" href="<?= Url::home(); ?>#contact">Kontak</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

  </div>
</header>

  <?= $content ?>
  <!-- ======= Footer ======= -->
  <footer id="footer">
    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>KayoeDesign</strong> 2024. All Rights Reserved
      </div>
    </div>
  </footer><!-- End Footer -->
<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<!-- Main JS File -->
<script src="assets/js/main.js"></script>
  
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
