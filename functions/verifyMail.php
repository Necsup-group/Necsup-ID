<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if (
    !empty($_POST['verifyMail_otc'])
    && isCurrentLoginValid()
) {
    $userRowResult = getDatabaseRow(
        "SELECT userId, oneTimeCode2fa, oneTimeCode2faExpires
        FROM id_users
        WHERE eMail = ?
        AND verifiedMail = false",
        "s", [
            $_COOKIE['necsup_login_mail']
        ]
    );

    if ($userRowResult->num_rows > 0) {
        $userRow = $userRowResult->fetch_assoc();
        if (
            password_verify($_POST['verifyMail_otc'], $userRow["oneTimeCode2fa"] ?? '')
            && $userRow["oneTimeCode2faExpires"] > date('Y-m-d H:i')
        ) {
            runDatabaseCommand(
                "UPDATE id_users SET 
                    verifiedMail = true,
                    oneTimeCode2fa = null,
                    oneTimeCode2faExpires = null
                WHERE eMail = ?",
                "s", [
                    $_COOKIE['necsup_login_mail']
                ]
            );
            redirectWithParam($_SERVER['HTTP_REFERER']);
        }
        else {
            redirectWithParam($_SERVER['HTTP_REFERER'], "verifyMailFail", 1);
        }
    }
    else {
        redirectWithParam($_SERVER['HTTP_REFERER'], "verifyMailError", 1);
    }
}
else {
    redirectWithParam($_SERVER['HTTP_REFERER']);
}
exit;