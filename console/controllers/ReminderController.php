<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use console\models\Applications;
use cnnsole\models\Documents;
use yii\db\Expression;

class ReminderController extends Controller
{
    /**
     * Run via command line: php yii reminder/documents
     */
    public function actionDocuments()
    {
        echo "--- Starting Document Reminder Job ---\n";

        // CONFIGURATION
        $daysSinceApplied = 5;   // Give them 3 days to do it themselves first
        $daysBetweenReminders = 5; // Don't spam: wait 3 days between emails

        // DATE CALCULATIONS
        $gracePeriodDate = date('Y-m-d H:i:s', strtotime("-{$daysSinceApplied} days"));
        $spamProtectionDate = date('Y-m-d H:i:s', strtotime("-{$daysBetweenReminders} days"));

        // 1. FIND CANDIDATES
        // - Status is 'new' or 'waitlist'
        // - Created more than 3 days ago
        // - Reminder is either NEVER sent (null) OR sent more than 3 days ago
        $query = Applications::find()
            ->where(['status' => ['pending', 'waitlist', 'processing']])
            ->andWhere(['<', 'date_created', $gracePeriodDate])
            ->andWhere(['or', 
                ['last_reminder_at' => null], 
                ['<', 'last_reminder_at', $spamProtectionDate]
            ]);

        $count = 0;

        foreach ($query->each(20) as $app) {
            
            // 2. CHECK: Do they actually have missing docs?
            if ($this->hasMissingDocs($app)) {
                
                // 3. SEND EMAIL
                if ($this->sendEmail($app)) {
                    echo " > Emailed: App #{$app->id} ({$app->user->email})\n";
                    
                    // 4. UPDATE DATABASE (The "Quick" Part)
                    $app->last_reminder_at = new Expression('NOW()');
                    $app->save(false); // Skip validation for speed
                    $count++;
                } else {
                    echo " ! Failed to email: App #{$app->id}\n";
                }
            }
        }

        echo "--- Job Complete. Sent {$count} reminders. ---\n";
    }

    /**
     * Logic to check if required docs are missing
     */
    private function hasMissingDocs($app)
    {
        // Required Types (Match your logic)
        $required = [
            Documents::TYPE_ID,
            Documents::TYPE_RESIDENCE,
            Documents::TYPE_FUNDING
        ];

        // Get what they have already uploaded
        $uploaded = Documents::find()
            ->select('type')
            ->where(['application_id' => $app->id])
            ->column();

        // If any required doc is NOT in the uploaded array, return true (missing!)
        foreach ($required as $req) {
            if (!in_array($req, $uploaded)) {
                return true; 
            }
        }

        return false; // All good
    }

    /**
     * Send the actual email
     */
    private function sendEmail($app)
    {
        $student = $app->studentInfo;
        
        return Yii::$app->mailer->compose()
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['siteName']])
            ->setTo($app->user->email)
            ->setSubject('Reminder: Outstanding Documents for ' . $app->academic_year)
            ->setHtmlBody("
                <p>Hi {$student->name},</p>
                <p>We are processing your application for the <strong>{$app->academic_year}</strong> intake, but we are missing some required documents.</p>
                <p>Please log in to your student portal and upload:</p>
                <ul>
                    <li>ID / Passport Copy</li>
                    <li>Proof of Residence</li>
                    <li>Proof of Funding</li>
                </ul>
                <p><a href='" . Yii::$app->urlManager->createAbsoluteUrl(['site/login']) . "'>Click here to login and upload</a></p>
                <p>Thank you,<br>Admissions Team</p>
            ")
            ->send();
    }
}