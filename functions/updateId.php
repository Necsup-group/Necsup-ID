<?php require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');

header("Access-Control-Allow-Origin: https://necsup.com");
header("Access-Control-Allow-Methods: POST");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if (
    !empty($_POST['update_userId'])
    && !empty($_COOKIE['necsup_login_Uuid'])
    && isCurrentLoginValid()
) {
    $userIdMatch = getDatabaseRow(
        "SELECT userId, eMail
        FROM id_users
        WHERE userId = ?",
        "s", [
            $_POST['update_userId']
        ]
    );

    if (
        $userIdMatch->num_rows < 1
        || $userIdMatch->fetch_assoc()["eMail"] == $_COOKIE['necsup_login_mail']
    ) {
        $wantsPromotional = empty($_POST['update_promotionalMail']) ? false : true;
        runDatabaseCommand(
            "UPDATE id_users SET 
                userId = ?,
                userName = ?,
                profilePicture = ?,
                wantsPromotionalMail = ?
            WHERE eMail = ?",
            "sssis", [
                $_POST['update_userId'],
                $_POST['update_userName'] ?? null,
                $_POST['update_pfp'],
                $wantsPromotional,
                $_COOKIE['necsup_login_mail']
            ]
        );

        redirectWithParam($_SERVER['HTTP_REFERER']);
    }
    else {
        redirectWithParam($_SERVER['HTTP_REFERER'], "userIDtaken", 1);
    }
}
else {
    redirectWithParam($_SERVER['HTTP_REFERER']);
}
exit;