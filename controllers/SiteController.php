<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ForgotForm;
use app\models\MuvtiProducts;
use app\models\MuvtiProjects;
use app\models\MuvtiIklan;
use app\models\MuvtiSlides;


class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $iklans = MuvtiIklan::find()->where(["status"=>"approved"])->asArray()->all();
        $products = MuvtiProducts::find()->where("status='approved'")->asArray()->all();
        $slides = MuvtiSlides::findOne(['id'=>1,'status'=>'approved']);
        
        Yii::$app->params['active'][0]='active';

        foreach ($products as $p =>$value) {

            Yii::$app->params[$value['type']]='';

        }
        
        return $this->render('index',["slides"=>$slides,"products"=>$products,'iklans'=>$iklans]);
    }

        /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionProduct()
    {
        $parameter = Yii::$app->request->get();
        $info = $parameter['item'];

        $products = MuvtiProducts::find()->where("status='approved'")->asArray()->all();
        $projects = MuvtiProjects::find()->where(['status'=>'approved',"product_id"=>$info])->asArray()->all();
        $item = MuvtiProducts::find()->where(['status'=>'approved','id'=>$info])->asArray()->one();

        Yii::$app->params['active'][1]='active';

        foreach ($products as $p =>$value) {

            Yii::$app->params[$value['type']]='';

        }

        $subCategories = MuvtiProjects::find()->where(["product_id"=>$info])->asArray()->all();

        Yii::$app->params[$info]='active';

        
        
        return $this->render('product',["subCategories"=>$subCategories, "products"=>$products, "projects"=>$projects,"item"=>$item, "info"=>$info]);
    }

            /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionProject()
    {
        $products = MuvtiProducts::find()->where("status='approved'")->asArray()->all();
        $parameter = Yii::$app->request->get();
        $info = $parameter['item'];
        Yii::$app->params['active'][1]='active';

        foreach ($products as $p =>$value) {

            Yii::$app->params[$value['type']]='';

        }

        $project = MuvtiProjects::find()->where(['status'=>'approved',"id"=>$info])->asArray()->one();
        $product = MuvtiProducts::find()->where(['status'=>'approved',"id"=>$project['product_id']])->asArray()->one();
        
        return $this->render('project',["project"=>$project, "products"=>$products, "product"=>$product, "info"=>$info]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) { return $this->redirect(array('kencur/index'));}
        
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(array('kencur/index'));
        }

        $slides = MuvtiSlides::findOne(['id'=>1,'status'=>'approved']);
        $products = MuvtiProducts::find()->where("status='approved'")->asArray()->all();

        foreach ($products as $p =>$value) {

            Yii::$app->params[$value['type']]='';

        }

        $model->password = '';
        return $this->render('login', ['model' => $model,"slides"=>$slides,"products"=>$products]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

        /**
     * Logout action.
     *
     * @return Response
     */
    public function actionForgot()
    {
        
        if (!Yii::$app->user->isGuest) { return $this->redirect(array('kencur/index'));}
        
        $model = new ForgotForm();

        if ($model->load(Yii::$app->request->post())) {

            $data = $model->check($model->email);
          
            if( !is_null($data) && $this->send($data)){
                Yii::$app->session->setFlash('success', "Please Check Your Gmail."); 
            }else{
                Yii::$app->session->setFlash('error', "Email Tidak Terdaftar."); 
            }
        }

        $slides = MuvtiSlides::findOne(['id'=>1,'status'=>'approved']);
        $products = MuvtiProducts::find()->where("status='approved'")->asArray()->all();

        foreach ($products as $p =>$value) {

            Yii::$app->params[$value['type']]='';

        }
       
        return $this->render('forgot', ['model' => $model,"slides"=>$slides,"products"=>$products]);

    }

    private function send($data){
        
        $send = Yii::$app->mailer->compose('send/forgot',['data' => $data])
        ->setTo($data['gmail'])
        ->setFrom('contact@mentalhelpid.com')
        ->setSubject('[Kayoedesign] Informasi User Login Anda')
        ->send();

        if($send){
            Yii::$app->session->setFlash('success', "Please Check Your Gmail."); 
        }
        
        return $send;

    }

}
