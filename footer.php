    </div>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Project01. All rights reserved.</p>
        </div>
    </footer>
    <?php $jsVersion = @filemtime(__DIR__ . '/assets/js/script.js') ?: time(); ?>
    <script src="assets/js/script.js?v=<?php echo $jsVersion; ?>"></script>
</body>
<script>
// Mobile menu toggle - Fixed version
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    console.log('Hamburger:', hamburger); // Debug
    console.log('Nav Menu:', navMenu); // Debug
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            console.log('Hamburger clicked'); // Debug
            
            navMenu.classList.toggle('open');
            hamburger.classList.toggle('active');
        });
    } else {
        console.log('Hamburger or nav menu not found'); // Debug
    }
    
    // Close mobile menu when clicking on a link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (navMenu && navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                if (hamburger) hamburger.classList.remove('active');
            }
        });
    });
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (navMenu && navMenu.classList.contains('open')) {
            if (!event.target.closest('.nav-container')) {
                navMenu.classList.remove('open');
                if (hamburger) hamburger.classList.remove('active');
            }
        }
    });
    
    // Prevent dropdown menu from closing when clicking inside it
    if (navMenu) {
        navMenu.addEventListener('click', function(event) {
            event.stopPropagation();
        });
    }
});
</script>
</html>