<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if (!empty($_POST['changePass_mail']) && !empty($_POST['changePass_OTC'])) {
    $userRowResult = getDatabaseRow(
        "SELECT
            userId,
            eMail,
            oneTimeCode2fa,
            oneTimeCode2faExpires
        FROM id_users
        WHERE eMail = ?
        AND verifiedMail = true",
        "s", [
            $userRow['eMail']
        ]
    );

    if ($userRowResult->num_rows > 0) {
        $userRow = $userRowResult->fetch_assoc();
        if (
            $userRow["oneTimeCode2fa"] == $_POST['changePass_OTC']
            || $userRow["oneTimeCode2faExpires"] > date('Y-m-d')
        ) {         
            $hashedPassword = password_hash($_POST['changePass_new'], PASSWORD_DEFAULT);
            runDatabaseCommand(
                "UPDATE id_users SET
                    password = ?
                WHERE eMail = ?", 
                "ss", [
                    $hashedPassword,
                    $userRow['eMail']
                ]
            );

            setLoginCookie($userRow["userId"], $userRow["eMail"], "Account");
            redirectWithParam(dirname($_SERVER['HTTP_REFERER'], 1), "passwordChangeSuccess", 1);
        }
    }
    redirectWithParam($_SERVER['HTTP_REFERER'], "passwordChangeFail", 1);
}
else {
    redirectWithParam($_SERVER['HTTP_REFERER'], "informationIncorrectOTC", 1);
}
exit;