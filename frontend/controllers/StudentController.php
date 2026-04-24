<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/* Models */
use common\models\User;
use app\models\StudentInfo;
use app\models\Applications;
use app\models\UserInfo; // Assuming this is used for Admin/Managers
use app\models\SysSettings;
use frontend\models\SignupForm2;
use frontend\models\ResetPasswordFormAdmin;
use app\models\search\UserSearch; // Ensure you have this model
use app\models\search\UserInfoSearch; // Ensure you have this model

/**
 * StudentController implements CRUD actions and Student Portal features.
 */
class StudentController extends Controller
{
    /**
     * SECURITY: Access Control Filter (ACF)
     * This replaces all manual "if role == x" checks in your functions.
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    // RULE 1: Actions for STUDENTS (Role 30)
                    [
                        'actions' => [
                            'dashboard', 
                            'room-info', 
                            'digital-lease', 
                            'maintenance', 
                            'tickets', 
                            'create-ticket', 
                            'events', 
                            'student-profile',
                            'change-student-password'
                        ],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->role == 30;
                        }
                    ],
                    // RULE 2: Actions for ADMINS (Role 10)
                    [
                        'actions' => [
                            'admin-index', 
                            'admin-create', // Allowed (GET to view, POST to save)
                            'admin-update', // Allowed (GET to view, POST to save)
                            'admin-delete', // STRICTLY POST (Defined in VerbFilter below)
                            'change-password', 
                            'changeuserpassword'
                        ],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->role == 10;
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    throw new ForbiddenHttpException('You are not allowed to access this page.');
                }
            ],
            
            // SECURITY: VerbFilter
            // We strictly block GET requests for actions that assume a "Command" nature
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['POST'],       // Standard Security
                    'delete' => ['POST'],       // Standard Security
                    'admin-delete' => ['POST'], // Critical: Prevents deletion via link clicking
                    
                    // NOTE: 'admin-create' and 'admin-update' are NOT listed here
                    // because they require GET to render the HTML form.
                ],
            ],
        ];
    }

    /**
     * Session Timeout & Global Checks
     */
    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            if (!Yii::$app->user->isGuest) {
                $session = Yii::$app->getSession();
                $settings = SysSettings::findOne(1);
                
                $authTime = (!empty($settings->inactive_time)) ? (int)$settings->inactive_time * 60 : 3600;
                Yii::$app->user->authTimeout = $authTime;
                
                $timeToLogout = $session->get(Yii::$app->user->authTimeoutParam);
                if ($timeToLogout && $timeToLogout <= time()) {
                    Yii::$app->user->logout();
                    $this->redirect(['site/login']);
                    return false; // Security Fix: Stop execution immediately
                }

                if (Yii::$app->user->authTimeout !== null) {
                    $session->set(Yii::$app->user->authTimeoutParam, time() + Yii::$app->user->authTimeout);
                }
            } else {
                $this->redirect(['site/login']);
                return false; // Security Fix: Stop execution immediately
            }
            return true;
        }
        return false;
    }

    /* ================================================================================================= */
    /* STUDENT AREA ACTIONS                                         */
    /* ================================================================================================= */

    public function actionDashboard()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;
        $currentYear = Yii::$app->params['current_intake_year'] ?? date('Y');

        $userinfo = StudentInfo::findOne(['user_id' => $userId]);
        
        $application = Applications::find()
            ->where(['user_id' => $userId])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        return $this->render('index', [
            'userinfo' => $userinfo,
            'application' => $application,
            'currentYear' => $currentYear,
        ]);     
    }

    public function actionRoomInfo()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;

        // Fetch the active application
        $application = Applications::find()
            ->where(['user_id' => $userId])
            // ->andWhere(['status' => 'approved']) 
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if (!$application) {
            Yii::$app->session->setFlash('warning', 'You do not have an active room allocation yet.');
            return $this->redirect(['dashboard']);
        }

        return $this->render('room', [
            'application' => $application,
            'room' => $application->room, // Assuming relation exists
            'property' => $application->allocatedProperty // Assuming relation exists
        ]);     
    }

    /**
     * View and Sign Digital Lease.
     * SECURITY: Ensures user is looking at their own lease.
     */
    public function actionDigitalLease()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;

        $application = Applications::find()
            ->where(['user_id' => $userId])
            ->andWhere(['status' => ['approved', 'offer_sent']])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if (!$application) {
            Yii::$app->session->setFlash('info', 'No lease agreement generated yet.');
            return $this->redirect(['dashboard']);
        }

        return $this->render('lease', [
            'application' => $application,
        ]);     
    }

    /**
     * Create and View Maintenance Requests.
     * SECURITY: Force user_id assignment.
     */
    public function actionMaintenance()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;
        
        $model = new Maintenance();

        // Handle Form Submission
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // SECURITY: Force the User ID (Do not trust POST data)
                $model->user_id = $userId;
                $model->status = 'pending'; // Default status
                $model->date_reported = new \yii\db\Expression('NOW()');

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Maintenance request logged successfully.');
                    return $this->refresh();
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to submit request. Please check the form.');
                }
            }
        }

        // Fetch existing history for the list view
        $dataProvider = new ActiveDataProvider([
            'query' => Maintenance::find()->where(['user_id' => $userId])->orderBy(['date_reported' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('maintenance', [
            'model' => $model,
            'dataProvider' => $dataProvider
        ]);     
    }

    /**
     * List Support Tickets.
     */
    public function actionTickets()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;

        $dataProvider = new ActiveDataProvider([
            'query' => Ticket::find()->where(['created_by' => $userId])->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('tickets', [
            'dataProvider' => $dataProvider
        ]);     
    }

    /**
     * Create a new Support Ticket.
     * SECURITY: Validates input and forces user ownership.
     */
    public function actionCreateTicket()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;

        $model = new Ticket();
        // Fetch StudentInfo for context (e.g. putting student number in the ticket body automatically)
        $userinfo = StudentInfo::findOne(['user_id' => $userId]);

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // SECURITY: Server-side assignment
                $model->created_by = $userId;
                $model->status = 'open';
                $model->created_at = new \yii\db\Expression('NOW()');

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Support ticket created. We will contact you shortly.');
                    return $this->redirect(['tickets']);
                } else {
                    Yii::$app->session->setFlash('error', 'Could not create ticket. Please check your input.');
                }
            }
        }
        
        return $this->render('new_ticket', [
            'model' => $model,
            'userinfo' => $userinfo
        ]);     
    }

    /**
     * View Events Calendar.
     */
    public function actionEvents()
    {
        $this->layout = 'admin';
        
        // You might want to filter events by the student's residence later
        // $residenceId = ... get from application ...
        // $events = Events::find()->where(['residence_id' => $residenceId])...

        return $this->render('events');     
    }

    public function actionStudentProfile()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;
        
        // Strict ownership check
        $user = User::findOne($userId);
        $userinfo = StudentInfo::findOne(['user_id' => $userId]);

        if (!$user || !$userinfo) {
            throw new NotFoundHttpException('User profile not found.');
        }

        $userinfo->scenario = StudentInfo::SCENARIO_PROFILE_UPDATE;

        if ($this->request->isPost) {
            // Load and Validate logic (Same as before but with error logging fix)
            $user->load($this->request->post());
            $userinfo->load($this->request->post());
            $user->username = $user->email;

            if ($user->validate() && $userinfo->validate()) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($user->save(false) && $userinfo->save(false)) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Profile updated successfully.');
                        return $this->redirect(['student-profile']);
                    } else {
                        throw new \Exception('Failed to save data.');
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    // Security Fix: Log raw error, show generic error to user
                    Yii::error("Profile Update Failed for User $userId: " . $e->getMessage(), __METHOD__);
                    Yii::$app->session->setFlash('error', 'An error occurred while saving your profile. Please try again.');
                }
            }
        }

        return $this->render('profile', [
            'user' => $user,
            'userinfo' => $userinfo,
        ]);
    }

    /* ================================================================================================= */
    /* ADMIN ACTIONS (MANAGING STUDENTS)                                  */
    /* ================================================================================================= */
    
    /**
     * Helper to enforce IDOR protection.
     * Ensures the ID belongs to a STUDENT (Role 30).
     */
    protected function findStudentUser($id)
    {
        $user = User::findOne($id);
        if ($user === null) {
            throw new NotFoundHttpException('The requested student does not exist.');
        }
        // Security Fix: Prevent Admin from editing other Admins/Managers via Student actions
        if ($user->role != 30) {
             Yii::warning("Admin User " . Yii::$app->user->id . " tried to access Non-Student ID $id via Student Controller", __METHOD__);
             throw new ForbiddenHttpException('This record does not belong to a student.');
        }
        return $user;
    }

    public function actionAdminIndex()
    {
        $this->layout = 'admin';
        $searchModel = new UserSearch();
        $params = Yii::$app->request->queryParams;
        $params['UserSearch']['role'] = 30; // Force filtering by Student Role
        
        $dataProvider = $searchModel->search2($params);

        return $this->render('user_admin/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionAdminCreate()
    {
        $this->layout = 'admin';
        $model = new SignupForm2();
        $model2 = new StudentInfo(); 
        
        if ($model->load(Yii::$app->request->post()) && $model2->load(Yii::$app->request->post())) {
            
            // Input Sanitization
            $model->test = strtolower(trim($model->test)); // assuming 'test' is email/username
            $model->status = 10;
            $model->role = 30; // Security Fix: Force Role to Student (30)
            
            // Validate First
            if ($model->validate() && $model2->validate()) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    // Logic from SignupForm to create user
                    if ($user = $model->signup($model->role, $model->status)) {
                        $model2->user_id = $user->id;
                        if ($model2->save(false)) { // Validated above
                            $transaction->commit();
                            Yii::$app->session->setFlash('success', 'Student Created Successfully.');
                            return $this->redirect(['admin-index']);
                        }
                    }
                    throw new \Exception("Failed to save student record.");
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error("Admin Create Student Failed: " . $e->getMessage(), __METHOD__);
                    Yii::$app->session->setFlash('error', 'System error: Could not create student.');
                }
            } else {
                 Yii::$app->session->setFlash('error', 'Validation failed. Please check inputs.');
            }
        }

        return $this->render('users/admin/create', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }

    public function actionAdminUpdate($id)
    {
        $this->layout = 'admin';
        
        // Security Fix: Use helper to ensure ID belongs to a Student
        $model = $this->findStudentUser($id);
        $model2 = StudentInfo::findOne(['user_id' => $id]);
        
        if (!$model2) {
             // If User exists (role 30) but StudentInfo is missing, create a blank one to avoid crash
             $model2 = new StudentInfo();
             $model2->user_id = $id;
        }

        if ($model->load(Yii::$app->request->post()) && $model2->load(Yii::$app->request->post())) {
            
            $model->email = strtolower(trim($model->email));
            
            // Validate First
            $validUser = $model->validate();
            $validInfo = $model2->validate();

            if ($validUser && $validInfo) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if ($model->save(false) && $model2->save(false)) {
                        $transaction->commit();
                        Yii::$app->session->setFlash('success', 'Student Updated Successfully.');
                        return $this->redirect(['admin-index']);
                    } else {
                        throw new \Exception('Save returned false.');
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                    Yii::error("Admin Update Student $id Failed: " . $e->getMessage(), __METHOD__);
                    Yii::$app->session->setFlash('error', 'Update failed due to a system error.');
                }
            }
        }
        
        return $this->render('user_admin/update', [
            'model' => $model,
            'model2' => $model2,
        ]);
    }

    public function actionAdminDelete($id)
    {
        // This action is strictly POST via VerbFilter
        $this->layout = 'admin';
        
        // Security Fix: Ensure target is a Student
        $user = $this->findStudentUser($id);
        $info = StudentInfo::findOne(['user_id' => $id]);

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($info) $info->delete();
            $user->delete();
            
            $transaction->commit();
            Yii::$app->session->setFlash('success', 'Student deleted successfully.');
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error("Delete Student $id Failed: " . $e->getMessage(), __METHOD__);
            Yii::$app->session->setFlash('error', 'Error deleting student.');
        }

        return $this->redirect(['admin-index']);
    }

    public function actionChangeStudentPassword($id)
    {
        $this->layout = 'admin';

        // Security Fix: Ensure target is a Student
        $user = $this->findStudentUser($id);
        
        $model = new \frontend\models\ResetPasswordFormAdmin(NULL);
        
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            $temp = Yii::$app->request->post();
            $user = User::findOne(\Yii::$app->user->id);
            
            Yii::$app->getSession()->setFlash('success', 'New password was saved.');
            if($user->role == 10){
                return $this->redirect(['admin-index']);            
            }
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }
}