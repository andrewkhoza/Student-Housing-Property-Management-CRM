<!DOCTYPE html>
<?php
// Ensure variables exist to prevent crashes
$url = Yii::$app->params['mainUrl'];
$fullurl = Yii::$app->params['mainUrlFull'];
$subject = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_subject);
$brief = str_replace('[[sitename]]', Yii::$app->params['siteName'], $emailtxt->email_brief);

// Fallback logic for user data if not passed
$userName = (!empty($userinfo) && !empty($userinfo->name)) ? $userinfo->name : "Client";
$userLastname = (!empty($userinfo) && !empty($userinfo->lastname)) ? $userinfo->lastname : "";
$userEmail = (!empty($user) ? $user->email : "");
?>
<html>

<head>
    <title><?= $subject ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <style type="text/css">
    /* CLIENT-SPECIFIC STYLES */
    body,
    table,
    td,
    a {
        -webkit-text-size-adjust: 100%;
        -ms-text-size-adjust: 100%;
    }

    table,
    td {
        mso-table-lspace: 0pt;
        mso-table-rspace: 0pt;
    }

    img {
        -ms-interpolation-mode: bicubic;
        border: 0;
        height: auto;
        line-height: 100%;
        outline: none;
        text-decoration: none;
    }

    table {
        border-collapse: collapse !important;
    }

    body {
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        background-color: #f4f4f4;
    }

    /* iOS BLUE LINKS */
    a[x-apple-data-detectors] {
        color: inherit !important;
        text-decoration: none !important;
        font-size: inherit !important;
        font-family: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
    }

    /* MOBILE STYLES */
    @media screen and (max-width: 525px) {
        .wrapper {
            width: 100% !important;
            max-width: 100% !important;
        }

        .logo img {
            margin: 0 auto !important;
        }

        .img-max {
            max-width: 100% !important;
            width: 100% !important;
            height: auto !important;
        }

        .responsive-table {
            width: 100% !important;
        }

        .padding {
            padding: 10px 5% 15px 5% !important;
        }

        .section-padding {
            padding: 25px 15px 50px 15px !important;
        }

        .mobile-button-container {
            margin: 0 auto;
            width: 100% !important;
        }

        .mobile-button {
            padding: 15px !important;
            border: 0 !important;
            font-size: 16px !important;
            display: block !important;
        }
    }

    /* ANDROID CENTER FIX */
    div[style*="margin: 16px 0;"] {
        margin: 0 !important;
    }
    </style>
</head>

<body style="margin: 0 !important; padding: 0 !important; background-color: #f4f4f4;">

    <div
        style="display: none; font-size: 1px; color: #fefefe; line-height: 1px; font-family: Helvetica, Arial, sans-serif; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        <?= $brief ?>
    </div>

    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td bgcolor="#4B2C60" align="center" style="padding: 20px 15px;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 500px;"
                    class="wrapper">
                    <tr>
                        <td align="center" valign="top" style="padding: 0px 0;" class="logo">
                            <a href="<?= $fullurl ?>" target="_blank">
                                <img alt="Indalo Student Living" src="<?= $fullurl ?>images/logo_email.png" width="150"
                                    style="display: block; font-family: Helvetica, Arial, sans-serif; color: #ffffff; font-size: 16px;"
                                    border="0">
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor="#f4f4f4" align="center" style="padding: 30px 15px 70px 15px;" class="section-padding">
                <table border="0" cellpadding="0" cellspacing="0" width="100%"
                    style="max-width: 600px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);"
                    class="responsive-table">
                    <tr>
                        <td style="padding: 40px 30px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td
                                        style="color: #333333; font-family: Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;">

                                        <?php 
                                            // Process the Shortcodes in the CMS Content
                                            $content = $emailtxt->text;
                                            $content = str_replace('[[sitename]]', Yii::$app->params['siteName'], $content);
                                            // Fix broken image paths from CMS uploads
                                            $content = str_replace('../../uploads/emails/uploads', $fullurl.'uploads/emails/uploads', $content);
                                            // Inject User Personalization
                                            $content = str_replace('[[name]]', $userName, $content);
                                            $content = str_replace('[[lastname]]', $userLastname, $content);
                                            $content = str_replace('[[email]]', $userEmail, $content);
                                            // Replace dynamic login links if needed
                                            $content = str_replace('[[link_to_login]]', $fullurl . 'site/login', $content);
                                            
                                            echo $content;
                                        ?>

                                    </td>
                                </tr>

                                <tr>
                                    <td align="center" style="padding-top: 30px;">
                                        <table border="0" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td align="center" style="border-radius: 50px;" bgcolor="#4B2C60">
                                                    <a href="<?= $fullurl ?>site/login" target="_blank"
                                                        style="font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; text-decoration: none; border-radius: 50px; padding: 15px 30px; border: 1px solid #4B2C60; display: inline-block; font-weight: bold;">
                                                        Login to Dashboard &rarr;
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <?php if(!empty($userinfo) && !empty($userinfo->anti_phish_code)){ ?>
                                <tr>
                                    <td align="center" style="padding-top: 40px;">
                                        <table border="0" cellspacing="0" cellpadding="0" width="100%">
                                            <tr>
                                                <td align="center"
                                                    style="font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #999999; border-top: 1px solid #eeeeee; padding-top: 20px;">
                                                    <span
                                                        style="display: inline-block; background-color: #f9f9f9; padding: 5px 10px; border-radius: 4px;">
                                                        Anti-Phishing Code:
                                                        <strong><?= $userinfo->anti_phish_code ?></strong>
                                                    </span>
                                                    <br>
                                                    <span
                                                        style="font-size: 10px; margin-top: 5px; display: block;">Verify
                                                        this code in your account settings.</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <?php } ?>

                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td bgcolor="#eeeeee" align="center"
                            style="padding: 20px; font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #888888;">
                            <p style="margin: 0;">
                                &copy; <?= date('Y') ?> <?= Yii::$app->params['siteName'] ?>. All rights reserved.<br>
                                <a href="mailto:support@indalo.com"
                                    style="color: #4B2C60; text-decoration: none;">support@indalo.com</a>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>