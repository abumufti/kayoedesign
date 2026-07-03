<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'KayoeDesign-Login';
?>
<main>
<!-- Hero Section -->
<section id="hero" class="hero section dark-background">

      <div class="info d-flex align-items-left">
        <div class="container">
          <div class="row justify-content-center" >

          <section class="form-login vertical-center horizontal-center" style="">

            <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                'inputOptions' => ['class' => 'col-lg-3 form-control'],
                'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
            ],
        ]); ?>

        <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

        <?= $form->field($model, 'password')->passwordInput() ?>

        <?= $form->field($model, 'rememberMe')->checkbox([
            'template' => "<div class=\"custom-control custom-checkbox\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
        ]) ?>

        <div class="form-group">
            <div>
                <?= Html::submitButton('Login', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
                <a href="<?= Url::toRoute('/forgot'); ?>" style="color:red;margin-left:15px"> Forgot Password </a>
            </div>
        </div>

        <?php ActiveForm::end(); ?>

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

