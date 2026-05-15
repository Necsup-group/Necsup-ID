<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
        require_once(dirname(__DIR__, 2) . '/necsup-api/base.php');
        getBasicHeadFeatures("..", "Necsup ID - Sign up");

        if (isCurrentLoginValid()) {
            header("Location: ../");
            exit;
        }
    ?>
</head>
<body>
    <section id="signup">
        <div class="content">
            <img src="../img/necsup-id-wideLogo-dark.svg" alt="Logo">
            <h1>Ready to join Necsup?</h1>
            <p>
                Join the flourishing Necsup ecosystem by creating a Necsup ID here!
                All future and current Necsup applications will be connected by this ID. <br>
            </p>
        </div>
        <form action="../functions/signUp.php" method="post">
            <label for="signup_userid">UserID <b>*</b></label>
            <input type="text" name="signup_userid" id="signup_userid" autocomplete="username" required>

            <label for="signup_mail">Mail <b>*</b></label>
            <input type="email" name="signup_mail" id="signup_mail" autocomplete="email" required>

            <label for="signup_password">Password <b>*</b></label>
            <input type="password" name="signup_password" id="signup_password" autocomplete="new-password" required>
            <img src="../img/eye.svg" class="eyeShowPassword">
                
            <div class="form_row_space">
                <input type="checkbox" name="signup_gdprAgree" id="signup_gdprAgree" required>
                <label for="signup_gdprAgree">I agree to my data being stored securely and to the 
                    <a href="https://necsup.com/terms-of-service/">terms of service</a> <b>*</b></label>
            </div>
                
            <div class="form_row_space" style="margin-top: 10px">
                <input type="checkbox" name="signup_rememberMe" id="signup_rememberMe">
                <label for="signup_rememberMe">Stay logged in for 14 days</label>
            </div>

            <?php 
                if(!empty($_GET['mailoridtaken'])) {
                    echo "
                        <h4 style='margin-top: 12px; color: #911c1c'>
                            UserID or Mail already has an active Necsup ID account
                        </h4>
                    ";
                }
            ?>
            
            <div class="form_row_space submit">
                <a class="btn1 btn2" href="../">Already have an account?</a>
                <button class="btn1" type="submit">Sign up</button>
            </div>
        </form>
    </section>
    <script src="../script.js"></script>
</body>
</html>