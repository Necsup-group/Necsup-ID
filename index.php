<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        require_once(dirname(__DIR__, 1) . '/necsup-api/base.php');
        getBasicHeadFeatures(".", "Necsup ID");
    ?>
</head>
<body><?php
    if (!empty($_GET['signOutOf']) && !empty($_COOKIE['necsup_login_mail'])) {
        setLoginCookie("", $_COOKIE['necsup_login_mail'], $_GET['signOutOf']);
        header("Location: ./");
        exit;
    }
    
    $loginValid = isCurrentLoginValid();
    if ($loginValid) {
        if (
            !empty($_GET["informationIncorrectOTC"])
            || !empty($_GET["informationIncorrect"])
            || !empty($_GET["loginOTCSent"])
        ) {
            header("Location: ./");
            exit;
        }

        $userResult = getDatabaseRow(
            "SELECT
                userId,
                userName,
                eMail,
                profilePicture,
                verifiedMail,
                verifiedUser,
                userCreated,
                wantsPromotionalMail 
            FROM id_users
            WHERE userId = ?",
            "s", [
                $loginValid
            ]
        );

        $userRow = $userResult->fetch_assoc();
        $userSince = strtotime($userRow['userCreated']);
        $userSinceStr = date("d. M Y", $userSince);
        
        ?><section id="details">
            <div class="content">
                <img src="./img/necsup-id-wideLogo-dark.svg" alt="Logo">
                <h1>Hello <?= $userRow['userName'] ?? $userRow['userId'] ?></h1>
                <p>
                    You're all signed in to your Necsup ID now! If you came here from another app, you'll be signed in when you go back to that app now.
                    If you're here to change information about your ID, you can also do that here.
                </p>
                <p class="memberSince">
                    You have been a member of the Necsup project since 
                    <b><?= $userSinceStr ?></b>
                </p>
            </div>
            <form action="./functions/updateId.php" method="post">
                <label for="update_userId">
                    UserID <b>*</b><br>
                    <span style="font-size: 13px">- A unique value only for your ID.</span>
                </label>

                <input type="text" name="update_userId" id="update_userId" value="<?= $userRow['userId'] ?>" required>
                <?= !empty($_GET['userIDtaken']) ? "
                    <h4 style='margin: -6px 0 18px; color: #7c0000'>
                        UserID taken, try another or stay with your current.
                    </h4>" : ""
                ?>

                <label for="update_userName">
                    Username<br>
                    <span style="font-size: 13px">- Main visible identifier for most users, not unique.</span>
                </label>
                <input type="text" name="update_userName" id="update_userName" value="<?= $userRow['userName'] ?>" autocomplete="nickname">

                <label for="update_mail">Account mail <b>*</b>
                    <?= !$userRow['verifiedMail'] ? "
                        <a href='./?verifyMailRequest=1#verifyMailForm'>
                            Verify mail now
                        </a>" : ""
                    ?>
                </label>
                <input type="email" name="update_mail" id="update_mail" value="<?= $userRow['eMail'] ?>" required disabled style="opacity: .6">
                
                <label for="update_pfp">
                    Profile picture<br>
                    <span style="font-size: 13px">- Link to an image used as prodile picure on all apps.</span>
                </label>
                <div class="form_row_space">
                    <div class="preview_update_pfp"></div>
                    <input type="text" name="update_pfp" id="update_pfp" value="<?= $userRow['profilePicture'] ?>" autocomplete="photo" required>
                </div>
                
                <div class="form_row_space">
                    <input type="checkbox" name="update_promotionalMail" id="update_promotionalMail" <?= $userRow['wantsPromotionalMail'] ? "checked" : "" ?> >
                    <label style="margin-left: 6px" for="update_promotionalMail">Agree to recieve promotional material from the Necsup group.</label>
                </div>

                <div class="form_row_space submit"><button class="btn1" type="submit">Update details</button></div>
            </form>
            <div class="moreAccountOptions">
                <h3>More options:</h3>
                <ul>
                    <li><a style="color: #1b6939" href="./change-password/">Reset password:</a>
                        Reset Necsup ID password and signs out all users. <em style="opacity:.7">Requires verified mail.</em></li>
                    <li><a style="color: #747c00" href="./?signOutOf=Device">Sign out of this device:</a>
                        Signs out this device from your Necsup ID.</li>
                    <li><a style="color: #7c4a00" href="./?signOutOf=Account">Sign out of all devices:</a> 
                        Signs out all devices from your Necsup ID. <em style="opacity:.7">Requires verified mail.</em></li>
                    <li><a id="deleteButtonConfirm" style="color: #7c0000" href="./?deleteIdRequest=1#deleteButtonConfirm">
                        Delete Necsup ID:</a> Delete all information associated with your Necsup ID.</li>
                </ul>
                <?php 
                    if (!empty($_GET['verifyMailRequest']) && !$userRow['verifiedMail']) {
                        sendOTC($userRow['eMail'], "verify Mail"); 
                        
                        ?><form action="../necsup-api/id/verifyMail.php" method="post" id="verifyMailForm">
                            <div class="potentialOTC">
                                <label for="verifyMail_otc">One time code sent to your alleged ID mail <b>*</b></label>
                                <div class="form_row_space submit">
                                    <input type="number" name="verifyMail_otc" id="verifyMail_otc" autocomplete="one-time-code" required>
                                    <button class="btn1 btn2" type="submit">Verify mail</button>
                                </div>
                            </div>
                        </form><?php 
                    }
                    else if (!empty($_GET['deleteIdRequest'])) { 
                        if ($userRow['verifiedMail']) {
                            sendOTC($userRow['eMail'], "delete ID");
                            
                            ?><form action="../necsup-api/id/deleteId.php" method="post">
                                <div class="potentialOTC">
                                    <label for="deleteId_otc">One time code sent to your ID mail <b>*</b><br><span style="font-size: 13px">
                                        When deleting your Necsup ID, info on all other Necusp apps will also be completely removed.</span></label>
                                    <div class="form_row_space submit">
                                        <input type="number" name="deleteId_otc" id="deleteId_otc" autocomplete="one-time-code" required>
                                        <button class="btn1 btn2" type="submit">Delete Necsup ID</button>
                                    </div>
                                </div>
                            </form><?php
                        }
                        else {
                            runDatabaseCommand(
                                "DELETE FROM id_users
                                WHERE eMail = ?",
                                "s", [
                                    $userRow['eMail']
                                ]
                            );
                            setLoginCookie("", "", "Device");
                            redirectWithParam("./", "deletedIdSuccess", 1);
                        }
                    }
                ?>
            </div>
        </section>
    <?php } else { setLoginCookie("", "", "Device"); ?>
        <section id="signin">
            <div class="content">
                <img src="./img/necsup-id-wideLogo-dark.svg" alt="Logo">
                <h1>Welcome back!</h1>
                <p>
                    Welcome back to Necsup ID! Sign in here to connect to all of your favourite 
                    Necsup applications or to edit your account information.
                </p>
                <?php 
                    if (!empty($_GET['passwordChangeSuccess'])) 
                        echo "<h4 style='margin-top: 12px; color: #248a21'>Your password has been reset! Try logging in again with your new password.</h4>";
                    else if (!empty($_GET['informationIncorrect'])) 
                        echo "<h4 style='margin-top: 12px; color: #8a2121'>User ID / Mail or Password did not match any Necsup ID.
                            Try again with different information or try resetting your password if your ID mail is verified.</h4>";
                    else if (!empty($_GET['informationIncorrectOTC'])) 
                        echo "<h4 style='margin-top: 12px; color: #8a2121'>User ID / Mail, Password or the one time code did not match the Necsup ID.
                            Check if you made any spelling mistakes or if the one time code is incorrect.</h4>";
                ?>
            </div>
            <form action="./functions/signIn.php" method="post">
                <label for="login_userid_mail">User ID or Account Mail <b>*</b></label>
                <input type="text" name="login_userid_mail" id="login_userid_mail" autocomplete="username" required>
                
                <label for="login_password">Password <b>*</b></label>
                <input type="password" name="login_password" id="login_password" autocomplete="current-password" required>
                <img src="./img/eye.svg" class="eyeShowPassword">

                <?php if (!empty($_GET['loginOTCSent'])) { ?>
                    <div class="potentialOTC">
                        <label for="login_otc">One time code sent to your ID mail <b>*</b></label>
                        <input type="number" name="login_otc" id="login_otc" autocomplete="one-time-code" required>
                    </div>
                <?php } ?>

                <?php if (!empty($_GET['loginRedirectApp'])) { ?>
                    <input type="hidden" name="login_redirect" id="login_redirect" value="<?= $_GET['loginRedirectApp'] ?>">
                <?php } ?>
                
                <div class="form_row_space">
                    <div class="form_row_space">
                        <input type="checkbox" name="login_rememberMe" id="login_rememberMe">
                        <label for="login_rememberMe">Stay logged in for 14 days</label>
                    </div>
                    <label for="login_userid_mail"><a class="forgotPassword" href="./change-password/">Forgot password? (Requires verified mail)</a></label>
                </div>

                <div class="form_row_space submit">
                    <a class="btn1 btn2" href="./sign-up/">Create account</a>
                    <button class="btn1" type="submit">Sign in</button>
                </div>
            </form>
        </section>
    <?php } ?>

    <script src="./script.js"></script>
</body>
</html>