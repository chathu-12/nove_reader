<?php
include 'header.php';
require_once 'includes/dbh.inc.php';

$selector = isset($_GET['selector']) ? $_GET['selector'] : '';
$validator = isset($_GET['validator']) ? $_GET['validator'] : '';

$isValid = ctype_xdigit($selector) && ctype_xdigit($validator) && strlen($selector) === 16;
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Reset your password</h1>
            <?php 
            if (isset($_GET["error"])) {
                echo "<div class='error-message'>" . htmlspecialchars($_GET["error"]) . "</div>";
            }
            if (!$isValid): 
            ?>
                <div class='error-message'>Invalid or missing reset token.</div>
            <?php endif; ?>

            <?php if ($isValid): ?>
            <form action="includes/reset-password.inc.php" method="post">
                <input type="hidden" name="selector" value="<?php echo htmlspecialchars($selector); ?>">
                <input type="hidden" name="validator" value="<?php echo htmlspecialchars($validator); ?>">

                <div class="form-group">
                    <label for="pwd">New Password</label>
                    <input type="password" id="pwd" name="pwd" placeholder="Enter a new password" required>
                </div>

                <div class="form-group">
                    <label for="pwdrepeat">Confirm Password</label>
                    <input type="password" id="pwdrepeat" name="pwdrepeat" placeholder="Repeat your password" required>
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-full">Reset Password</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>







