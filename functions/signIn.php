<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if (!empty($_POST['login_userid_mail'])) {
    $userResult = getDatabaseRow(
        "SELECT 
            userId,
            eMail,
            login2faUuid,
            login2faExpires,
            verifiedMail,
            password,
            oneTimeCode2fa,
            oneTimeCode2faExpires
        FROM id_users
        WHERE userId = ? OR eMail = ?",
        "ss", [
            $_POST['login_userid_mail'],
            $_POST['login_userid_mail']
        ]
    );
    
    $userRow = $userResult->num_rows > 0 ? $userResult->fetch_assoc() : false;
    
    if ($userRow && password_verify($_POST['login_password'], $userRow['password'])) {
        $rememberMe = !empty($_POST['login_rememberMe']);
        $newExpiryDate2fa = date('Y-m-d H:i', strtotime('+30 days'));
        
        if ($userRow['login2faUuid'] && $userRow['login2faExpires'] > date('Y-m-d H:i')) {
            $old2faUuidHashed = password_hash($userRow['login2faUuid'], PASSWORD_DEFAULT);
            setLoginCookie($old2faUuidHashed, $userRow['eMail'], "False", $rememberMe);

            if (!empty($_POST['login_redirect'])) {
                header("Location: " . getAppUrl($_POST['login_redirect']));
            }
            else {
                header("Location: " . $_SERVER['HTTP_REFERER']);
            }
        }

        else if (empty($_POST['login_otc']) && $userRow['verifiedMail']) {
            sendOTC($userRow['eMail'], "sign in");
            redirectWithParam($_SERVER['HTTP_REFERER'], "loginOTCSent", 1);
        }

        else if (
            !$userRow['verifiedMail'] || (!empty($_POST['login_otc'])
            && password_verify($_POST['login_otc'], $userRow['oneTimeCode2fa']))
            && $userRow['oneTimeCode2faExpires'] > date('Y-m-d H:i')
        ) {
            $new2faUuid = "Ncsp-login-".uniqid();
            $rememberMeExpiry = $rememberMe ? '+14 days' : '+1 days';
            if ($rememberMe && $userRow['verifiedMail']) {
                $rememberMeExpiry = '+30 days';
            }
            $newExpiryDate2fa = date('Y-m-d H:i', strtotime($rememberMeExpiry));

            runDatabaseCommand(
                "UPDATE id_users SET
                    oneTimeCode2fa = null,
                    oneTimeCode2faExpires = null,
                    login2faUuid = ?,
                    login2faExpires = ?
                WHERE userId = ?",
                "sss", [
                    $new2faUuid,
                    $newExpiryDate2fa,
                    $userRow['userId']
                ]
            );

            $new2faUuidHashed = password_hash($new2faUuid, PASSWORD_DEFAULT);
            setLoginCookie($new2faUuidHashed, $userRow['eMail'], "False", $rememberMe);

            if (!empty($_POST['login_redirect'])) {
                header("Location: " . getAppUrl($_POST['login_redirect']));
            }
            else {
                header("Location: " . $_SERVER['HTTP_REFERER']);
            }
        }
        else {
            redirectWithParam($_SERVER['HTTP_REFERER'], "informationIncorrectOTC", 1);
        }
    }
    else if (!empty($_POST['login_otc'])) {
        redirectWithParam($_SERVER['HTTP_REFERER'], "informationIncorrectOTC", 1);
    }
    else {
        redirectWithParam($_SERVER['HTTP_REFERER'], "informationIncorrect", 1);
    }
}
else {
    header("Location: ".$_SERVER['HTTP_REFERER']);
}
exit;