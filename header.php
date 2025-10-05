<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/includes/i18n.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(t('site.title','LitShelf')); ?></title>
    <?php $assetVersion = @filemtime(__DIR__ . '/assets/css/style.css') ?: time(); ?>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo $assetVersion; ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<script>
  (function(){
    try{var t=localStorage.getItem('theme');if(t==='dark'){document.documentElement.classList.add('dark');}}
    catch(e){}
  })();
  </script>
<body>
    <?php @include_once __DIR__ . '/includes/content_schema.inc.php'; ?>

    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php"><?php echo htmlspecialchars(t('site.title','LitShelf')); ?></a>
            </div>
            <div class="nav-overlay" aria-hidden="true"></div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link"><?php echo htmlspecialchars(t('nav.home','Home')); ?></a>
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle"><?php echo htmlspecialchars(t('nav.novels','Novels')); ?></button>
                    <div class="dropdown-menu">
                        <a href="browse.php?type=novel&subgenre=romance">Romance</a>
                        <a href="browse.php?type=novel&subgenre=mystery">Mystery</a>
                        <a href="browse.php?type=novel&subgenre=science%20fiction">Science Fiction</a>
                        <a href="browse.php?type=novel&subgenre=fantasy">Fantasy</a>
                        <a href="browse.php?type=novel&subgenre=historical%20fiction">Historical Fiction</a>
                    </div>
                </div>
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle"><?php echo htmlspecialchars(t('nav.short_stories','Short Stories')); ?></button>
                    <div class="dropdown-menu">
                        <a href="browse.php?type=short%20story&subgenre=romance">Romance</a>
                        <a href="browse.php?type=short%20story&subgenre=mystery">Mystery</a>
                        <a href="browse.php?type=short%20story&subgenre=science%20fiction">Science Fiction</a>
                        <a href="browse.php?type=short%20story&subgenre=fantasy">Fantasy</a>
                        <a href="browse.php?type=short%20story&subgenre=historical%20fiction">Historical Fiction</a>
                    </div>
                </div>
                <a href="browse.php?type=poetry" class="nav-link"><?php echo htmlspecialchars(t('nav.poetry','Poetry')); ?></a>
                <a href="browse.php?type=magazine" class="nav-link"><?php echo htmlspecialchars(t('nav.magazines','Magazines')); ?></a>
                <a href="browse.php?type=other" class="nav-link"><?php echo htmlspecialchars(t('nav.others','Others')); ?></a>
                <?php if (isset($_SESSION["username"])): ?>
                    <?php
                        // Fetch avatar path if available
                        $navAvatarPath = $_SESSION['useravatar'] ?? '';
                        if (empty($navAvatarPath) && isset($_SESSION['userid'])) {
                            require_once __DIR__ . '/includes/dbh.inc.php';
                            $avs = mysqli_prepare($conn, 'SELECT usersAvatar, usersName FROM users WHERE usersId = ?');
                            mysqli_stmt_bind_param($avs, 'i', $_SESSION['userid']);
                            mysqli_stmt_execute($avs);
                            $avr = mysqli_stmt_get_result($avs);
                            if ($arow = mysqli_fetch_assoc($avr)) {
                                $navAvatarPath = $arow['usersAvatar'] ?? '';
                                if (!empty($navAvatarPath)) { $_SESSION['useravatar'] = $navAvatarPath; }
                                $navUserName = $arow['usersName'] ?? '';
                            }
                            mysqli_stmt_close($avs);
                        }
                    ?>
                    <a href="upload.php" class="nav-link"><?php echo htmlspecialchars(t('nav.upload','Upload')); ?></a>
                    <a href="profile.php" class="nav-avatar" aria-label="Profile">
                        <?php if (!empty($navAvatarPath)): ?>
                            <img src="<?php echo htmlspecialchars($navAvatarPath); ?>" alt="avatar">
                        <?php else: ?>
                            <span class="avatar-fallback"><?php echo isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'],0,1)) : 'U'; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="notifications.php" class="nav-icon" aria-label="<?php echo htmlspecialchars(t('nav.notifications','Notifications')); ?>">&#128276;</a>
                    <?php if (isset($_SESSION["userrole"]) && $_SESSION["userrole"] === "admin"): ?>
                        <a href="admin.php" class="nav-link"><?php echo htmlspecialchars(t('nav.admin','Admin')); ?></a>
                    <?php endif; ?>
                    <a href="includes/logout.inc.php" class="nav-link logout"><?php echo htmlspecialchars(t('nav.logout','Logout')); ?></a>
                <?php else: ?>
                    <a href="login.php" class="nav-link"><?php echo htmlspecialchars(t('nav.login','Login')); ?></a>
                    <a href="signup.php" class="nav-link signup"><?php echo htmlspecialchars(t('nav.signup','Sign Up')); ?></a>
                <?php endif; ?>
                <button id="themeToggle" class="nav-icon" aria-label="Toggle theme">&#9790;</button>
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle"><?php echo htmlspecialchars(t('nav.language','Language')); ?></button>
                    <div class="dropdown-menu">
                        <a href="?lang=en">English</a>
                        <a href="?lang=si">සිංහල</a>
                    </div>
                </div>
            </div>
            <div class="hamburger">
    <span></span>
    <span></span>
    <span></span>
</div>

<!-- Temporary debug button - remove after testing -->
<button onclick="testMobileMenu()" style="display: none;">Test Menu</button>
<script>
function testMobileMenu() {
    const navMenu = document.querySelector('.nav-menu');
    const hamburger = document.querySelector('.hamburger');
    if (navMenu && hamburger) {
        navMenu.classList.toggle('open');
        hamburger.classList.toggle('active');
        console.log('Menu toggled manually');
    }
}
</script>
        </div>
    </nav>
         
    <div class="container">