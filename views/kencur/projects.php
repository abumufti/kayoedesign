<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard-Projects';
Yii::$app->params['active'][7]='active';
Yii::$app->params['active'][8]='active';
Yii::$app->params['active'][10]='display: block;';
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
            <div class="card-header"><h3 class="card-title">Projects</h3></div>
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
                    <label class="col-sm-2 col-form-label">Product</label>
                    <div class="col-sm-4">
                      <?= $form->field($model, 'product')->dropDownList($dList,["class"=>"form-control select2","style"=>"width: 100%;",'readonly'=> $readOnly
                                                                
                      ])->label(false); ?>
                    </div>
                    <label class="col-sm-2 col-form-label">Project</label>
                    <div class="col-sm-4">
                      <?= $form->field($model, 'project')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                    </div>
                  </div>

                  <div class="form-group row">
                  	<label class="col-sm-2 col-form-label">Client</label>
                    <div class="col-sm-4">
                      <?= $form->field($model, 'client')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                    </div>
                  	<label class="col-sm-2 col-form-label">Image 3</label>
                    <div class="col-sm-4">
                      <?php if($model->image3 !='-'){ ?>
                      <span>
                        <div class="input-group">
                          <a href="<?=$model->image3?>" data-toggle="lightbox" data-title="<?= $model->image3 ?>" data-gallery="gallery">
                            <img src="<?=$model->image3?>" width="50">
                          </a>
                          &nbsp;&nbsp;size 1024 x 768
                        </div>
                      </span>
                      <?php } ?>
                      <?= $form->field($model, 'image3')->fileInput(["class"=>$cFile])->label(false); ?>
                      
                    </div>
                  </div>
                </div>

                <div class="col-md-6">

                  <div class="form-group row">

                  	<label class="col-sm-2 col-form-label">Image 1</label>
                    <div class="col-sm-4" id="image-file">
                      <?php if($model->image1 !='-'){ ?>
                      <span>
                        <div class="input-group">
                          <a href="<?=$model->image1?>" data-toggle="lightbox" data-title="<?= $model->image1 ?>" data-gallery="gallery">
                            <img src="<?=$model->image1?>" width="50">
                          </a>
                          &nbsp;&nbsp;size 1024 x 768
                        </div>
                      </span>
                      <?php } ?>
                      <?= $form->field($model, 'image1')->fileInput(["class"=>$cFile])->label(false); ?>
                    </div>

                  	<label class="col-sm-2 col-form-label">Image 2</label>
                    <div class="col-sm-4" id="image-file">
                      <?php if($model->image2 !='-'){ ?>
                      <span>
                        <div class="input-group">
                          <a href="<?=$model->image2?>" data-toggle="lightbox" data-title="<?= $model->image2 ?>" data-gallery="gallery">
                            <img src="<?=$model->image2?>" width="50">
                          </a>
                          &nbsp;&nbsp;size 1024 x 768
                        </div>
                      </span>
                      <?php } ?>
                      <?= $form->field($model, 'image2')->fileInput(["class"=>$cFile])->label(false); ?>
                    </div>
                  </div>

                  <div class="form-group row">
                  	<label class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10">
                      <?= $form->field($model, 'description')->textArea(["class" => "form-control","id"=>"mission",'readonly'=> $readOnly,"rows"=> "4"])->label(false); ?>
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
                <h3 class="card-title">Projects</h3>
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
                    <th >Product</th>
                    <th >Project</th>
                    <th >Client</th>
                    <th >Image 1</th>
                    <th >Image 2</th>
                    <th >Image 3</th>
                    <th >Deskripsi</th>
                    <th >Status</th>
                    <th >Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no=1; foreach ($projects as $p =>$value) { ?>
                  <tr class="text-wrap">
                    <td ><?= $no ?></td>
                    <td><?= $value['product']['type']?></td>
                    <td><?= $value['name'] ?></td>
                    <td><?= $value['client'] ?></td>
                    <td >
                      <?php if($value['image1'] !='-'){ ?>
                      <a href="<?= $value['image1'] ?>" data-toggle="lightbox" data-title="<?= $value['client'] ?>" data-gallery="gallery">
                        <img src="<?= $value['image1'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['client'] ?>"/>
                      </a>
                      <?php } ?>
                    </td>
                    <td >
                      <?php if($value['image2'] !='-'){ ?>
                      <a href="<?= $value['image2'] ?>" data-toggle="lightbox" data-title="<?= $value['client'] ?>" data-gallery="gallery">
                        <img src="<?= $value['image2'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['client'] ?>"/>
                      </a>
                      <?php } ?>
                    </td>
                    <td >
                      <?php if($value['image3'] !='-'){ ?>
                      <a href="<?= $value['image3'] ?>" data-toggle="lightbox" data-title="<?= $value['client'] ?>" data-gallery="gallery">
                        <img src="<?= $value['image3'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['client'] ?>"/>
                      </a>
                      <?php } ?>
                    </td>
                    <td><?= $value['description'] ?></td>
                    <td><?= $value['status'] ?></td>
                    <td >
                      <a href="<?= Url::to(['kencur/projects', 'edit' =>$value['id']]); ?>"><i class="fas fa-edit"></i></a>
                      &nbsp; &nbsp;
                      <a href="<?= Url::to(['kencur/projects', 'delete' =>$value['id']]); ?>"><i class="fas fa-trash"></i></a></td>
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
