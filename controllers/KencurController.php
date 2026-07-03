<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use app\models\UserForm;
use app\models\ContactForm;
use app\models\ProductForm;
use app\models\ProjectsForm;
use app\models\SeoForm;
use app\models\IklanForm;
use app\models\RejectForm;
use app\models\SlidesForm;
use app\models\MuvtiUsers;
use app\models\MuvtiSeo;
use app\models\MuvtiContact;
use app\models\MuvtiProducts;
use app\models\MuvtiProjects;
use app\models\MuvtiIklan;
use app\models\MuvtiSlides;

class KencurController extends Controller
{
    public $layout = 'kencur';

    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}
        $parameter = Yii::$app->request->get();
        $image = '';
        $readOnly = true;
        $model = new RejectForm();
        $reject = false;
        $label =[];
        $form_label='';
        
        if(isset($parameter['reject'])){

            $reject = true;

            if($parameter['type']==='product'){

                $data = MuvtiProducts::find()->where(["id" => $parameter['reject']])->One();
                $model->image = $data->image;
                $model->label1 = 'Product';
                $model->label2 = $data->type;
                $model->label3 = date('d M Y', strtotime($data->updated_date));
                $label =['Category','Title','Date'];
                $form_label = 'Product Rejection';

            }elseif($parameter['type']==='iklan'){

                $data = MuvtiIklan::find()->where(["id" => $parameter['reject']])->One();
                $model->image = $data->image;
                $model->label1 = 'Iklan';
                $model->label2 = $data->name;
                $model->label3 = date('d M Y', strtotime($data->updated_date));
                $label =['Category','Title','Date'];
                $form_label = 'Iklan Rejection';

            }else{

                $data = MuvtiProjects::find()->where(["id" => $parameter['reject']])->One();
                $model->image = $data->image1;
                $model->label1 = 'Project';
                $model->label2 = $data->name;
                $model->label3 = date('d M Y', strtotime($data->updated_date));
                $label =['Category','Title','Date'];
                $form_label = 'Project Rejection';

            }

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()){

                $data->status = 'rejected';

                if($parameter['type']==='product'){

                    if($data->save()){

                        Yii::$app->session->setFlash('success', "Acara rejected successfully."); 

                    }else{

                        Yii::$app->session->setFlash('error', "Acara rejected failed."); 

                    }

                }elseif($parameter['type']==='iklan'){

                    
                    if($data->save()){

                        Yii::$app->session->setFlash('success', "Iklan rejected successfully."); 

                    }else{

                        Yii::$app->session->setFlash('error', "Iklan rejected failed."); 
                    }


                }else{

                    if($data->save()){

                        Yii::$app->session->setFlash('success', "Project rejected successfully."); 

                    }else{

                        Yii::$app->session->setFlash('error', "Project rejected failed."); 
                    }


                }

            return $this->redirect(array('kencur/index'));

        }

        $products = MuvtiProducts::find()->where("status IN ('waiting')")->asArray()->all();
        $iklans = MuvtiIklan::find()->asArray()->where("status IN ('waiting')")->all();
        $projects = MuvtiProjects::find()->innerJoinWith('product p')->asArray()->where("muvti_projects.status IN ('waiting')")->all();

        return $this->render('index',["form_label"=>$form_label,"label"=>$label,"reject"=>$reject,"readOnly"=>$readOnly,'model'=>$model,'projects'=>$projects,'products'=>$products,'iklans'=>$iklans]);
    }

    public function actionSlides()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $model = new SlidesForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()){

            $form = Yii::$app->request->post();

            $model->slogan = $form["slidesForm"]["slogan"];
            $model->pesan = $form["slidesForm"]["pesan"];
            $model->image1 = UploadedFile::getInstance($model, 'image1');
            $model->image2 = UploadedFile::getInstance($model, 'image2');
            $model->image3 = UploadedFile::getInstance($model, 'image3');

            if($model->update(1)){

                Yii::$app->session->setFlash('success', "Tentang Kami updated successfully."); 
                    
            }else{
    
                Yii::$app->session->setFlash('error', "Tentang Kami updated failed."); 
            }

            return $this->redirect(array('kencur/slides'));

        }

        $data = MuvtiSlides::findOne(["id" => 1]);

        $model->slogan =$data->slogan;
        $model->pesan =$data->pesan;
        $model->image1 =$data->image1;
        $model->image2 =$data->image2; 
        $model->image3 =$data->image3;
    
        return $this->render('slides',["model"=>$model]);
    }

    public function actionContact()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $model->img = UploadedFile::getInstance($model, 'img');

            if($model->update()){

                    Yii::$app->session->setFlash('success', "Kontak updated successfully."); 
                    
            }else{
    
                    Yii::$app->session->setFlash('error', "Kontak updated failed."); 
            }

            return $this->redirect(array('/contact'));

        }
 
        $data = MuvtiContact::findOne(["id" => 1]);
        $model->company=$data->company;
        $model->email=$data->email;
        $model->instagram=$data->instagram; 
        $model->tiktok=$data->tiktok; 
        $model->facebook=$data->facebook; 
        $model->address=$data->address; 
        $model->img = $data->image;
        
        return $this->render('contact',["model"=>$model]);
    }
    
    public function actionUser()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        
        
        if(Yii::$app->user->identity->role =='Super Admin'){

            $button = false;
            $users = MuvtiUsers::find()->all();

        }else{

            $button = true;
            $users = MuvtiUsers::find()->where(["id"=>Yii::$app->user->identity->id])->all();

        }

        
        
        $submit = "Save";
        $dList = [''=>'Pilih','Super Admin'=>'Super Admin','Admin'=>'Admin'];
        $sList = [''=>'Pilih','1'=>'Active','0'=>'Terminate'];
        $readOnly = false;
        $model = new UserForm();
        $model->action = 'create';

        if(isset($parameter['edit'])){

            $submit = "Update";
            $button = false;
            $data = MuvtiUsers::findOne(["id" => $parameter['edit']]);
            $model->email=$data->email;
            $model->gmail=$data->gmail;
            $model->role=$data->role; 
            $model->status=$data->status; 
            $model->action = 'update';
           
        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $data = MuvtiUsers::findOne(["id" => $parameter['delete']]); 
            $model->email=$data->email;
            $model->gmail=$data->gmail;
            $model->role=$data->role;
            $model->status=$data->status; 
            $model->action = 'delete';

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $form = Yii::$app->request->post();

            if(isset($parameter['delete'])){
            
                if(MuvtiUsers::findOne(["email" => $form["UserForm"]["email"]])->delete()){

                    Yii::$app->session->setFlash('success', "User removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "User removed failed."); 
                }

                return $this->redirect(array('/user'));

            }elseif(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){

                    $data = $model->check($model);
                    $data['password'] = $model->password;

                    if($this->send($data)){

                        Yii::$app->session->setFlash('success', "User updated successfully."); 

                    }
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "User updated failed."); 
                }

                return $this->redirect(array('/user'));

            }else{
                
                if(!$model->check($model) && $model->insert()){
                    
                    $data = $model->check($model);
                    $data['password'] = $model->password;

                    if($this->send($data)){

                        Yii::$app->session->setFlash('success', "User created successfully."); 

                    }
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "User already exists."); 
                }
    
                return $this->refresh();

            }

        }

        return $this->render('user', ['readOnly'=>$readOnly,'sList' => $sList,'dList' => $dList,'model'=>$model,'users'=>$users, 'submit'=>$submit,'button'=>$button]);

    }

    public function actionSeo()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $model = new SeoForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            if($model->update(1)){

                Yii::$app->session->setFlash('success', "SEO updated successfully."); 
                    
            }else{
    
                Yii::$app->session->setFlash('error', "SEO updated failed."); 
            }

            return $this->redirect(array('/seo'));

        }

        $data = MuvtiSeo::findOne(["id" => 1]);
        $model->title=$data->title;
        $model->description=$data->description;
        $model->keywords=$data->keywords; 
        
        return $this->render('seo',["model"=>$model]);
    }

    public function actionAdvert()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $model = new IklanForm();
        
        $dList = [];
        $submit="Add";
        $readOnly=false;
        $imagePath='';
        $id="id";
        $cFile='d-block';
        $cButton = 'd-none';

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $cFile='d-block';
            $data = MuvtiIklan::findOne(["id" => $parameter['edit']]);
            $model->name=$data->name; 
            $imagePath = $data->image;

        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $cFile = 'd-none';
            $id="xyz";
            $data = MuvtiIklan::findOne(["id" => $parameter['delete']]);
            $model->name=$data->name;
            $imagePath = $data->image;

        }elseif(isset($parameter['approve'])){

            $data = MuvtiIklan::findOne(["id" => $parameter['approve']]);
            $data->status='approved';
            
            if($data->save()){
                Yii::$app->session->setFlash('success', "Iklan approved successfully."); 
                
            }else{
                Yii::$app->session->setFlash('error', "Iklan approved failed."); 
            }

            return $this->redirect(array('kencur/index'));

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()){

            $form = Yii::$app->request->post();
            $model->name = $form["IklanForm"]["name"];
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if(isset($parameter['delete'])){

                if($model->remove($parameter['delete'])){

                    Yii::$app->session->setFlash('success', "Iklan removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Iklan removed failed."); 
                }

                return $this->redirect(array('/advert'));

            }elseif(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){

                    $this->sendApproval("Iklan");
                    Yii::$app->session->setFlash('success', "Iklan updated successfully."); 
                    return $this->redirect(array('kencur/index'));
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Iklan updated failed."); 
                    return $this->redirect(array('kencur/dvert'));
                }

            }else{

                if($model->insert()) {
                    $this->sendApproval("Iklan");
                    Yii::$app->session->setFlash('success', "Iklan created successfully."); 
                    return $this->refresh();
                }

            }
        }

        $iklans = MuvtiIklan::find()->orderBy(['id' => SORT_DESC])->asArray()->all();

        return $this->render('iklan', ['id'=>$id,'cFile'=>$cFile,'imagePath'=>$imagePath,'model' => $model,'submit'=>$submit,"readOnly"=>$readOnly,'iklans'=>$iklans]);

    }

    public function actionProducts()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $model = new ProductForm();
        $dList = [''=>'Pilih'];
        $submit="Add";
        $readOnly=false;
        $imagePath='';
        $id="id";
        $cFile='d-block';
        $products = MuvtiProducts::find()->asArray()->all();

        foreach ($products as $r =>$value) {
            $dList[$value['type']]=ucfirst($value['type']);
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $cFile='d-block';
            $data = MuvtiProducts::findOne(["id" => $parameter['edit']]);
            $model->description=$data->description;  
            $model->type=$data->type;  
            $imagePath = $data->image;

        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $cFile = 'd-none';
            $id="xyz";
            $data = MuvtiProducts::findOne(["id" => $parameter['delete']]);
            $model->description=$data->description;  
            $model->type=$data->type;  
            $imagePath = $data->image;

        }elseif(isset($parameter['approve'])){

            $data = MuvtiProducts::findOne(["id" => $parameter['approve']]);
            $data->status='approved';
            
            if($data->save()){
                Yii::$app->session->setFlash('success', "Product approved successfully."); 
                
            }else{
                Yii::$app->session->setFlash('error', "Product approved failed."); 
            }

            return $this->redirect(array('kencur/index'));

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()){

            $form = Yii::$app->request->post();
            $model->type = $form["ProductForm"]["type"];
            $model->description = $form["ProductForm"]["description"];
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if(isset($parameter['delete'])){

                if($model->remove($parameter['delete'])){

                    Yii::$app->session->setFlash('success', "Product removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Product removed failed."); 
                }
                
                return $this->redirect(array('kencur/products'));

            }elseif(isset($parameter['edit'])){


                if($model->update($parameter['edit'])){
                    $this->sendApproval("Product");
                    Yii::$app->session->setFlash('success', "Product updated successfully."); 
                    return $this->redirect(array('kencur/index'));
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Product updated failed."); 
                    return $this->redirect(array('kencur/products'));
                }

                

            }else{

                if(!MuvtiProducts::findOne(["type" => $form["ProductForm"]["type"]]) && $model->insert()){
                    $this->sendApproval("Product");
                    Yii::$app->session->setFlash('success', "Product created successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Product already exists."); 
                }
                
                return $this->refresh();
                
            }
        }

        return $this->render('product', ['dList'=>$dList,'id'=>$id,'cFile'=>$cFile,'imagePath'=>$imagePath,'model' => $model,'submit'=>$submit,"readOnly"=>$readOnly,'products'=>$products]);

    }

    public function actionProjects()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $model = new ProjectsForm();
        $type = MuvtiProducts::find()->where("status ='approved'")->orderBy(['type' => SORT_ASC])->asArray()->all();
        $dList = [];
        $dList2 = [];
        $submit="Add";
        $readOnly=false;
        $imagePath1 = '';
        $imagePath2 = '';
        $imagePath3 = '';
        $id="id";
        $cFile='d-block';

        foreach ($type as $r =>$value) {
            $dList[$value['id']]=ucfirst($value['type']);
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $cFile='d-block';

            $data = MuvtiProjects::findOne(["id" => $parameter['edit']]);
            $model->product = $data->product_id;
            $model->project = $data->name;   
            $model->client = $data->client;   
            $model->image1 = $data->image1;
            $model->image2 = $data->image2;
            $model->image3= $data->image3;
            $model->description = $data->description;  

        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $cFile = 'd-none';
            $id="xyz";
            $data = MuvtiProjects::findOne(["id" => $parameter['delete']]);
            $model->product = $data->product_id;
            $model->project = $data->name;   
            $model->client = $data->client;   
            $model->image1 = $data->image1;
            $model->image2 = $data->image2;
            $model->image3= $data->image3;
            $model->description = $data->description;  

        }elseif(isset($parameter['approve'])){

            $data = MuvtiProjects::findOne(["id" => $parameter['approve']]);
            $data->status='approved';
            
            if($data->save()){
                Yii::$app->session->setFlash('success', "Product approved successfully."); 
                
            }else{
                Yii::$app->session->setFlash('error', "Product approved failed."); 
            }

            return $this->redirect(array('kencur/index'));

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()){
            
            $form = Yii::$app->request->post();

            $model->product = $form["ProjectsForm"]["product"];
            $model->project = $form["ProjectsForm"]["project"];
            $model->description = $form["ProjectsForm"]["description"];
            $model->client = $form["ProjectsForm"]["client"];
            $model->image1 = UploadedFile::getInstance($model, 'image1');
            $model->image2 = UploadedFile::getInstance($model, 'image2');
            $model->image3 = UploadedFile::getInstance($model, 'image3');

            if(isset($parameter['delete'])){
            
                $data = MuvtiProjects::findOne(["id" => $parameter['delete']]);

                if($model->remove($parameter['delete'])){

                    Yii::$app->session->setFlash('success', "Project removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Project removed failed."); 
                }

                return $this->redirect(array('/projects'));

            }elseif(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){
                    $this->sendApproval("Project");
                    Yii::$app->session->setFlash('success', "Project updated successfully."); 
                    return $this->redirect(array('kencur/index'));
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Project updated failed."); 
                    return $this->redirect(array('kencur/projects'));
                }

            }else{
                
                if($model->insert()) {
                    $this->sendApproval("Project");
                    Yii::$app->session->setFlash('success', "Project created successfully."); 
                    return $this->refresh();
                }

            }
        }

        //Daftar Menu
        $projects = MuvtiProjects::find()->innerJoinWith('product p')->all();

        return $this->render('projects', ['dList2'=>$dList2, 'dList'=>$dList, 'id'=>$id,'cFile'=>$cFile,'model' => $model, 'submit'=>$submit,"readOnly"=>$readOnly,'projects'=>$projects]);

    }

    private function sendApproval($subject){

        $users = MuvtiUsers::find()->where(["role"=>"Super Admin"])->asArray()->all();
        $products = MuvtiProducts::find()->where("status = 'waiting'")->asArray()->all();
        $iklans = MuvtiIklan::find()->asArray()->where("status = 'waiting'")->all();
        $projects = MuvtiProjects::find()->innerJoinWith('product p')->asArray()->where("muvti_projects.status IN ('waiting')")->all();

        $messages = [];

        foreach ($users as $r =>$value) {
            $messages[] = Yii::$app->mailer->compose('send/approval',['products'=>$products,'projects'=>$projects,'iklans'=>$iklans])
            ->setFrom(Yii::$app->user->identity->email)
            ->setTo($value['gmail'])
            ->setSubject('[KayoeDesign] Data '.$subject.' Menunggu Persetujuan Anda');
        }
        
        return Yii::$app->mailer->sendMultiple($messages);

    }

    private function send($data){
        
        $send = Yii::$app->mailer->compose('send/forgot',['data' => $data])
        ->setTo($data['gmail'])
        ->setFrom('zaf.amartha.makmur@kayoedesign.co.id')
        ->setSubject('[Kayoedesign] Informasi User Login Anda')
        ->send();

        if($send){
            Yii::$app->session->setFlash('success', "Please Check Your Gmail."); 
        }
        
        return $send;

    }

}
