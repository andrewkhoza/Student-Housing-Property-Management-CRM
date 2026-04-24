<?php
namespace frontend\controllers;

use Yii;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\User;
use frontend\models\SignupForm;
use yii\data\ActiveDataProvider;
use common\models\ControlAccess;
use yii\helpers\ArrayHelper;
use app\models\Property;
use app\models\PropertyImages;
use yii\helpers\Html;



/* *** Custom *** */

/**
 * Site controller
 */
class SiteController extends Controller
{
    public function behaviors()
    {
        if (!\Yii::$app->user->isGuest) {
            $user = Yii::$app->user;
            if ($user->identity->role == 10) { //admin
                $rules = ['index'];
            }else {
                $rules = [''];
            }
        } else {
            $rules = ['']; // not logged in
        }
        
        //==================================
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout',],
                'rules' => [
                    [
                        'actions' => [''],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout', 'signup','ajaxpost'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'ajaxpost' => ['post'],
                ],
            ],
        ];
    }
    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            if ($action->id=='error'){
                $this->layout = 'error';
            }
            return true;
        } else {
            return false;
        }
        
    }
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }
    
    
    
    
    /* DEFAULT ACTIONS */
    
    public function actionIndex()
    {
        return $this->redirect('home');
    }
    public function actionLogin()
    {
        return $this->redirect(['dashboard']);
    }

    
    public function actionDashboard()
    {
        $this->layout = 'login';
        
        if (!\Yii::$app->user->isGuest) {
            if (Yii::$app->user->identity->role == 10){
                return $this->redirect(['/admin/dashboard']);
            }else if (Yii::$app->user->identity->role == 20){
                return $this->redirect(['/manager/dashboard']);
            }else if (Yii::$app->user->identity->role == 30){                
                return $this->redirect(['/student/dashboard']);
            }
        }
        
        $model = new LoginForm();
        if( Yii::$app->request->post() ) {
            $model->load(Yii::$app->request->post());
            $model->username = trim($model->username);
            $model->username = strtolower($model->username);
            if( isset(Yii::$app->request->post()['LoginForm']['rememberMe']) && Yii::$app->request->post()['LoginForm']['rememberMe'] == 'on'){
                $model->rememberMe = 1;
            }else{
                $model->rememberMe = 0;
            }
            $issue = $model->login();
            if($issue){
                $user = User::findOne(['id' => Yii::$app->user->id]);                
                
                if (Yii::$app->user->identity->role == 10){
                    return $this->redirect(['/admin/dashboard']);
                }else  if (Yii::$app->user->identity->role == 20){
                    return $this->redirect(['/manager/dashboard']);
                }else if (Yii::$app->user->identity->role == 30){                                          
                    return $this->redirect(['/student/dashboard']);
                }

            }
            Yii::$app->getSession()->setFlash('warning', 'Sorry, There was an error while completing your request, please try again later or contact our support team.');
            
        }
        return $this->render('login', [
            'model' => $model,
            //'response' => $response,
        ]);
    }

    

    public function actionHome(){

        $this->layout = 'site';

        $properties = Property::find()->where(['status'=>'active'])->all();

        return $this->render('home',[
            'properties' => $properties  ,
        ]);

    }    
    public function actionPropertyView($slug)
    {
        // 1. Fetch the property
        $property = Property::findOne(['slug' => $slug]);

        // 2. SAFETY CHECK: Throw a 404 page if the slug is invalid
        if (!$property) {
            throw new \yii\web\NotFoundHttpException('The requested property does not exist.');
        }

        // 3. SYNTAX FIX: Use ->where() properly.
        // We removed ->limit(2) so your "View All Photos" Lightbox has access to the full gallery!
        $images = PropertyImages::find()
            ->where(['property_id' => $property->id])
            ->all();

        $this->layout = 'site';

        return $this->render('property', [
            'property' => $property,
            'images' => $images,
        ]);
    }
    
    public function actionHouses(){

        $this->layout = 'site';
        
        return $this->render('residences');
    }    
    public function actionRules(){

        $this->layout = 'site';

        return $this->render('rules');

    }    
    public function actionAmenities(){

        $this->layout = 'site';

        return $this->render('amenities');

    }    
    public function actionMaintenance(){

        $this->layout = 'site';

        $model = new \app\models\Maintenance();

        return $this->render('maintenance',[
            'model'=>$model
        ]);

    }    
    
       
    public function actionAboutUs(){

        $this->layout = 'site';

        return $this->render('about');

    } 
      
    public function actionContactUs(){

        $this->layout = 'site';

        $model = new \app\models\Enquiries();

        if(Yii::$app->request->post()){

            $model->load(Yii::$app->request->post());
            $model->status = 'Pending';
            $model->date_created = date('Y-m-d');
            $model->date_updated = date('Y-m-d');

            if($model->save()){

                return $this->redirect(['thank-you']);
                
            }
        }

        return $this->render('contact_us',[
            'model'=>$model
        ]);

    }    

    
    public function actionRequestPasswordReset(){
        $this->layout = 'login';
        $model = new \frontend\models\PasswordResetRequestForm2();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {       

            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('success', 'A link has been seccessfully sent to your email address.');
                $email = new \frontend\models\Mails();
                return $this->redirect(['request-password-reset-done']);
            } else {
                Yii::$app->getSession()->setFlash('warning', 'Sorry, we are unable to reset password for email provided.');
            }
        }

        return $this->render('reset_password/requestPasswordResetToken', [
            'model' => $model,
        ]);
    }
    public function actionRequestPasswordResetDone(){
        $this->layout = 'login';       

        return $this->render('reset_password/requestPasswordResetToken_done', [
            //'model' => $model,
        ]);
    }

    public function actionResetPassword($token)
    {
        $this->layout = 'login';
        try {
            $user = User::findByPasswordResetToken($token);
            if (!$user) {
                throw new InvalidParamException('Wrong password reset token.');
            }
            $model = new ResetPasswordForm($token);
        } catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            $email = new \frontend\models\Mails();
            $return = $email->sendEmail(18, $user->id);
            Yii::$app->getSession()->setFlash('success', 'Your password has been successfully changed. You can now sign in.');
            
            
            return $this->redirect(['dashboard']);
        }

        return $this->render('reset_password/resetPassword', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        
        
        Yii::$app->user->logout();

        return $this->redirect(['home']);
    }    
      
    public function actionSignup()
    {
        $this->layout = 'login';
            
        $model = new SignupForm();
        $model2 = new \app\models\StudentInfo();
        
        // Explicitly set the signup scenario
        $model2->scenario = \app\models\StudentInfo::SCENARIO_SIGNUP;

        if ($this->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {                
                $model->email = strtolower($model->email);                
            
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // 1. Create the base User record
                    // Assuming signup(30, 20) handles role and status
                    if ($user = $model->signup(30, 20)) { 

                        // 2. Load and link the Student Info
                        if ($model2->load(Yii::$app->request->post())) {
                            $model2->user_id = $user->id;

                            if ($model2->save()) {
                                // 3. Success: Send Activation Email
                                $email = new \frontend\models\Mails();
                                $email->sendEmail(1, $user->id);
                                
                                $transaction->commit();
                                
                                Yii::$app->session->setFlash('warning', 'Welcome! A confirmation link has been sent to ' . Html::encode($model->email) . '. Please activate your account to continue.');
                                return $this->redirect(['//site/login']);
                            }
                        }
                    }
                    
                    // If we hit this, something failed in the logic above
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('danger', 'We could not complete your registration. Please check your details.');

                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error("Signup Error: " . $e->getMessage());
                    Yii::$app->session->setFlash('danger', 'A system error occurred during registration.');
                }
            }
        }

        return $this->render('signup', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }
    
    public function actionResendEmail()
    {        
        if(isset($_GET['di']) && !empty($_GET['di'])){            
            $id = $_GET['di'];
            $id = substr($id, 1);           
        }else{           
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){            
            $token = $_GET['cmdV'];
        }else{            
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(md5($id) != $token){
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        $user = User::findOne($id);
        if(!empty($user)){
            if(isset($_GET['mdf']) && !empty($_GET['mdf'])){
                $email = $_GET['mdf'];
            }
            if($user->email != $email){
                throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
            }
            $email = new \frontend\models\Mails();
            $return = $email->sendEmail(1, $user->id);


            Yii::$app->session->setFlash('success', 'Your email has been resent successfully!');
            return $this->redirect(['//site/confirmation'. '?di=5' . $user->id . '&cmdV=' . md5($user->email) ]);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        } 
    }
    
    public function actionConfirmation() {
        $this->layout = 'login';
        if(isset($_GET['di']) && !empty($_GET['di'])){
            $id = $_GET['di'];
            $id = substr($id, 1);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){
            $token = $_GET['cmdV'];
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        $user = User::findOne($id);
        if(!empty($user)){
            if(md5($user->email) != $token){
                throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
            }

            $email = $user->email;
            return $this->render('confirmation',[
                'email' => $email,
                'user' => $user,
            ]);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
    }
    public function actionConfirmationResend() {
        $this->layout = 'login';
        if(isset($_GET['di']) && !empty($_GET['di'])){
            $id = $_GET['di'];
            $id = substr($id, 1);
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){
            $token = $_GET['cmdV'];
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        if(md5($id) != $token){
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
        $user = User::findOne($id);
        
        if(!empty($user)){
            if(isset($_GET['mdf']) && !empty($_GET['mdf'])){
                $email = $_GET['mdf'];                
            }
            if($user->email != $email){
                throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
            }


            return $this->render('confirmation_resend',[
                'email' => $email,
                'user' => $user,
            ]);
            
        }else{
            throw new \yii\web\NotFoundHttpException('Page Not Found', 403);
        }
    }
    public function actionConfirmationFailed() {
        $this->layout = 'login';
        
        $user = User::find()->where([Yii::$app->user->id])->one();
        
        return $this->render('confirmation_failed',['user' => $user]);
    }
    public function actionConfirmationApprove($id) {
        $this->layout = 'login';
        $id2 = substr($id, 1);
        $id2 = substr($id2, 0, -1);
        $user = User::findOne($id2);
        if(!empty($user)){
            if(isset($_GET['cmdV']) && !empty($_GET['cmdV'])){
                if(md5($user->email) == $_GET['cmdV']){
                    $user->status = 10;
                    $user->save(false);                    
                    
                    /*$email = new \frontend\models\Mails();
                    $return = $email->sendEmail(7, $user->id);*/  
                    
                    return $this->redirect(['confirmation-success']);
                }
            }
        }
        return $this->redirect(['confirmation-failed']);
    }
    public function actionConfirmationSuccess() {
        $this->layout = 'login';
        return $this->render('confirmation_success');
    }
    
    
}