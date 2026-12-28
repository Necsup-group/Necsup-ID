<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if (!empty($_POST['deleteId_otc']) && isCurrentLoginValid()) {
    $userRowResult = getDatabaseRow(
        "SELECT 
            userId,
            oneTimeCode2fa,
            oneTimeCode2faExpires
        FROM id_users
        WHERE eMail = ?
        AND verifiedMail = true",
        "s", [
            $_COOKIE['necsup_login_mail']
        ]
    );

    if ($userRowResult->num_rows > 0) {
        $userRow = $userRowResult->fetch_assoc();
        if (
            password_verify($_POST['deleteId_otc'], $userRow["oneTimeCode2fa"] ?? '')
            && $userRow["oneTimeCode2faExpires"] > date('Y-m-d H:i')
        ) {
            runDatabaseCommand(
                "DELETE FROM id_users
                WHERE eMail = ?",
                "s", [
                    $_COOKIE['necsup_login_mail']
                ]
            );
            setLoginCookie("", "", "Device");
            redirectWithParam($_SERVER['HTTP_REFERER'], "deletedIdSuccess", 1);
        }
        else {
            redirectWithParam($_SERVER['HTTP_REFERER'], "deletedIdFail", 1);
        }
    }
    else {
        redirectWithParam($_SERVER['HTTP_REFERER'], "deletedIdError", 1);
    }
}
else {
    header("Location: ".$_SERVER['HTTP_REFERER']);
}
exit;