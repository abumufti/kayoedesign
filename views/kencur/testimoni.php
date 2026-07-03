<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard-Testimoni';
Yii::$app->params['active'][8]='active';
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
                <div class="card-header"><h3 class="card-title">Testimoni</h3></div>
                <!-- /.card-header -->
                <!-- form start -->
                <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data'],
                'class'=> "form-horizontal",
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
                                <label class="col-sm-2 col-form-label">Gender</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'gender')->dropDownList($dList,["class"=>"form-control select2","style"=>"width: 100%;",'readonly'=> $readOnly])->label(false); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Alias</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'alias')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Title</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'title')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                                </div>
                            </div>

                            <div class="form-group row">
                  	            <label class="col-sm-2 col-form-label">Credits</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'credits')->textInput(['class' => "form-control",'placeholder' => "URL Hak Cipta",'readonly'=> $readOnly])->label(false); ?>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                  	            <label class="col-sm-2 col-form-label">Comment</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'comment')->textArea(["class" => "form-control",'readonly'=> $readOnly,"rows"=> "7"])->label(false); ?>
                    	        </div>
                            </div>
                            <div class="form-group row">
                  	            <label class="col-sm-2 col-form-label">Image</label>
                                <div class="col-sm-10">
                                    <span class="<?=$cImage?>">
                                    <div class="input-group">
                                    <a href="<?=$imagePath?>" data-toggle="lightbox" data-title="<?= $model->alias ?>" data-gallery="gallery">
                                      <img src="<?=$imagePath?>" width="50" style="float:left">
                                    </a>
                                    &nbsp;&nbsp;size 400 x 400
                                    </div>
                                    </span>
                                    <?= $form->field($model, 'imageFile')->fileInput(["class"=>$cFile])->label(false); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer ">
                        <?= Html::submitButton($submit, ['class' => 'btn btn-info float-sm-right']) ?>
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

    <!-- Table content -->
    <section class="content" style="padding:10px">
      <div class="container-fluid">
	      <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Testimoni</h3>

                <div class="card-tools">
                  <button type="button" class="btn bg-info btn-sm" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
              <table id="example2" class="table table-hover text-nowrap">
                  <thead>
                    <tr>
                      <th >No.</th>
                      <th >Image</th>
                      <th >Alias</th>
                      <th >Title</th>
                      <th >Comment</th>
                      <th >Status</th>
                      <th >Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php $no=1; foreach ($testimonies as $p =>$value) { ?>

                    <tr class="text-wrap">
                      <td ><?= $no ?></td>
                      <td >
                        <a href="<?= $value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['alias'] ?>" data-gallery="gallery">
                          <img src="<?= $value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['alias'] ?>"/>
                        </a>
                      </td>
                      <td><?= $value['alias'] ?></td>
                      <td><?= $value['title'] ?></td>
                      <td><?= $value['comment'] ?></td>
                      <td><?= $value['status'] ?></td>
                      <td ><a href="<?= Url::to(['kencur/testimoni', 'edit' =>$value['id']]); ?>"><i class="fas fa-edit"></i></a>&nbsp; &nbsp;<a href="<?= Url::to(['kencur/testimoni', 'delete' =>$value['id']]); ?>"><i class="fas fa-trash"></i></a></td>
                    </tr>
                    <?php $no++;} ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        </div>
    </section>
    <!-- / Table content -->
</div>
