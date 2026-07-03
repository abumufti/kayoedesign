<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard-User';
Yii::$app->params['active'][0]='active';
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
                <div class="card-header"><h3 class="card-title">User</h3></div>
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
                                <label class="col-sm-2 col-form-label">Role</label>
                                <div class="col-sm-4">
                                 <?= $form->field($model, 'role')->dropDownList($dList,["class"=>"form-control select2",'readonly'=> $readOnly])->label(false); ?>
                                </div>
                                <label class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-4">
                                 <?= $form->field($model, 'status')->dropDownList($sList,["class"=>"form-control select2",'readonly'=> $readOnly])->label(false); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'email')->textInput(['class' => "form-control",'readonly'=> $readOnly,'placeholder'=>'nama@kayoedesign.co.id'])->label(false); ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Gmail</label>
                                <div class="col-sm-10">
                                <?= $form->field($model, 'gmail')->textInput(['class' => "form-control",'readonly'=> $readOnly,'placeholder'=>'nama@gmail.com'])->label(false); ?>
                                </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Password</label>
                              <div class="col-sm-10">
                                <?= $form->field($model, 'password')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                              </div>
                            </div>
                        </div>
                     </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer ">
                        
                        <?= Html::submitButton($submit, ['class' => 'btn btn-info float-sm-right', 'disabled' => $button]) ?>

                    </div>
                    <!-- /.card-footer -->
                    <?php ActiveForm::end(); ?>
                </div>
            <!-- /.card -->
        </div>
    </section>
    <!-- / Form content -->

        <!-- Table content -->
        <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Users</h3>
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
                      <th >Email</th>
                      <th >Gmail</th>
                      <th >Role</th>
                      <th >Status</th>
                      <th >Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php $no=1; foreach ($users as $p =>$value) { ?>

                    <tr>
                      <td ><?= $no ?></td>
                      <td><?= $value['email'] ?></td>
                      <td><?= $value['gmail'] ?></td>
                      <td><?= $value['role'] ?></td>
                      <td><?= $value['status'] == true ? 'Active' : 'Terminate' ?></td>
                      <td ><a href="<?= Url::to(['kencur/user', 'edit' =>$value['id']]); ?>"><i class="fas fa-edit"></i></a></td>
                    </tr>
                    <?php $no++;} ?>
                  </tbody>
                </table>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- / Table content -->
  
</div>
