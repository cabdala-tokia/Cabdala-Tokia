document.addEventListener('DOMContentLoaded', function () {
    var menuToggle = document.getElementById('menuToggle');
    var siteNav = document.getElementById('siteNav');

    if (menuToggle && siteNav) {
        menuToggle.addEventListener('click', function () {
            siteNav.classList.toggle('open');
        });
    }

    var themeToggle = document.getElementById('themeToggle');
    var sunIcon = document.getElementById('themeIconSun');
    var moonIcon = document.getElementById('themeIconMoon');

    function syncThemeIcons() {
        var isDark = document.documentElement.classList.contains('dark');
        if (sunIcon && moonIcon) {
            sunIcon.style.display = isDark ? 'block' : 'none';
            moonIcon.style.display = isDark ? 'none' : 'block';
        }
    }

    syncThemeIcons();

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var isDark = document.documentElement.classList.toggle('dark');
            document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
            try {
                localStorage.setItem('arbafix_theme', isDark ? 'dark' : 'light');
            } catch (e) {}
            syncThemeIcons();
        });
    }

    var forms = document.querySelectorAll('[data-validate="true"]');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var requiredFields = form.querySelectorAll('[required]');
            var isValid = true;

            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    field.style.borderColor = '#e40014';
                    isValid = false;
                } else {
                    field.style.borderColor = '';
                }
            });

            var password = form.querySelector('input[name="password"]');
            var confirmPassword = form.querySelector('input[name="confirm_password"]');

            if (password && confirmPassword && password.value !== confirmPassword.value) {
                confirmPassword.style.borderColor = '#e40014';
                alert('Password and confirm password must match.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
                if (!password || !confirmPassword || password.value === confirmPassword.value) {
                    alert('Please fill in all required fields.');
                }
            }
        });
    });
});
