<?php
include 'header.php';
?>

<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1><?php echo htmlspecialchars(t('home.welcome','Welcome to LitShelf')); ?></h1>
            <p class="hero-subtitle"><?php echo htmlspecialchars(t('home.subtitle','Your modern digital library')); ?></p>
            
            <?php if (isset($_SESSION["username"])): ?>
                <div class="hero-buttons">
                    <a href="dashboard.php" class="btn btn-primary"><?php echo htmlspecialchars(t('home.dashboard','Go to Dashboard')); ?></a>
                    <a href="profile.php" class="btn btn-secondary"><?php echo htmlspecialchars(t('home.edit_profile','Edit Profile')); ?></a>
                </div>
            <?php else: ?>
                <div class="hero-buttons">
                    <a href="signup.php" class="btn btn-primary"><?php echo htmlspecialchars(t('home.get_started','Get Started')); ?></a>
                    <a href="login.php" class="btn btn-secondary"><?php echo htmlspecialchars(t('home.login','Login')); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="container">
        <div class="section-header">
            <h2><?php echo htmlspecialchars(t('home.why_choose','Why Choose LitShelf?')); ?></h2>
            <p><?php echo htmlspecialchars(t('home.discover','Discover the features that make our platform exceptional')); ?></p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card" data-href="signup.php">
                <div class="feature-icon">🔒</div>
                <h3><?php echo htmlspecialchars(t('feature.secure_auth','Secure Authentication')); ?></h3>
                <p><?php echo htmlspecialchars(t('feature.secure_auth.desc','Industry-standard password hashing and session management to keep your data safe and secure.')); ?></p>
            </div>
            
            <div class="feature-card" data-href="profile.php">
                <div class="feature-icon">👤</div>
                <h3><?php echo htmlspecialchars(t('feature.user_profiles','User Profiles')); ?></h3>
                <p><?php echo htmlspecialchars(t('feature.user_profiles.desc','Customizable user profiles with easy-to-use management tools and personalization options.')); ?></p>
            </div>
            
            <div class="feature-card" data-href="admin.php">
                <div class="feature-icon">⚡</div>
                <h3><?php echo htmlspecialchars(t('feature.admin_dashboard','Admin Dashboard')); ?></h3>
                <p><?php echo htmlspecialchars(t('feature.admin_dashboard.desc','Comprehensive admin panel for user management and system oversight with powerful tools.')); ?></p>
            </div>
            
            <div class="feature-card" data-href="#top">
                <div class="feature-icon">📱</div>
                <h3><?php echo htmlspecialchars(t('feature.responsive','Responsive Design')); ?></h3>
                <p><?php echo htmlspecialchars(t('feature.responsive.desc','Works perfectly on all devices - desktop, tablet, and mobile with seamless experience.')); ?></p>
            </div>

            <div class="feature-card" data-href="upload.php">
                <div class="feature-icon">⬆️</div>
                <h3><?php echo htmlspecialchars(t('feature.upload_share','Upload & Share')); ?></h3>
                <p><?php echo htmlspecialchars(t('feature.upload_share.desc','Easily upload your PDFs and share them with the community.')); ?></p>
            </div>

            <div class="feature-card" data-href="notifications.php">
                <div class="feature-icon">🔔</div>
                <h3><?php echo htmlspecialchars(t('feature.smart_notifications','Smart Notifications')); ?></h3>
                <p><?php echo htmlspecialchars(t('feature.smart_notifications.desc','Stay informed about comments, likes, and updates in real time.')); ?></p>
            </div>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>