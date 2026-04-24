<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use common\components\AccessRule;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\User;
use yii\web\UploadedFile;
/* Custom */
use app\models\UserInfo;
use app\models\Property;
use app\models\UnitCluster;
use app\models\Rooms;
use app\models\PropertyImages;
use app\models\Applications;
use yii\data\ActiveDataProvider;



/**
 * AdminController implements the CRUD actions for ProductRange model.
 */
class AdminController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' =>  AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className(),
                ],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => [
                            User::ADMIN,
                        ],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                                        
                ],
            ],
        ];
    }
    public function beforeAction($action)
    {
        if (!\Yii::$app->user->isGuest) {
            $session = Yii::$app->getSession();
            $settings = \app\models\SysSettings::findOne(1);
            $authtime = 3600;
            if(!empty($settings->inactive_time)){
                $authtime = (int)$settings->inactive_time*60;
            }
            \Yii::$app->user->authTimeout = $authtime;
            $timetologout = $session->get(\Yii::$app->user->authTimeoutParam);
            if($timetologout >= time()){
                if (\Yii::$app->user->authTimeout !== null) {
                    $session->set(\Yii::$app->user->authTimeoutParam, time() + \Yii::$app->user->authTimeout);
                }
                if (\Yii::$app->user->absoluteAuthTimeout !== null) {
                    $session->set(\Yii::$app->user->absoluteAuthTimeoutParam, time() + \Yii::$app->user->absoluteAuthTimeout);
                }
            }
            if($timetologout <= time()){
                $this->redirect(['site/logout']);
                return false;
            }
        }
        if(\Yii::$app->user->isGuest){
            $this->redirect(['site/login']);
            return false;
        }
        
        return true;
    }

     /*   ***********************************************************************************************  */
    /* Admin Section Actions */   
    
    public function actionDashboard()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('index');
      
        
    }
    public function actionReports()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('reports');
      
        
    }
    public function actionManageRes()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $residences = Property::find()->all();
        
        return $this->render('property/residences',[
            'residences' => $residences
        ]);
      
        
    }
    public function actionCreateRes()
    {
        // 1. Role Check
        if (Yii::$app->user->identity->role != 10) {
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $this->layout = 'admin';
        $model = new Property();
        $uploadModel = new PropertyImages(); // For the form input

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                // --- SECURITY FIX: Randomize Filenames ---
                $file = UploadedFile::getInstance($model, 'image');
                
                if ($file) {
                    // Generate a unique name: time_random.ext
                    $uid = uniqid(time(), true);
                    $fileName = $uid . '.' . $file->extension;
                    $model->image = $fileName;
                }

                if ($model->save()) {
                    // Upload Cover Image
                    if ($file) {
                        $path = 'uploads/property_cover_images/' . $model->id . '/';
                        if (!file_exists($path)) {
                            mkdir($path, 0755, true);
                        }
                        $file->saveAs($path . $fileName); // Save with NEW secure name
                    }

                    // --- Handle Gallery Images ---
                    $newFiles = UploadedFile::getInstances($uploadModel, 'image');
                    $valid = true;

                    if (!empty($newFiles)) {
                        $uploadDir = 'uploads/property_other_images/' . $model->id . '/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }

                        foreach ($newFiles as $newFile) {
                            $newImgModel = new PropertyImages();
                            $newImgModel->property_id = $model->id;
                            
                            // SECURITY FIX: Randomize Gallery Filenames
                            $galleryUid = uniqid(time(), true);
                            $galleryFileName = $galleryUid . '.' . $newFile->extension;
                            
                            $newImgModel->image = $galleryFileName;

                            if ($newImgModel->save()) {
                                $newFile->saveAs($uploadDir . $galleryFileName);
                            } else {
                                $valid = false;
                            }
                        }
                    }
                    
                    if ($valid) {
                        $transaction->commit();
                        Yii::$app->getSession()->setFlash('success', 'Residence "' . $model->name . '" Created Successfully.');
                        return $this->redirect(['manage-res']);
                    } else {
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('danger', 'Error saving gallery images.');
                    }
                } else {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('danger', 'Could not save property details.');
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('danger', 'System Error: ' . $e->getMessage());
            }
        }

        return $this->render('property/_form', [
            'model' => $model,
            'existingImages' => [], 
            'uploadModel' => $uploadModel 
        ]);
    }
    public function actionUpdateRes($id)
    {
        if (Yii::$app->user->identity->role != 10) {
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $this->layout = 'admin';
        $model = Property::findOne($id);
        if (!$model) throw new NotFoundHttpException('Property not found.');

        $existingImages = PropertyImages::find()->where(['property_id' => $id])->all();
        $uploadModel = new PropertyImages();

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $file = UploadedFile::getInstance($model, 'image');
                
                if ($file) {
                    // SECURITY FIX: Randomize Filename
                    $uid = uniqid(time(), true);
                    $fileName = $uid . '.' . $file->extension;
                    $model->image = $fileName;
                } else {
                    // Keep old image
                    $oldModel = Property::findOne($id);
                    $model->image = $oldModel->image;
                }

                if ($model->save()) {
                    if ($file) {
                        $path = 'uploads/property_cover_images/' . $model->id . '/';
                        if (!file_exists($path)) {
                            mkdir($path, 0755, true);
                        }
                        $file->saveAs($path . $fileName);
                    }

                    $newFiles = UploadedFile::getInstances($uploadModel, 'image');
                    $valid = true;

                    if (!empty($newFiles)) {
                        $uploadDir = 'uploads/property_other_images/' . $model->id . '/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }

                        foreach ($newFiles as $newFile) {
                            // SECURITY FIX: Randomize Filename
                            $galleryUid = uniqid(time(), true);
                            $galleryFileName = $galleryUid . '.' . $newFile->extension;

                            $newImgModel = new PropertyImages();
                            $newImgModel->property_id = $model->id;
                            $newImgModel->image = $galleryFileName;

                            if ($newImgModel->save()) {
                                $newFile->saveAs($uploadDir . $galleryFileName);
                            } else {
                                $valid = false;
                            }
                        }
                    }
                    
                    if ($valid) {
                        $transaction->commit();
                        Yii::$app->getSession()->setFlash('success', 'Residence "' . $model->name . '" Updated Successfully.');
                        return $this->redirect(['manage-res']);
                    } else {
                        $transaction->rollBack();
                        Yii::$app->session->setFlash('danger', 'Error saving gallery images.');
                    }
                } else {
                    $transaction->rollBack();
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('danger', 'System Error: ' . $e->getMessage());
            }
        }

        return $this->render('property/_form', [
            'model' => $model,
            'existingImages' => $existingImages,
            'uploadModel' => $uploadModel,
        ]);
    }
    public function actionView($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $property = Property::findOne(['slug'=>$id]);
        $units = UnitCluster::find()->where(['property_id'=>$property->id])->all();
        
        return $this->render('property/units',[
            'property'=> $property,
            'units' => $units
        ]);
      
        
    }
    public function actionCreateCluster($id)
    {
        // 1. Role Authorization
        if (Yii::$app->user->identity->role != 10) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to perform this action.');
        }

        $this->layout = 'admin';
        $model = new \app\models\UnitCluster();
        
        // 2. Load Parent Property with Safety Check
        $property = Property::findOne(['slug' => $id]);
        if (!$property) {
            throw new \yii\web\NotFoundHttpException('The requested property does not exist.');
        }

        // 3. Handle Form Submission
        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                // Automatically link to parent property
                $model->property_id = $property->id;

                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->getSession()->setFlash('success', "Unit Cluster '{$model->name}' created for {$property->name}.");
                    
                    // Redirecting back to the Units View for this specific property
                    return $this->redirect(['view', 'id' => $property->slug]);
                } else {
                    $transaction->rollBack();
                    // Flash the specific model errors if validation fails
                    Yii::$app->session->setFlash('danger', 'Validation Error: ' . implode(', ', $model->getFirstErrors()));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('danger', 'System Error: ' . $e->getMessage());
            }
        }

        return $this->render('property/_cluster_form', [
            'model' => $model,
            'property' => $property
        ]);
    }


    public function actionManageRoom()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('rooms');
      
        
    }
    public function actionViewRooms($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $unit = UnitCluster::findOne(['slug'=>$id]);
        $property = Property::findOne(['id'=>$unit->property_id]);
        $model = Rooms::find()->where(['unit_cluster_id' => $unit->id])->all();

        return $this->render('property/manage_room',[
            'unit' => $unit,
            'model' => $model,
            'property' => $property
        ]);
      
        
    }
    public function actionAddRooms($id)
    {
        if (Yii::$app->user->identity->role != 10) {
            throw new NotFoundHttpException('Page Not Found', 403);
        }

        $this->layout = 'admin';
        $unit = UnitCluster::findOne(['slug' => $id]);
        if (!$unit) throw new NotFoundHttpException('Unit not found');
        
        $property = Property::findOne($unit->property_id);
        
        // Initial model for the dynamic form
        $model = [new Rooms()];

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $postData = $post['Rooms'] ?? [];

            
            
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $allSaved = true;
                $errorMessages = [];

                foreach ($postData as $index => $data) {
                    // 1. ALWAYS create a NEW instance inside the loop
                    $room = new Rooms();
                    
                    // 2. Load data manually or via attributes since it's a sub-array
                    $room->attributes = $data;
                    
                    // 3. Set parent relations and defaults
                    $room->unit_cluster_id = $unit->id;
                    $room->status = 'Available';
                    $room->current_occupants = 0; // Ensure this is 0 for new rooms
                    $room->created_at = date('Y-m-d H:i:s');
                    $room->updated_at = date('Y-m-d H:i:s');


                    if (!$room->save()) {                       
                        $allSaved = false;
                        $errorMessages[] = "Room '{$room->room_number}': " . implode(', ', $room->getFirstErrors());
                        break; // Stop loop if one fails
                    }
                }

                if ($allSaved) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', count($postData) . ' Rooms added successfully.');
                    return $this->redirect(['view-rooms', 'id' => $unit->slug]);
                } else {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('danger', 'Save Failed: ' . implode(' | ', $errorMessages));
                }

            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('danger', 'System Error: ' . $e->getMessage());
            }
        }

        return $this->render('property/_add_room_form', [
            'unit' => $unit,
            'model' => $model,
            'property' => $property
        ]);
    }


    public function actionStudentApplications()
    {
        // 1. Security: Super Admin Only
        if (Yii::$app->user->identity->role != 10) {
            throw new \yii\web\ForbiddenHttpException('Access Denied');
        }
        
        $this->layout = 'admin';
        $request = Yii::$app->request;

        // 2. Get Filter Params
        $statusGroup = $request->get('status_group', 'pending'); // pending, waitlist, archive
        $search = $request->get('search');
        $residenceId = $request->get('residence');
        $fundingType = $request->get('funding');

        // 3. Build Query with Eager Loading
        // We join 'studentInfo' so we can search by Name/ID
        // We join properties to show names efficiently
        $query = Applications::find()
            ->joinWith(['studentInfo', 'allocatedProperty', 'property1']);

        // 4. Apply Status Filters (Tabs)
        switch ($statusGroup) {
            case 'waitlist':
                $query->andWhere(['applications.status' => Applications::STATUS_WAITLIST ?? 'waitlist']);
                break;
            case 'archive':
                $query->andWhere(['applications.status' => [Applications::STATUS_REJECTED, Applications::STATUS_CANCELLED]]);
                break;
            case 'pending':
            default:
                // Shows new, processing, review
                $query->andWhere(['applications.status' => [Applications::STATUS_PENDING, Applications::STATUS_REVIEW, 'new']]);
                break;
        }

        // 5. Apply Search Filter (Search inside StudentInfo table)
        if (!empty($search)) {
            $query->andWhere(['or',
                ['like', 'student_info.name', $search],
                ['like', 'student_info.lastname', $search],
                ['like', 'student_info.id_number', $search],
                ['like', 'student_info.student_number', $search],
            ]);
        }

        // 6. Apply Residence Filter
        if (!empty($residenceId) && $residenceId !== 'All') {
            // Check if it matches Allocation OR First Choice
            $query->andWhere(['or',
                ['applications.allocated_id' => $residenceId],
                ['applications.choice_1' => $residenceId]
            ]);
        }

        // 7. Apply Funding Filter (From StudentInfo table)
        if (!empty($fundingType) && $fundingType !== 'All') {
            $query->andWhere(['student_info.funding_type' => $fundingType]);
        }

        // 8. Data Provider
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 15],
            'sort' => [
                'defaultOrder' => ['date_created' => SORT_DESC],
                'attributes' => [
                    'date_created',
                    // Allow sorting by related columns
                    'student_name' => [
                        'asc' => ['student_info.name' => SORT_ASC],
                        'desc' => ['student_info.name' => SORT_DESC],
                    ],
                ]
            ],
        ]);

        // 9. Get Counts for Tabs
        $countPending = Applications::find()->where(['status' => [Applications::STATUS_PENDING, Applications::STATUS_REVIEW, 'new']])->count();
        $countWaitlist = Applications::find()->where(['status' => 'waitlist'])->count();

        return $this->render('applications', [
            'dataProvider' => $dataProvider,
            'statusGroup' => $statusGroup,
            'search' => $search,
            'countPending' => $countPending,
            'countWaitlist' => $countWaitlist,
            'residences' => Property::find()->select(['name', 'id'])->indexBy('id')->column(), // For dropdown
        ]);
    }

    public function actionViewApplication($id)
    {
        $this->layout = 'admin';
        
        // 1. Find Model
        $model = Applications::findOne($id);
        
        // 2. Security Check
        $currentUser = Yii::$app->user->identity;
        
        // Allow if ADMIN (10) OR if it is the Student's (30) OWN application
        if ($currentUser->role != 10 && $model->user_id != $currentUser->id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to view this application.');
        }

        // 3. Fetch Related Data (Documents)
        $documents = \app\models\Documents::find()
            ->where(['application_id' => $model->id])
            ->all();

        return $this->render('view', [
            'model' => $model,
            'student' => $model->studentInfo, // Assumes getStudentInfo() relation exists
            'documents' => $documents,
            'isAdmin' => ($currentUser->role == 10),
        ]);
    }
    public function actionActiveLeases()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('leases');
      
        
    }
    public function actionMaintenance()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('maintenance');
      
        
    }
    public function actionAsset()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('asset');
      
        
    }
    public function actionManagersIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('manager');
      
        
    }
    public function actionStudentsIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('student');
      
        
    }
    public function actionGeneralConfigurations()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('settings/general');
      
        
    }
    public function actionAudit()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        return $this->render('settings/audit');
      
        
    }


    public function actionAdminProfile()
    {
        $this->layout = 'admin';
        
        $user = User::findOne(\Yii::$app->user->id);
        $userinfo = UserInfo::findOne(['user_id' => \Yii::$app->user->id]);
        
        if ( Yii::$app->request->post() ) {
            $user->load(Yii::$app->request->post());
            $userinfo->load(Yii::$app->request->post());
            
            $user->username = $user->email;
            
            $user->save();
            $userinfo->save();
            
            Yii::$app->getSession()->setFlash('success', 'Details Updated.');
            return $this->redirect(['profile']);
        }
        
        return $this->render('users/profile', [
            'user' => $user,
            'userinfo' => $userinfo,
        ]);
       
    } 
    
    
    /*   ***********************************************************************************************  */
    /* User Section Actions */    
    
    public function actionChangePassword(){

        $this->layout = 'admin';       
        
        $model = new \frontend\models\ResetPasswordFormAdmin(NULL);
        
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            $temp = Yii::$app->request->post();
            $user = User::findOne(\Yii::$app->user->id);
            
            Yii::$app->getSession()->setFlash('success', 'New password was saved.');
            if($user->role == 10){
                return $this->redirect(['admin-index']);            
            }
        }

        return $this->render('users/resetPassword', [
            'model' => $model,
        ]);
    }
    public function actionChangeuserpassword($id){

            $this->layout = 'admin';        
        
        $info = UserInfo::findOne(['user_id'=>$id]);
        if(!empty($info)){
            $model = new \frontend\models\ResetPasswordFormAdmin(NULL,NULL,$info->user_id);
            if (Yii::$app->request->isAjax){
                Yii::$app->response->format = 'json';
                $model->load(Yii::$app->request->post());

                return \kartik\widgets\ActiveForm::validate($model);
            }
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
                $temp = Yii::$app->request->post();
                $user = User::findOne($info->user_id);
                $user->save(false);

                Yii::$app->getSession()->setFlash('success', 'New password was saved.');

                if($user->role == 10){
                    return $this->redirect(['admin-index']);
                }
            }

            return $this->render('users/resetPassword', [
                'model' => $model,
            ]);
        }
    }
    
    
    public function actionAdminIndex()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $searchModel = new UserSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search2($params);

        return $this->render('user_admin/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionAdminCreate()
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        $model = new \frontend\models\SignupForm2();
        $model2 = new UserInfo();
        
        if ( Yii::$app->request->post() ) {
            $model->load(Yii::$app->request->post());
            $model->test = strtolower($model->test);
            $model2->load(Yii::$app->request->post());
            
            $model->status = 10;
            
            
            if( $user = $model->signup($model->role, $model->status) ){
                $model2->user_id = $user->id;

                $model2->save();

                /*$email = new \frontend\models\Mails();
                $return = $email->sendEmail(44, 1);*/

                Yii::$app->getSession()->setFlash('success', 'User Saved.');
                return $this->redirect(['dashboard']);
            }
            
        }

        return $this->render('users/admin/create', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }
    public function actionAdminUpdate($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $model2 = UserInfo::findOne(['user_id'=>$id]);
        $model = User::findOne(['id'=>$model2->user_id]);
        $model2->scenario = 'adminsave';

        if ( Yii::$app->request->post() ) {
            $model->load(Yii::$app->request->post());
            $model->email = strtolower($model->email);
            $model2->load(Yii::$app->request->post());
            if($id != 1){
                if($model->statusselect == 1){
                    $model->status = 10;
                }else{
                    $model->status = 20;
                }
            }else{
                $model->status = 10;
            }
            
            
            if( $model->save() ){
                $model2->save(false);
                Yii::$app->getSession()->setFlash('success', 'Admin Updated.');
                return $this->redirect(['admin-index']);
            }
        }
        
        return $this->render('user_admin/update', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }

    public function actionAdminDelete($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        $info = UserInfo::findOne(['user_id'=>$id]);
        if(!empty($info)){
            $model = User::findOne(['id'=>$info->user_id]);
            if(!empty($model)){
                $info = UserInfo::findOne(['user_id' => $model->id]);

                if($id != 1){
                    /*$email = new \frontend\models\Mails();
                    if($model->role == 10){
                        $return = $email->sendEmail(42, 1);
                    }
                    if($model->role == 20){
                        $return = $email->sendEmail(41, 1);
                    }
                    if($model->role == 30 || $model->role == 40){
                        $return = $email->sendEmail(40, 1);
                    }*/
                    $info->delete();
                    $model->delete();
                }else{
                    Yii::$app->getSession()->setFlash('warning', 'Cannot Delete Main User.');
                }
            }
        }

        return $this->redirect(['admin-index']);
    }
    public function actionDisableAccount($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $user = User::findOne(['id' => $id]);
        $user->status = 20;

        if($user->save(false)){        
            Yii::$app->getSession()->setFlash('success', 'Account Has Been Successfully Disabled.');
        }else{
            Yii::$app->getSession()->setFlash('warning', 'Failed To Disable User Account.');   
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);

    }
    public function actionEnableAccount($id)
    {
        if(Yii::$app->user->identity->role == 10){
            $this->layout = 'admin';
        }else{
            throw new NotFoundHttpException('Page Not Found', 403);
        }
        
        $user = User::findOne(['id' => $id]);
        $user->status = 10;

        if($user->save(false)){        
            Yii::$app->getSession()->setFlash('success', 'Account Has Been Successfully Enabled.');
        }else{
            Yii::$app->getSession()->setFlash('warning', 'Failed To Enable User Account.');   
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);

    }
   
}

// 