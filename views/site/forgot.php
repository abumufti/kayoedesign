<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'KayoeDesign-Forgot';
?>
<main>
<!-- Hero Section -->
<section id="hero" class="hero section dark-background">

      <div class="info d-flex align-items-left">
        <div class="container">
          <div class="row justify-content-center" >

                    <section class="form-login vertical-center horizontal-center" style="">
          <div class="row">
            <div class="col-lg-12">
              <!-- // display success message -->
              <?php if (Yii::$app->session->hasFlash('success')): ?>
              <div class="alert alert-success alert-dismissable">
                <?= Yii::$app->session->getFlash('success') ?>
              </div>
              <?php endif; ?>
              
              <!-- // display error message -->
              <?php if (Yii::$app->session->hasFlash('error')): ?>
              <div class="alert alert-danger alert-dismissable">
                <?= Yii::$app->session->getFlash('error') ?>
              </div>
              <?php endif; ?>
              
              <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                  'template' => "{label}\n{input}\n{error}",
                  'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                  'inputOptions' => ['class' => 'col-lg-3 form-control'],
                  'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                ],
              ]); ?>
              
              <?= $form->field($model, 'email')->textInput(['placeholder' => "name@kayoedesign.co.id"]) ?>
              <div class="form-group row">
                <div class="col-sm-12">
                  <?= Html::submitButton('Kirim', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
                  &nbsp;&nbsp;&nbsp;&nbsp;
                  &nbsp;&nbsp;&nbsp;&nbsp;
                  &nbsp;&nbsp;&nbsp;&nbsp;
                  &nbsp;&nbsp;

                  <a href="<?= Url::toRoute('/jahe'); ?>" style="color:red;margin-left:15px"> Login </a>
            
                </div>
              </div>
              <?php ActiveForm::end(); ?>
            </div>
          </div>
        </section>


            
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

</main>

