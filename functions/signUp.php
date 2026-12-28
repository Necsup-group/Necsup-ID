<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if (!empty($_POST['signup_userid'])) {
    $userTakenResult = getDatabaseRow(
        "SELECT userId
        from id_users
        where userId = ? or eMail = ?", 
        "ss", [
            $_POST['signup_userid'],
            $_POST['signup_mail']
        ]
    );

    if ($userTakenResult->num_rows < 1) {
        $passwordHashed = password_hash($_POST['signup_password'], PASSWORD_DEFAULT);
        $rememberMe = !empty($_POST['signup_rememberMe']);
        $new2faUuid = "Ncsp-OTC-".uniqid();
        $rememberMeExpiry = $rememberMe ? '+14 days' : '+1 days';
        $newExpiryDate2fa = date('Y-m-d H:i', strtotime($rememberMeExpiry));

        runDatabaseCommand(
            "INSERT INTO id_users (
                userId,
                eMail,
                password,
                login2faUuid,
                login2faExpires
            ) VALUES (?, ?, ?, ?, ?)", 
            "sssss", [
                $_POST['signup_userid'],
                $_POST['signup_mail'],
                $passwordHashed,
                $new2faUuid,
                $newExpiryDate2fa
            ]
        );

        $new2faUuidHashed = password_hash($new2faUuid, PASSWORD_DEFAULT);
        setLoginCookie($new2faUuidHashed, $_POST['signup_mail'], "False", $rememberMe);
        header("Location: ".dirname($_SERVER['HTTP_REFERER'], 1));
    }
    else {
        redirectWithParam($_SERVER['HTTP_REFERER'], "mailoridtaken", 1);
    }
}
else {
    header("Location: ".dirname($_SERVER['HTTP_REFERER'], 1));
}
exit;