<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use app\models\MuvtiContact;

$this->title = 'Dashboard';
Yii::$app->params['active'][9]='active';

?>
<div class="content-wrapper" >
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
      
      <?php if($reject){ ?>
      <!-- Event Form -->
      <div class="card card-info">
        <div class="card-header"><h3 class="card-title"><?= $form_label ?></h3></div>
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
                  <label class="col-sm-2 col-form-label">Image</label>
                  <div class="col-sm-10">
                    <a href="<?= $model->image ?>" data-toggle="lightbox" data-title="<?= $model->label2 ?> | <?= date('d M Y h:i', strtotime($model->label3)) ?>" data-gallery="gallery">
                      <img src="<?= $model->image ?>" width="50" class="img-fluid mb-2" alt="<?= $model->label2 ?>"/>
                    </a>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-sm-2 col-form-label"><?= $label[0] ?></label>
                  <div class="col-sm-10">
                  <?= $form->field($model, 'label1')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>  
                  </div>
                </div>
                
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label"><?= $label[1] ?></label>
                    <div class="col-sm-10">
                    <?= $form->field($model, 'label2')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>  
                    </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label"><?= $label[2] ?></label>
                  <div class="col-sm-10">
                  <?php if($label[2] == 'Closed'){ ?>
                    <?= $form->field($model, 'label3')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                  <?php }else{?>
                    <?= $form->field($model, 'label3')->textArea(["class" => "form-control",'readonly'=> true,"rows"=> "4"])->label(false); ?>          
                  <?php } ?>
                    
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-sm-2 col-form-label">Your Comment</label>
                  <div class="col-sm-10">
                  <?= $form->field($model, 'comment')->textArea(["class" => "form-control",'readonly'=> false,"rows"=> "4"])->label(false); ?>  
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- /.card-body -->
          <div class="card-footer ">
            <?= Html::submitButton('Reject', ['class' => 'btn btn-info float-sm-right']) ?>
          </div>
          <!-- /.card-footer -->
          <?php ActiveForm::end(); ?>
        </div>
        <!-- /.card -->
      </div>
      <?php } ?>
    </div>
  </div>
</section>
  
<!-- Table  content -->
<section class="content" style="padding:10px">
  <div class="container-fluid">

	  <!-- /.row -->
    <div class="row">
      <div class="col-12">
        <div class="card card-success">

          <div class="card-header">
            <h3 class="card-title">Product Approval</h3>
            <div class="card-tools">
              <button type="button" class="btn bg-info btn-sm" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
            </div>
          </div>

          <!-- /.card-header -->
          <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
              <thead>
                <tr>
                  <th >No.</th>
                  <th >Image</th>
                  <th >Sentence</th>
                  <th >Status</th>
                  <th >Comment</th>
                  <?php if(Yii::$app->user->identity->role =='Super Admin'){ ?>
                  <th >Actions</th>
                  <?php } ?>
                </tr>
              </thead>
              <tbody>
                <?php $no=1; foreach ($events as $p =>$value) { ?>
                  <tr class="text-wrap">
                    <td ><?= $no ?></td>
                    <td >
                      <a href="<?= $value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['title'] ?> | <?= date('d M Y h:i', strtotime($value['closed'])) ?>" data-gallery="gallery">
                        <img src="<?= $value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['title'] ?>"/>
                      </a>
                    </td>
                    <td><?= $value['type'] ?></td>
                    <td><?= $value['status'] ?></td>
                    <td><?= $value['comments'] ?></td>
                    <?php if(Yii::$app->user->identity->role =='Super Admin'){ ?>
                    <td ><a href="<?= Url::to(['kencur/event', 'approve' =>$value['id']]); ?>"><i class="bi bi-hand-thumbs-up-fill"></i></a>&nbsp; &nbsp;<a href="<?= Url::to(['kencur/index', 'reject' =>$value['id'], 'type' =>"event"]); ?>"><i class="bi bi-hand-thumbs-down-fill"></i></a></td>
                    <?php } ?>
                  </tr>
                <?php $no++;} ?>
              </tbody>
            </table>
          </div><!-- /.card-body -->
        </div><!-- /.card -->
      </div>
    </div>
  </div>
</section>
<!-- / Table content -->

<!-- Table Testimoni content -->
<section class="content" style="padding:10px">
  <div class="container-fluid">
	  <!-- /.row -->
    <div class="row">
      <div class="col-12">
        <div class="card card-success">
          <div class="card-header">
            <h3 class="card-title">Testimoni Approval</h3>
            <div class="card-tools">
              <button type="button" class="btn bg-info btn-sm" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
            </div>
          </div>

          <!-- /.card-header -->
          <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
              <thead>
                    <tr>
                      <th >No.</th>
                      <th >Image</th>
                      <th >Alias</th>
                      <th >Title</th>
                      <th >Sentence</th>
                      <th >Status</th>
                      <th >Comment</th>
                      <?php if(Yii::$app->user->identity->role =='Super Admin'){ ?>
                      <th >Actions</th>
                      <?php } ?>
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
                    <td><?= $value['comments'] ?></td>
                    <?php if(Yii::$app->user->identity->role =='Super Admin'){ ?>
                    <td ><a href="<?= Url::to(['kencur/testimoni', 'approve' =>$value['id']]); ?>"><i class="bi bi-hand-thumbs-up-fill"></i></a>&nbsp; &nbsp;<a href="<?= Url::to(['kencur/index', 'reject' =>$value['id'], 'type' =>"testimoni"]); ?>"><i class="bi bi-hand-thumbs-down-fill"></i></a></td>
                    <?php } ?>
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
