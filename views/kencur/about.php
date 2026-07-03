<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard-Tentang Kami';
Yii::$app->params['active'][4]='active';
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" >
    
    <!-- Form content -->
    <section class="content" style="padding:10px">
    <div class="container-fluid">
        <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            <!-- // display success message -->
            <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-check"></i>Success!</h4>
            <?= Yii::$app->session->getFlash('success') ?>
            </div>
            <?php endif; ?>

            <!-- // display error message -->
            <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-times"></i>Warning</h4>
            <?= Yii::$app->session->getFlash('error') ?>
            </div>
            <?php endif; ?>
            <!-- /.card -->
            <!-- Horizontal Form -->
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Tentang Kami</h3></div>
                <!-- /.card-header -->
                <!-- form start -->
                <?php $form = ActiveForm::begin(['class'=> "form-horizontal",
                'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                'inputOptions' => ['class' => 'col-lg-3 form-control'],
                'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                ],
                ]); ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                            
                                <div class="form-group row">
                  	                <label class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                    <?= $form->field($model, 'description')->textArea(["class" => "form-control","id"=>"description",'readonly'=> false,"rows"=> "4"])->label(false); ?>
                    	            </div>
                                </div>

                                <div class="form-group row">
                  	                <label class="col-sm-2 col-form-label">Vision</label>
                                    <div class="col-sm-10">
                                    <?= $form->field($model, 'vision')->textArea(["class" => "form-control","id"=>"mission",'readonly'=> false,"rows"=> "4"])->label(false); ?>
                    	            </div>
                                </div>

                            </div>

                            <div class="col-md-6">

                              <div class="form-group row">
                  	            <label class="col-sm-2 col-form-label">Mission</label>
                                <div class="col-sm-10">
                                    <?= $form->field($model, 'mission')->textArea(["class" => "form-control","id"=>"vision",'readonly'=> false,"rows"=> "4"])->label(false); ?>
                    	          </div>
                              </div>

                              <div class="form-group row">
                  	            <label class="col-sm-2 col-form-label">Image</label>
                                <div class="col-sm-10" id="image-file">
                                  <span>
                                    <div class="input-group">
                                      <a href="<?=$model->image?>" data-toggle="lightbox" data-title="Tentang Kami" data-gallery="gallery">
                                        <img src="<?=$model->image?>" width="50">
                                      </a>
                                      &nbsp;&nbsp;size 1024 x 768
                                    </div>
                                  </span>
                                  <?= $form->field($model, 'imageFile')->fileInput()->label(false); ?>
                                </div>
                            </div>

                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <!-- /.card-body -->
                    <div class="card-footer ">
                        <?= Html::submitButton('Update', ['class' => 'btn btn-info float-sm-right',"disabled"=>false]) ?>
                    </div>
                    <!-- /.card-footer -->
                    <?php ActiveForm::end(); ?>
            </div>
            <!-- /.card -->
        </div>
        <!--/.col (left) -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
