// Theme toggle persistence
(function(){
  try {
    var btn = document.getElementById('themeToggle');
    if (btn) {
      btn.addEventListener('click', function(){
        var isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
      });
    }
    // Mobile nav toggle
    var burger = document.querySelector('.hamburger');
    var menu = document.querySelector('.nav-menu');
    if (burger && menu) {
      burger.addEventListener('click', function(){
        menu.classList.toggle('open');
      });
      document.addEventListener('click', function(e){
        if (!menu.contains(e.target) && !burger.contains(e.target)) {
          menu.classList.remove('open');
        }
      });
    }
  } catch(e) {}
})();

// Enhance selects with custom dropdown if class present
(function(){
  var selects = document.querySelectorAll('select.custom-select');
  if (!selects.length) return;

  selects.forEach(function(sel){
    var wrap = document.createElement('div');
    wrap.className = 'cs-wrap';

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'cs-btn';
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.textContent = sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].text : '';
    var arrow = document.createElement('i');
    arrow.className = 'cs-arrow';
    btn.appendChild(arrow);

    var list = document.createElement('div');
    list.className = 'cs-list';
    list.setAttribute('role','listbox');

    Array.from(sel.options).forEach(function(opt, idx){
      var item = document.createElement('div');
      item.className = 'cs-item';
      item.textContent = opt.text;
      item.setAttribute('role','option');
      if (idx === sel.selectedIndex) item.setAttribute('aria-selected','true');
      item.addEventListener('click', function(){
        sel.selectedIndex = idx;
        sel.dispatchEvent(new Event('change'));
        btn.firstChild.nodeValue = opt.text;
        list.querySelectorAll('.cs-item[aria-selected="true"]').forEach(function(n){n.removeAttribute('aria-selected');});
        item.setAttribute('aria-selected','true');
        wrap.classList.remove('open');
      });
      list.appendChild(item);
    });

    btn.addEventListener('click', function(){
      wrap.classList.toggle('open');
    });

    document.addEventListener('click', function(e){
      if (!wrap.contains(e.target)) wrap.classList.remove('open');
    });

    sel.style.display = 'none';
    sel.parentNode.insertBefore(wrap, sel);
    wrap.appendChild(sel);
    wrap.appendChild(btn);
    wrap.appendChild(list);
  });
})();

// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    // Make feature cards clickable via data-href
    document.querySelectorAll('.feature-card[data-href]').forEach(function(card){
        card.addEventListener('click', function(){
            var href = card.getAttribute('data-href');
            if (!href) return;
            if (href.startsWith('#')) {
                var el = document.querySelector(href);
                if (el) el.scrollIntoView({behavior:'smooth'});
            } else {
                window.location.href = href;
            }
        });
    });
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    function setMenuOpen(isOpen){
        if (!navMenu) return;
        var overlay = document.querySelector('.nav-overlay');
        if (isOpen) {
            navMenu.classList.add('open');
            document.body.classList.add('menu-open');
            if (overlay) overlay.classList.add('show');
        } else {
            navMenu.classList.remove('open');
            document.body.classList.remove('menu-open');
            if (overlay) overlay.classList.remove('show');
        }
    }

    if (hamburger) {
        hamburger.addEventListener('click', function() {
            const willOpen = !(navMenu && navMenu.classList.contains('open'));
            setMenuOpen(willOpen);
            hamburger.classList.toggle('active');
        });
    }
    
    // Enable dropdowns on tap for mobile with accordion behavior
    const dropdownToggles = document.querySelectorAll('.nav-dropdown .dropdown-toggle');
    dropdownToggles.forEach(function(toggle){
        toggle.addEventListener('click', function(e){
            if (window.matchMedia('(max-width: 768px)').matches) {
                e.preventDefault();
                e.stopPropagation();
                const parent = toggle.closest('.nav-dropdown');
                if (!parent) return;
                // Close other open dropdowns
                document.querySelectorAll('.nav-dropdown.open').forEach(function(openItem){
                    if (openItem !== parent) openItem.classList.remove('open');
                });
                parent.classList.toggle('open');
            }
        });
    });

    // Close menu on link selection in mobile
    if (navMenu) {
        navMenu.addEventListener('click', function(e){
            const link = e.target.closest('a');
            if (!link) return;
            if (window.matchMedia('(max-width: 768px)').matches) {
                setMenuOpen(false);
                if (hamburger) hamburger.classList.remove('active');
                // Also close any open dropdowns
                document.querySelectorAll('.nav-dropdown.open').forEach(function(openItem){
                    openItem.classList.remove('open');
                });
            }
        });
        // Overlay interactions: click closes menu; wheel scroll routes to menu
        var overlay = document.querySelector('.nav-overlay');
        if (overlay) {
            overlay.addEventListener('click', function(){
                setMenuOpen(false);
                if (hamburger) hamburger.classList.remove('active');
            });
            overlay.addEventListener('wheel', function(e){
                if (!navMenu.classList.contains('open')) return;
                navMenu.scrollTop += e.deltaY;
                e.preventDefault();
            }, { passive: false });
            // Touchmove routing for mobile touch scroll on overlay
            overlay.addEventListener('touchmove', function(e){
                if (!navMenu.classList.contains('open')) return;
                // let the browser scroll the menu; prevent body scroll
                e.preventDefault();
            }, { passive: false });
        }
    }
    
    // Form validation enhancements
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Password strength indicator
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const password = this.value;
            const strengthIndicator = document.getElementById('password-strength') || createPasswordStrengthIndicator(this);
            
            if (password.length === 0) {
                strengthIndicator.textContent = '';
                return;
            }
            
            let strength = 0;
            let feedback = '';
            
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                case 2:
                    feedback = 'Weak';
                    strengthIndicator.style.color = 'var(--error-color)';
                    break;
                case 3:
                case 4:
                    feedback = 'Medium';
                    strengthIndicator.style.color = 'var(--warning-color)';
                    break;
                case 5:
                    feedback = 'Strong';
                    strengthIndicator.style.color = 'var(--success-color)';
                    break;
            }
            
            strengthIndicator.textContent = `Password strength: ${feedback}`;
        });
    });
    
    function createPasswordStrengthIndicator(input) {
        const indicator = document.createElement('small');
        indicator.id = 'password-strength';
        input.parentNode.appendChild(indicator);
        return indicator;
    }
});