
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Register - Velvet Screen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="auth-section">
        <div class="auth-container">
            <h2>Welcome to Velvet Screen</h2>

            <div class="auth-tabs">
                <button class="auth-tab active" onclick="switchTab('login')">Login</button>
                <button class="auth-tab" onclick="switchTab('register')">Register</button>
            </div>

            <div id="loginForm" class="auth-form active">
                <form action="/web_project/actions/process_login.php" method="POST">

                    <div class="form-group">
                        <label for="loginEmail">Email Address *</label>
                        <input type="email" id="loginEmail" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword">Password *</label>
                        <input type="password" id="loginPassword" name="password" required>
                    </div>

                    <?php if (isset($_GET['login_error'])): ?>
                        <p style="color: red; font-size: 0.9rem;">Invalid email or password</p>
                    <?php endif; ?>

                    <div class="forgot-password">
                        <a href="#">
                            Forgot Password?
                        </a>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">
                        Login
                    </button>
                </form>
            </div>

            <div id="registerForm" class="auth-form">
                <form action="/web_project/actions/process_register.php" method="POST">

                    <div class="form-group">
                        <label for="registerName">Full Name *</label>
                        <input type="text" id="registerName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="registerEmail">Email Address *</label>
                        <input type="email" id="registerEmail" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="registerPhone">Phone Number *</label>
                        <input type="tel" id="registerPhone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label for="registerPassword">Password *</label>
                        <input type="password" id="registerPassword" name="password" required minlength="8">
                    </div>

                    <div class="form-group">
                        <label for="registerConfirmPassword">Confirm Password *</label>
                        <input type="password" id="registerConfirmPassword" name="confirm_password" required>
                    </div>

                    <?php if (isset($_GET['register_error'])): ?>
                        <p style="color: red; font-size: 0.9rem;">Passwords do not match</p>
                    <?php endif; ?>

                    <label style="display: flex; align-items: center; gap: 0.5rem; margin: 1rem 0;">
                        <input type="checkbox" required>
                        <span>I agree to the <a href="#" style="color: var(--primary-color);">Terms & Conditions</a></span>
                    </label>

                    <button type="submit" class="btn-primary" style="width: 100%;">
                        Create Account
                    </button>
                </form>
            </div>

        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script>
        function switchTab(tab) {
            const tabs = document.querySelectorAll('.auth-tab');
            const forms = document.querySelectorAll('.auth-form');

            tabs.forEach(t => t.classList.remove('active'));
            forms.forEach(f => f.classList.remove('active'));

            if (tab === 'login') {
                tabs[0].classList.add('active');
                document.getElementById('loginForm').classList.add('active');
            } else {
                tabs[1].classList.add('active');
                document.getElementById('registerForm').classList.add('active');
            }
        }
    </script>

</body>
</html>
