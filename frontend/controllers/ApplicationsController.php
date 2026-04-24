<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Applications;
use app\models\search\ApplicationsSearch;
use app\models\StudentInfo;
use app\models\Documents;
use yii\web\UploadedFile;


class ApplicationsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Logged-in students only
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Shows the application record for the CURRENT academic year.
     */
    public function actionIndex()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;
        
        // 1. Get the configured intake year (Default to actual year if not set)
        $currentYear = Yii::$app->params['current_intake_year'] ?? date('Y');

        // 2. Look for an application for THIS specific year
        $model = Applications::findOne([
            'user_id' => $userId, 
            'academic_year' => $currentYear
        ]);

        if (!$model) {
            // If they have no app for 2026, send them to create one
            return $this->redirect(['create']);
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionView($id)
    {
        $this->layout = 'admin';
        $model = $this->findModel($id);
        
        // Security: Ensure students can only view their own record
        if ($model->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('Access denied.');
        }

        $studentInfo = StudentInfo::findOne(['user_id' => $model->user_id]);       

        return $this->render('view', [
            'model' => $model,
            'studentInfo' => $studentInfo
        ]);
    }

    /**
     * Creates or Loads the single application for the CURRENT cycle.
     */
    public function actionCreate()
    {
        $this->layout = 'admin'; 
        $userId = Yii::$app->user->id;
        
        // --- SENIOR LOGIC: YEARLY CYCLES ---
        $currentYear = Yii::$app->params['current_intake_year'] ?? date('Y');

        // Check if application already exists for THIS YEAR
        $model = Applications::findOne([
            'user_id' => $userId, 
            'academic_year' => $currentYear
        ]);
        
        // If found and active, stop them from creating a duplicate
        if ($model && $model->status !== Applications::STATUS_CANCELLED) {
            Yii::$app->session->setFlash('info', "You already have an active application for the {$currentYear} academic year.");
            return $this->redirect(['status']);
        }

        // If not found, start a fresh one for this year
        if (!$model) {
            $model = new Applications();
            $model->user_id = $userId;
            $model->academic_year = $currentYear; // Lock the year
        }

        $studentModel = StudentInfo::findOne(['user_id' => $userId]) ?: new StudentInfo(['user_id' => $userId]);
        $studentModel->scenario = StudentInfo::SCENARIO_APPLICATION;

        if ($this->request->isPost) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $post = $this->request->post();
                
                if ($model->load($post) && $studentModel->load($post)) {
                    
                    // SECURITY: Force these values again to prevent tampering
                    $model->user_id = $userId;
                    $model->academic_year = $currentYear; 
                    $model->status = Applications::STATUS_PENDING; 

                    if ($model->validate() && $studentModel->validate()) {
                        if ($studentModel->save(false) && $model->save(false)) {
                            $transaction->commit();
                            $email = new \frontend\models\Mails();
                            $email->sendApplicationEmail(6, $userId);
                            Yii::$app->session->setFlash('success', "Application submitted for {$currentYear}!");
                            return $this->redirect(['status']);
                        }
                    }
                    
                    $transaction->rollBack();

                    if ($model->hasErrors('choice_1')) {
                        Yii::$app->session->setFlash('danger', $model->getFirstError('choice_1'));
                    } else if ($model->hasErrors('academic_year')) {
                         // Catches the "Unique" error if they somehow double-submit
                        Yii::$app->session->setFlash('danger', $model->getFirstError('academic_year'));
                    } else {
                        Yii::$app->session->setFlash('danger', 'Please correct the highlighted errors in the form.');
                    }
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::error("Application Error: " . $e->getMessage());
                Yii::$app->session->setFlash('danger', 'A system error occurred. Please try again.');
            }
        }

        return $this->render('create', [
            'model' => $model,
            'studentModel' => $studentModel, 
            'currentYear' => $currentYear,
        ]);
    }

    /**
     * Shows the status of the LATEST application (Current Year).
     */
    public function actionStatus()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;

        // Fetch the latest application (Highest Year)
        $model = Applications::find()
            ->where(['user_id' => $userId])
            ->orderBy(['academic_year' => SORT_DESC, 'id' => SORT_DESC])
            ->one();

        if (!$model) {
            Yii::$app->session->setFlash('info', 'No active application found. Please start a new one.');
            return $this->redirect(['create']);
        }

        return $this->render('status', [
            'model' => $model, 
        ]);
    }
    
    public function actionUpdate($id)
    {
        $this->layout = 'admin';
        $model = $this->findModel($id);
        $userId = Yii::$app->user->id;
        
        // 1. Fetch the missing variables required by _form.php
        $currentYear = $model->academic_year; // Use the year from the model
        $studentModel = StudentInfo::findOne(['user_id' => $userId]);

        // Safety check if student info is missing
        if (!$studentModel) {
            $studentModel = new StudentInfo(['user_id' => $userId]);
        }

        // 2. Security Checks
        if ($model->user_id !== $userId) {
            throw new NotFoundHttpException('Access denied.');
        }

        if ($model->status !== Applications::STATUS_PENDING) {
            Yii::$app->session->setFlash('warning', 'You cannot edit an application that is already under review.');
            return $this->redirect(['status']);
        }

        // 3. Process Form Submission
        if ($this->request->isPost) {
            // Load data into both models
            $appLoaded = $model->load($this->request->post());
            $studentLoaded = $studentModel->load($this->request->post());

            if ($appLoaded && $studentLoaded) {
                // Validate both
                $isValidApp = $model->validate();
                $isValidStudent = $studentModel->validate();

                if ($isValidApp && $isValidStudent) {
                    $model->save(false);
                    $studentModel->save(false);

                    Yii::$app->session->setFlash('success', 'Application & Profile preferences updated.');
                    return $this->redirect(['status']);
                }
            }
        }

        // 4. Pass ALL variables to the view
        return $this->render('update', [
            'model' => $model,
            'studentModel' => $studentModel, 
            'currentYear' => $currentYear,   
        ]);
    }
    
    public function actionDocuments($id)
    {
        $this->layout = 'admin';
        $appModel = $this->findModel($id);
        
        if ($appModel->user_id !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Access denied.');
        }

        $postData = $this->request->post('Documents');
        $docType = $postData['type'] ?? null;
        $documentModel = new Documents();

        if ($docType) {
            $existing = Documents::findOne(['application_id' => $appModel->id, 'type' => $docType]);
            if ($existing) {
                $documentModel = $existing;
            }
        }

        if ($this->request->isPost) {
            // 1. Get Instance into 'attachment'
            $uploadedFile = \yii\web\UploadedFile::getInstance($documentModel, 'attachment');
            $documentModel->attachment = $uploadedFile;

            // 2. Validate
            if ($documentModel->attachment && $docType && $documentModel->validate(['attachment'])) {
                
                if (!$documentModel->isNewRecord && $documentModel->status === Documents::STATUS_VERIFIED) {
                    Yii::$app->session->setFlash('danger', 'This document is verified and cannot be changed.');
                    return $this->refresh();
                }

                // 3. Save to Disk
                $ext = $documentModel->attachment->extension;
                $newFileName = $appModel->id . '_' . $docType . '_' . time() . '.' . $ext;
                $uploadPath = Yii::getAlias('@webroot/uploads/documents/');
                
                if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);

                // Delete old file
                if (!$documentModel->isNewRecord && file_exists(Yii::getAlias('@webroot/' . $documentModel->file_path))) {
                    @unlink(Yii::getAlias('@webroot/' . $documentModel->file_path));
                }

                if ($documentModel->attachment->saveAs($uploadPath . $newFileName)) {
                    
                    $documentModel->user_id = Yii::$app->user->id;
                    $documentModel->application_id = $appModel->id;
                    $documentModel->type = $docType;
                    
                    // MAPPING TO YOUR DB COLUMNS
                    $documentModel->file_path = 'uploads/documents/' . $newFileName;
                    $documentModel->file_name = $uploadedFile->name; // Save original name (e.g. "ID_Scan.pdf")
                    
                    $documentModel->status = Documents::STATUS_PENDING;
                    
                    if ($documentModel->save(false)) {
                        Yii::$app->session->setFlash('success', 'Document uploaded successfully!');
                        return $this->refresh();
                    }
                }
            } else {
                $errors = implode('<br>', $documentModel->getFirstErrors());
                Yii::$app->session->setFlash('danger', 'Upload failed: ' . $errors);
            }
        }

        $existingDocs = Documents::find()
            ->where(['application_id' => $appModel->id])
            ->indexBy('type')
            ->all();

        return $this->render('upload', [
            'appModel' => $appModel,
            'documentModel' => new Documents(),
            'existingDocs' => $existingDocs,
        ]);
    }

    public function actionDownloadDoc($id)
    {
        $doc = Documents::findOne($id);
        if (!$doc || $doc->user_id !== Yii::$app->user->id) {
            throw new \yii\web\NotFoundHttpException('Document not found.');
        }
        return Yii::$app->response->sendFile(Yii::getAlias('@webroot/' . $doc->file_path), $doc->file_name);
    }

    /**
     * Display a PDF document in the browser.
     */
    public function actionViewDoc($id)
    {
        // 1. Find Document Record
        $doc = \app\models\Documents::findOne($id);
        if (!$doc) {
            throw new \yii\web\NotFoundHttpException('Document not found.');
        }

        // 2. Security Check (Admin OR Owner)
        $currentUser = Yii::$app->user->identity;
        if ($currentUser->role != 10 && $doc->user_id != $currentUser->id) {
            throw new \yii\web\ForbiddenHttpException('Access Denied.');
        }

        // 3. Verify File Exists on Server
        // Assuming file_path is relative to webroot, e.g., 'uploads/docs/file.pdf'
        $filePath = Yii::getAlias('@webroot') . '/' . $doc->file_path;

        if (!file_exists($filePath)) {
            throw new \yii\web\NotFoundHttpException('File does not exist on server.');
        }

        // 4. Serve File Inline (Browser will render PDF)
        return Yii::$app->response->sendFile($filePath, $doc->file_name, [
            'inline' => true, // This is key: 'true' = View, 'false' = Download
            'mimeType' => 'application/pdf' // Force PDF mime type
        ]);
    }

    public function actionLeases()
    {
        $this->layout = 'admin';
        $userId = Yii::$app->user->id;
        $currentYear = Yii::$app->params['current_intake_year'] ?? date('Y');

        // Find the approved application for this year
        $model = Applications::find()
            ->where(['user_id' => $userId, 'academic_year' => $currentYear])
            ->andWhere(['status' => [Applications::STATUS_APPROVED, 'offer_sent']]) // Only show if offered/approved
            ->one();

        if (!$model) {
            Yii::$app->session->setFlash('warning', 'No lease agreements found. You must be offered a room first.');
            return $this->redirect(['status']);
        }

        return $this->render('leases', [
            'model' => $model,
        ]);
    }

    public function actionSignLease($id)
    {
        $model = $this->findModel($id);
        if ($model->user_id !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Access denied.');
        }

        if ($this->request->isPost) {
            // Digital Signature Logic
            $model->lease_status = 'signed'; // You might need to add this column to your DB
            $model->status = Applications::STATUS_APPROVED; // Finalize approval
            $model->date_updated = new \yii\db\Expression('NOW()');
            
            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Lease signed successfully! Welcome to Indalo.');
                return $this->redirect(['leases']);
            }
        }
        return $this->redirect(['leases']);
    }
    // Add the Delete (Cancel) action we discussed
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->user_id !== Yii::$app->user->id) {
            throw new NotFoundHttpException('Access denied.');
        }

        // Soft Delete
        $model->status = Applications::STATUS_CANCELLED;
        if($model->save(false)) {
             Yii::$app->session->setFlash('success', 'Application cancelled.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Applications::findOne(['id' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}