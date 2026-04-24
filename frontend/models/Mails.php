<?php
namespace frontend\models;

use common\models\User;
use yii\base\Model;
use app\models\StudentInfo;
use app\models\EmailText;
use app\models\SysSettings;
use app\models\Applications;
use Yii;

/**
 * Password reset request form
 */
class Mails extends Model
{
    public $mailid;
    public $userid;
    public $fileid;
   

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['mailid', 'userid'], 'required'],
            [['fileid'], 'string'],
        ];
    }

    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return boolean whether the email was send
     */
   
    public function sendEmail($mailid,$userid)
    {       
        $user = User::findOne($userid);
        if(empty($user)){
            return false;
        }
        $userinfo = StudentInfo::findOne(['user_id' => $userid]);
        if(empty($userinfo)){
            return false;
        }
        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)){
            return false;
        }
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view,[
            'user'    =>  $user,
            'userinfo'    =>  $userinfo,
            'emailtxt'    =>  $emailtxt,
        ]);
        
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        
        $send = \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']]);
        $send->setTo($user->email);
        $send->setSubject($subject);
        $send->setHtmlBody($message);

        $return = $send->send();
        return $return;
        
    }
    

    public function sendPassEmail($mailid,$userid)
    {
        $user = User::findOne($userid);
        if(empty($user)){
            return false;
        }
        $userinfo = StudentInfo::findOne(['user_id' => $user->id]);
        if(empty($userinfo)){
            return false;
        }
        $emailtxt = EmailText::findOne($mailid);
        if(empty($emailtxt)){
            return false;
        }

        $resetLink = \Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]);
        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view,[
            'user'    =>  $user,
            'userinfo'    =>  $userinfo,
            'resetLink'    =>  $resetLink,
            'emailtxt'    =>  $emailtxt,
        ]);
        
        $subject = str_replace('[[sitename]]', \Yii::$app->params['siteName'], $emailtxt->email_subject);
        
        return \Yii::$app->mailer->compose()
            ->setFrom([\Yii::$app->params['websiteEmail'] => \Yii::$app->params['siteName']])
            ->setTo([$user->email])
            ->setSubject($subject)
            ->setHtmlBody($message)
            ->send();
        
    }
    public function sendApplicationEmail($mailid,$userid)
    {
        // 1. Validation: User & Profile
        $user = User::findOne($userid);
        $userinfo = StudentInfo::findOne(['user_id' => $userid]);

        if (empty($user) || empty($userinfo)) {
            return false;
        }

        // 2. Validation: Email Template
        $emailtxt = EmailText::findOne($mailid);
        if (empty($emailtxt)) {
            return false;
        }

        $application = Applications::find()
        ->where(['user_id' => $user->id])
        ->orderBy(['id' => SORT_DESC]) // Get the most recent one
        ->one();

        if (!$application) {
            // Cannot send confirmation if no application exists
            return false; 
        }

        $message = \Yii::$app->controller->renderPartial('../emails/'.$emailtxt->view,[
            'user'      => $user,
            'userinfo'  => $userinfo,
            'emailtxt'  => $emailtxt,
            'model'     => $application, 
        ]);
        
        $subject = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_subject);
        
        // 6. Send
        try {
            return Yii::$app->mailer->compose()
                ->setFrom([Yii::$app->params['websiteEmail'] => Yii::$app->params['siteName']])
                ->setTo($user->email)
                ->setSubject($subject)
                ->setHtmlBody($message)
                ->send();
        } catch (\Exception $e) {
            Yii::error("Failed to send application email: " . $e->getMessage());
            return false;
        }
        
    }

}