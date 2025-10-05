<?php
include 'header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1><?php echo htmlspecialchars(t('auth.login.title','Login to Your Account')); ?></h1>
            <p><?php echo htmlspecialchars(t('auth.login.subtitle','Welcome back! Please enter your details.')); ?></p>
            
            <form action="includes/login.inc.php" method="post">
                <div class="form-group">
                    <label for="uid"><?php echo htmlspecialchars(t('auth.login.username_email','Username or Email')); ?></label>
                    <input type="text" id="uid" name="uid" placeholder="<?php echo htmlspecialchars(t('auth.login.username_email.ph','Enter your username or email')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="pwd"><?php echo htmlspecialchars(t('auth.login.password','Password')); ?></label>
                    <input type="password" id="pwd" name="pwd" placeholder="<?php echo htmlspecialchars(t('auth.login.password.ph','Enter your password')); ?>" required>
                </div>
                
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember">
                        <span class="checkmark"></span>
                        <?php echo htmlspecialchars(t('auth.remember','Remember me')); ?>
                    </label>
                    <a href="forgot-password.php" class="forgot-link"><?php echo htmlspecialchars(t('auth.forgot','Forgot password?')); ?></a>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary btn-full"><?php echo htmlspecialchars(t('auth.login','Login')); ?></button>
            </form>
            
            <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "emptyinput") {
                    echo "<div class='error-message'>Please fill in all fields!</div>";
                } else if ($_GET["error"] == "wronglogin") {
                    echo "<div class='error-message'>Invalid username or email!</div>";
                } else if ($_GET["error"] == "wrongpassword") {
                    echo "<div class='error-message'>Incorrect password!</div>";
                } else if ($_GET["error"] == "stmtfailed") {
                    echo "<div class='error-message'>Something went wrong, please try again!</div>";
                } else if ($_GET["error"] == "none") {
                    echo "<div class='success-message'>Account created successfully! Please login.</div>";
                } else if ($_GET["error"] == "Invalid+or+expired+link") {
                    echo "<div class='error-message'>Password reset link is invalid or expired.</div>";
                } else if ($_GET["error"] == "Link+expired") {
                    echo "<div class='error-message'>Password reset link has expired.</div>";
                } else if ($_GET["error"] == "Invalid+token") {
                    echo "<div class='error-message'>Invalid reset token.</div>";
                }
            }
            if (isset($_GET["success"]) && $_GET["success"] == "passwordreset") {
                echo "<div class='success-message'>Password reset successfully! Please login with your new password.</div>";
            }
            ?>
            
            <div class="auth-footer">
                <p><?php echo htmlspecialchars(t('auth.no_account',"Don't have an account?")); ?> <a href="signup.php"><?php echo htmlspecialchars(t('auth.signup','Sign up')); ?></a></p>
            </div>
        </div>
        
        <div class="auth-image">
            <div class="image-content">
                <h2><?php echo htmlspecialchars(t('auth.login.title','Welcome Back!')); ?></h2>
                <p><?php echo htmlspecialchars(t('auth.login.subtitle',"We're glad to see you again. Access your personalized dashboard and continue where you left off.")); ?></p>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>