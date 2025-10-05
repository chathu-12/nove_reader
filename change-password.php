<?php
include 'header.php';

// Redirect if not logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<div class="profile-page">
  <div class="profile-header">
    <h1>Change Password</h1>
    <p>Update your account password</p>
  </div>

  <div class="profile-content">
    <div class="profile-form">
      <h2>Security</h2>
      <form action="includes/change-password.inc.php" method="post">
        <div class="form-group">
          <label for="current_pwd">Current Password</label>
          <input type="password" id="current_pwd" name="current_pwd" required>
        </div>

        <div class="form-group">
          <label for="new_pwd">New Password</label>
          <input type="password" id="new_pwd" name="new_pwd" required>
          <small>At least 8 chars with uppercase, lowercase and a number.</small>
        </div>

        <div class="form-group">
          <label for="new_pwd_repeat">Confirm New Password</label>
          <input type="password" id="new_pwd_repeat" name="new_pwd_repeat" required>
        </div>

        <div class="form-group">
          <button type="submit" name="submit" class="btn">Update Password</button>
          <a href="profile.php" class="btn btn-secondary">Back to Profile</a>
        </div>
      </form>

      <?php
      if (isset($_GET["error"])) {
          switch($_GET["error"]) {
              case 'emptyinput':
                  echo "<div class='error-message'>Fill in all fields!</div>";
                  break;
              case 'weakpassword':
                  echo "<div class='error-message'>Password does not meet requirements.</div>";
                  break;
              case 'pwdmismatch':
                  echo "<div class='error-message'>New passwords do not match.</div>";
                  break;
              case 'wrongcurrent':
                  echo "<div class='error-message'>Current password is incorrect.</div>";
                  break;
              case 'stmtfailed':
                  echo "<div class='error-message'>Something went wrong, try again!</div>";
                  break;
              case 'none':
                  echo "<div class='success-message'>Password updated successfully!</div>";
                  break;
          }
      }
      ?>
    </div>
  </div>
</div>

<?php
include 'footer.php';
?>
