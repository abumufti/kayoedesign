<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="language" content="English">
  <title><?= Html::encode($this->title) ?></title>

  <!-- Favicons -->
  <link rel="icon" href="favicon.ico">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
   <!-- DataTables -->
   <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">


</head>
<body class="hold-transition sidebar-mini layout-fixed">
<?php $this->beginBody() ?>
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-sm-inline-block">
        <a href="<?= Url::toRoute('kencur/index'); ?>" class="nav-link <?=Yii::$app->params['active'][9]?>">Home</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    <li class="nav-item d-sm-inline-block">
      <?= Html::beginForm(['/site/logout']). Html::submitButton('Logout',['class' => 'nav-link btn btn-link logout']). Html::endForm()?>
    </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= Url::toRoute('site/index'); ?>" class="brand-link" target="_blank">
      <img src="dist/img/logo.png" alt="Mentalhelpid Logo" class="brand-image img-circle">
      <span class="brand-text font-weight-light">KayoeDesign</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
        </div>
        <div class="info">
          <a href="#" class="d-block" style="text-transform: capitalize;"><?= Yii::$app->user->identity->role ?></a>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="assets/user_manual/<?= str_replace(" ","",Yii::$app->user->identity->role); ?>.pdf" class="nav-link" target="_blank">
              <i class="nav-icon fas fa-book"></i>
              <p>
                User Manual
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::toRoute('kencur/index'); ?>" class="nav-link" target="_blank">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Home
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::toRoute('kencur/user'); ?>" class="nav-link <?= Yii::$app->params['active'][0]?>">
              <i class="nav-icon far fa-address-book"></i>
              <p>
                User
              </p>
            </a>
          </li>
          <li class="nav-header">Administrator</li>
          <li class="nav-item">
            <a href="<?= Url::toRoute('kencur/seo'); ?>" class="nav-link <?= Yii::$app->params['active'][1]?>">
              <i class="nav-icon fas fa-search"></i>
              <p>
                SEO
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::toRoute('kencur/slides'); ?>" class="nav-link <?= Yii::$app->params['active'][2]?>">
              <i class="nav-icon far fa-image"></i>
              <p>
                Slides
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::toRoute('kencur/advert'); ?>" class="nav-link <?= Yii::$app->params['active'][5]?>">
              <i class="nav-icon far fa-address-card"></i>
              <p>
                Iklan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link <?= Yii::$app->params['active'][8]?>">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                Layanan
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview <?= Yii::$app->params['active'][8]?>" style="<?= Yii::$app->params['active'][10]?>">
              <li class="nav-item">
                <a href="<?= Url::toRoute('kencur/products'); ?>" class="nav-link <?= Yii::$app->params['active'][6]?>">
                <i class="nav-icon far fa-circle text-warning"></i>
                  <p>Product</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= Url::toRoute('kencur/projects'); ?>" class="nav-link <?= Yii::$app->params['active'][7]?>">
                <i class="nav-icon far fa-circle text-warning"></i>
                  <p>Project</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?= Url::toRoute('kencur/contact'); ?>" class="nav-link <?= Yii::$app->params['active'][9]?>">
              <i class="nav-icon fas fa-phone-square-alt"></i>
              <p>
                Kontak
              </p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


  <?= $content ?>

  
  <!-- /.content-wrapper -->
  <footer class="main-footer">
  &copy; Copyright <strong>Mental Help Indonesia</strong> 2024. All Rights Reserved
  </footer>
</div>
<!-- ./wrapper -->
<?php $this->endBody() ?>
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- Ekko Lightbox -->
<script src="plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script>
  $(function () {

    $('#example1').DataTable({
      "paging": false,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
    
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
    
    $('.input-group div').removeClass('mb-3');

    //Date and time picker
    $('#reservationdatetime').datetimepicker({ 
      icons: { time: 'far fa-clock' },
      format:'YYYY-MM-DD HH:mm',
      // defaultDate: new Date(),
      disabled:false
    });

    // Pop Up Modal
    $(document).on('click', '[data-toggle="lightbox"]', function(event) {
      event.preventDefault();
      $(this).ekkoLightbox({
        alwaysShowClose: true,
        showArrows:false
      });
    });

    // Summernote
    $('#vision').summernote({toolbar: [['style', ['bold', 'italic', 'underline']],['font', []],['fontsize', []],['color', []],['para', []],['height', []]]});
    $('#mission').summernote({toolbar: [['style', ['bold', 'italic', 'underline']],['font', []],['fontsize', []],['color', []],['para', []],['height', []]]});

    $('#description').summernote({toolbar: [['style', ['bold', 'italic', 'underline']],['font', []],['fontsize', []],['color', []],['para', []],['height', []]]});

    // CodeMirror
    CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
      mode: "htmlmixed",
      theme: "monokai",
    });
    
  })
</script>
</body>
</html>
<?php $this->endPage() ?>
