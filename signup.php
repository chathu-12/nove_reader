<?php
include 'header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-image">
            <div class="image-content">
                <h2><?php echo htmlspecialchars(t('auth.signup.hero_title','Join Our Community')); ?></h2>
                <p><?php echo htmlspecialchars(t('auth.signup.hero_sub','Create an account to access exclusive features and personalized content.')); ?></p>
            </div>
        </div>
        
        <div class="auth-card">
            <h1><?php echo htmlspecialchars(t('auth.signup.title','Create Your Account')); ?></h1>
            <p><?php echo htmlspecialchars(t('auth.signup.subtitle','Please fill in the details to get started.')); ?></p>
            
            <form action="includes/signup.inc.php" method="post">
                <div class="form-group">
                    <label for="name"><?php echo htmlspecialchars(t('auth.name','Full Name')); ?></label>
                    <input type="text" id="name" name="name" placeholder="<?php echo htmlspecialchars(t('auth.name.ph','Enter your full name')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email"><?php echo htmlspecialchars(t('auth.email','Email Address')); ?></label>
                    <input type="email" id="email" name="email" placeholder="<?php echo htmlspecialchars(t('auth.email.ph','Enter your email')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="uid"><?php echo htmlspecialchars(t('auth.username','Username')); ?></label>
                    <input type="text" id="uid" name="uid" placeholder="<?php echo htmlspecialchars(t('auth.username.ph','Choose a username')); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="pwd"><?php echo htmlspecialchars(t('auth.password','Password')); ?></label>
                    <input type="password" id="pwd" name="pwd" placeholder="<?php echo htmlspecialchars(t('auth.password.ph','Create a password')); ?>" required>
                    <small><?php echo htmlspecialchars(t('auth.password.rules','Password must be at least 8 characters with uppercase, lowercase, and numbers.')); ?></small>
                </div>
                
                <div class="form-group">
                    <label for="pwdrepeat"><?php echo htmlspecialchars(t('auth.password_confirm','Confirm Password')); ?></label>
                    <input type="password" id="pwdrepeat" name="pwdrepeat" placeholder="<?php echo htmlspecialchars(t('auth.password_confirm.ph','Repeat your password')); ?>" required>
                </div>
                
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" name="terms" required>
                        <span class="checkmark"></span>
                        <?php echo htmlspecialchars(t('auth.terms','I agree to the')); ?> <a href="#"><?php echo htmlspecialchars(t('auth.terms.tos','Terms of Service')); ?></a> <?php echo htmlspecialchars(t('auth.and','and')); ?> <a href="#"><?php echo htmlspecialchars(t('auth.terms.privacy','Privacy Policy')); ?></a>
                    </label>
                </div>
                
                <button type="submit" name="submit" class="btn btn-primary btn-full"><?php echo htmlspecialchars(t('auth.create_account','Create Account')); ?></button>
            </form>
            
            <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "emptyinput") {
                    echo "<div class='error-message'>Please fill in all fields!</div>";
                } else if ($_GET["error"] == "invaliduid") {
                    echo "<div class='error-message'>Username can only contain letters and numbers!</div>";
                } else if ($_GET["error"] == "invalidemail") {
                    echo "<div class='error-message'>Please enter a valid email address!</div>";
                } else if ($_GET["error"] == "passwordsdontmatch") {
                    echo "<div class='error-message'>Passwords do not match!</div>";
                } else if ($_GET["error"] == "weakpassword") {
                    echo "<div class='error-message'>Password must be at least 8 characters with uppercase, lowercase, and numbers!</div>";
                } else if ($_GET["error"] == "usernametaken") {
                    echo "<div class='error-message'>Username or email already taken!</div>";
                } else if ($_GET["error"] == "stmtfailed") {
                    echo "<div class='error-message'>Something went wrong, please try again!</div>";
                } else if ($_GET["error"] == "none") {
                    echo "<div class='success-message'>Account created successfully!</div>";
                }
            }
            ?>
            
            <div class="auth-footer">
                <p><?php echo htmlspecialchars(t('auth.have_account','Already have an account?')); ?> <a href="login.php"><?php echo htmlspecialchars(t('auth.login','Login')); ?></a></p>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>