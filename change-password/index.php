<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');
        getBasicHeadFeatures("..", "Necsup ID - Change password");
    ?>
</head>
<body>
    <section id="changePassword">
        <div class="content">
            <img src="../img/necsup-id-wideLogo-dark.svg" alt="Logo">
            <h1>Change password</h1>
            <p>
                Here you can change the password to your Necsup ID.
                Doing this will also log out all devices currently connected to this ID.
            </p>
            <?php
                if(!empty($_GET['passwordChangeFail'])) {
                    echo "
                        <h4 style='margin-top: 12px; color: #8a2121'>
                            Password reset has failed! <br>
                            This could be because the one time code is wrong or expired,
                            or if the mail entered was wrong, not verified or not associated with any Necsup ID.
                        </h4>
                    ";
            }
            ?>
        </div>
        <form action="../functions/changePass.php" method="post">
            <div class="form_row_space" style="align-items: end">
                <div>
                    <label for="changePass_mail">ID Mail <b>*</b></label>
                    <input type="email" name="changePass_mail" id="changePass_mail" autocomplete="email">
                </div>
                <div>
                    <label for="changePass_OTC">One time code <b>*</b><br>
                    <a class="sendOTCPassChange" href='#'>Send new one time code</a></label>
                    <input type="number" name="changePass_OTC" id="changePass_OTC">
                </div>
            </div>

            <label for="changePass_new">New password <b>*</b></label>
            <input type="password" name="changePass_new" id="changePass_new" autocomplete="new-password" required>
            
            <label for="changePass_confirm">Confirm new password <b>*</b></label>
            <input type="password" name="changePass_confirm" id="changePass_confirm" autocomplete="new-password" required>
            <img src="../img/eye.svg" class="eyeShowPassword">

            <div class="form_row_space submit">
                <a class="btn1 btn2" href="../">Return</a>
                <button class="btn1" type="submit">Change password</button>
            </div>
        </form>
    </section>    
    <script src="../script.js"></script>
</body>
</html>