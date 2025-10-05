<?php
include 'header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>Forgot your password?</h1>
            <p>Enter your email and we'll send you a reset link.</p>

            <?php
            if (isset($_GET["status"]) && $_GET["status"] === "sent") {
                echo "<div class='success-message'>If that email exists, a reset link has been sent.</div>";
                if (!empty($_SESSION['dev_last_reset_link'])) {
                    echo "<div class='info-message'>Dev link: <a href='" . htmlspecialchars($_SESSION['dev_last_reset_link']) . "'>Reset now</a></div>";
                }
            } elseif (isset($_GET["error"])) {
                echo "<div class='error-message'>" . htmlspecialchars($_GET["error"]) . "</div>";
            }
            ?>

            <form action="includes/forgot-password.inc.php" method="post">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-full">Send reset link</button>
            </form>

            <div class="auth-footer">
                <p>Remembered your password? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>







