<?php
require_once("../configure_first.php");

if(isset($_POST["Login"]) && $_POST["input-username"] && $_POST["input-password"]) {

	$query = "select * from user_login where upper(user_name) = upper('".$_POST["input-username"]."') and upper(user_pass) = upper('".$_POST["input-password"]."')";
	// echo $query;
	$iData=sAllData($query);
	
	$user_id = 0;

	for($a=0,$b=count($iData);$a<$b;$a++) {
		$user_id = $iData[$a]["user_id"];
		$user_nama = $iData[$a]["user_name"];
		// $id_logprof = $iData[$a]["id_logprof"];
		$user_fullname = $iData[$a]["user_fullname"];
		$user_profile = $iData[$a]["user_profile"];
		// $id_empl = $iData[$a]["id_empl"];
	}
	
	if($user_id <> 0) {
		// $cekin = lastlogin($user_id,"login");
		$_SESSION["user-id"] = $user_id;
		$_SESSION["user-nama"] = $user_nama;
		// $_SESSION["id-profil"] = $id_logprof;
		$_SESSION["user_fullname"] = $user_fullname;
		$_SESSION["user-profile"] = $user_profile;
		// $_SESSION["id_empl"] = $id_empl;
		// echo "<script>window.alert('".$weme."');</script>";
		echo "<script>window.parent.document.location.href='../dashboards/index.php';</script>";
	}else{
		// $cekin = lastlogin(0,"Try to Login");
		echo "<script>window.alert('User & Password salah !!!');</script>";
		// echo "<script>window.parent.document.location.href='index.php';</script>";
	}
}

if(isset($_POST["Login"]) && !$_POST["input-username"] && !$_POST["input-password"]) {
	echo "<script>window.alert('Silahkan diisi Username & Password !!!');</script>";
	echo "<script>window.parent.document.location.href='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login Page</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #10b981;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --error: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            margin: 1rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header img {
            width: 80px;
            height: 80px;
            margin-bottom: 1rem;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .login-header img:hover {
            transform: scale(1.05);
        }

        .login-header h1 {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .input-field {
            position: relative;
        }

        .input-field input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            color: var(--dark);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background-color: #f8fafc;
        }

        .input-field input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .input-field .icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            pointer-events: none;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray);
            background: none;
            border: none;
            padding: 0.5rem;
            border-radius: 4px;
        }

        .toggle-password:hover {
            color: var(--primary);
            background-color: rgba(79, 70, 229, 0.05);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .remember-me input {
            cursor: pointer;
        }

        .forgot-password a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 0.75rem;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-btn:hover {
            background-color: var(--primary-dark);
        }

        .login-btn:disabled {
            background-color: var(--gray);
            cursor: not-allowed;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--gray);
            font-size: 0.85rem;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: #e2e8f0;
            margin: 0 0.5rem;
        }

        .social-login {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            background-color: #f8fafc;
            transform: translateY(-2px);
        }

        .social-btn svg {
            width: 20px;
            height: 20px;
        }

        .register-link {
            text-align: center;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: var(--error);
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        .input-error input {
            border-color: var(--error);
        }

        .input-error input:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
        }

        .shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="https://placehold.co/100x100" alt="Company logo in modern abstract style with gradient purple and blue colors" />
            <h1>Selamat Datang</h1>
            <p>Masukkan Username Anda</p>
        </div>

        <form id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-field">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                    </svg>
                    <input type="text" id="username" name="username" placeholder="Username" required />
                </div>
                <span class="error-message" id="usernameError">Username is required</span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-container">
                    <div class="input-field">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                        </svg>
                        <input type="password" id="password" name="password" placeholder="Password" required />
                    </div>
                    <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                        </svg>
                    </button>
                </div>
                <span class="error-message" id="passwordError">Password is required</span>
            </div>

            <div class="options">
                <label class="remember-me">
                    <input type="checkbox" id="remember" name="remember" />
                    <span>Remember me</span>
                </label>
                <div class="forgot-password">
                    <a href="#">Forgot password?</a>
                </div>
            </div>

            <button type="submit" class="login-btn" id="loginButton">Login</button>

            <div class="divider">or</div>

            <div class="social-login">
                <button type="button" class="social-btn" aria-label="Login with Google">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        <path fill="none" d="M0 0h48v48H0z"/>
                    </svg>
                </button>
                <button type="button" class="social-btn" aria-label="Login with Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                        <path fill="#1877F2" d="M24 48c13.255 0 24-10.745 24-24S37.255 0 24 0 0 10.745 0 24s10.745 24 24 24z"/>
                        <path fill="white" d="M26.4 38.4h-4.8V24h-2.4v-3.6h2.4v-2.4c0-2.65 1.575-4.8 4.8-4.8h3.6v3.6h-2.4c-.6 0-1.2.6-1.2 1.2v2.4h3.6l-.6 3.6h-3v14.4z"/>
                    </svg>
                </button>
                <button type="button" class="social-btn" aria-label="Login with Twitter">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                        <path fill="#1DA1F2" d="M42 12.429c-1.323.586-2.746.976-4.25 1.152 1.527-.914 2.698-2.362 3.246-4.09-1.425.845-3 1.46-4.67 1.8-1.346-1.436-3.266-2.33-5.38-2.33-4.065 0-7.362 3.293-7.362 7.35 0 .576.064 1.136.19 1.675-6.12-.307-11.54-3.236-15.17-7.686-.633 1.085-.992 2.342-.992 3.686 0 2.548 1.296 4.801 3.266 6.124-1.203-.038-2.33-.37-3.32-.917v.09c0 3.56 2.535 6.54 5.88 7.22-.61.166-1.257.255-1.93.255-.47 0-.93-.046-1.38-.13.936 2.91 3.63 5.03 6.84 5.09-2.5 1.96-5.66 3.13-9.1 3.13-.59 0-1.18-.035-1.76-.1 3.27 2.09 7.15 3.31 11.33 3.31 13.6 0 21.03-11.27 21.03-21.03 0-.32-.008-.64-.02-.96 1.45-1.04 2.7-2.34 3.68-3.82z"/>
                    </svg>
                </button>
            </div>

            <div class="register-link">
                Don't have an account? <a href="#" id="registerLink">Register now</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            const loginButton = document.getElementById('loginButton');
            const togglePassword = document.querySelector('.toggle-password');
            const usernameError = document.getElementById('usernameError');
            const passwordError = document.getElementById('passwordError');
            
            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Update icon
                const icon = this.querySelector('svg');
                if (type === 'text') {
                    icon.innerHTML = '<path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486zM9.172 8l-1.07 1.07C7.51 9.98 7.06 10.5 6.5 10.5c-.66 0-1.2-.55-1.2-1.2 0-.44.27-.83.68-1.05L1.463 3.5H0v1h2l3.17 3.17L3.5 8h1l2.5 2.5-1.07 1.07L4 9.5v1h1l1.07-1.07L7.5 11.5l1.07-1.07L8 10.5h1l1.07-1.07L10.5 12l1.07-1.07L11 11.5h1l1.07-1.07L13.5 13l1.07-1.07L14 12.5h1l1.07-1.07L16 14l-.07.07L15.5 14h-1l-1.07 1.07L12.5 15l-1.07-1.07L11 15.5h-1l-1.07-1.07L7.5 16l-1.07-1.07L6 15.5H5l-1.07-1.07L2.5 17H1.5l-.07-.07L0 16.5V18h1.5l3.5-3.5L6.5 12l1.07 1.07L8 13.5h1l2-2-1.07-1.07z"/></path>';
                } else {
                    icon.innerHTML = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></path>';
                }
            });
            
            // Form validation
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;
                
                // Validate username
                if (usernameInput.value.trim() === '') {
                    usernameInput.parentElement.classList.add('input-error');
                    usernameError.style.display = 'block';
                    isValid = false;
                } else {
                    usernameInput.parentElement.classList.remove('input-error');
                    usernameError.style.display = 'none';
                }
                
                // Validate password
                if (passwordInput.value.trim() === '') {
                    passwordInput.parentElement.classList.add('input-error');
                    passwordError.style.display = 'block';
                    isValid = false;
                } else if (passwordInput.value.length < 6) {
                    passwordError.textContent = 'Password must be at least 6 characters';
                    passwordInput.parentElement.classList.add('input-error');
                    passwordError.style.display = 'block';
                    isValid = false;
                } else {
                    passwordInput.parentElement.classList.remove('input-error');
                    passwordError.style.display = 'none';
                }
                
                if (!isValid) {
                    loginForm.classList.add('shake');
                    setTimeout(() => {
                        loginForm.classList.remove('shake');
                    }, 500);
                    return;
                }
                
                // Simulate login process
                loginButton.disabled = true;
                loginButton.textContent = 'Logging in...';
                
                // Here you would normally make an AJAX request
                setTimeout(() => {
                    alert('Login successful!');
                    loginButton.disabled = false;
                    loginButton.textContent = 'Login';
                }, 1500);
            });
            
            // Input field validation on blur
            usernameInput.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    usernameInput.parentElement.classList.add('input-error');
                    usernameError.style.display = 'block';
                } else {
                    usernameInput.parentElement.classList.remove('input-error');
                    usernameError.style.display = 'none';
                }
            });
            
            passwordInput.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    passwordInput.parentElement.classList.add('input-error');
                    passwordError.style.display = 'block';
                } else if (this.value.length < 6) {
                    passwordError.textContent = 'Password must be at least 6 characters';
                    passwordInput.parentElement.classList.add('input-error');
                    passwordError.style.display = 'block';
                } else {
                    passwordInput.parentElement.classList.remove('input-error');
                    passwordError.style.display = 'none';
                }
            });
            
            // Register link
            document.getElementById('registerLink').addEventListener('click', function(e) {
                e.preventDefault();
                alert('Redirecting to registration page...');
                // In a real app, you would redirect to registration page
            });
            
            // Social login buttons
            document.querySelectorAll('.social-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const platform = this.getAttribute('aria-label').replace('Login with ', '');
                    alert(`Redirecting to ${platform} login...`);
                    // In a real app, you would redirect to OAuth login
                });
            });
        });
    </script>
</body>
</html>
				<!-- END LOGIN SECTION -->

				<!-- BEGIN JAVASCRIPT -->
				<script src="../../assets/js/libs/jquery/jquery-1.11.2.min.js"></script>
				<script src="../../assets/js/libs/jquery/jquery-migrate-1.2.1.min.js"></script>
				<script src="../../assets/js/libs/bootstrap/bootstrap.min.js"></script>
				<script src="../../assets/js/libs/spin.js/spin.min.js"></script>
				<script src="../../assets/js/libs/autosize/jquery.autosize.min.js"></script>
				<script src="../../assets/js/libs/nanoscroller/jquery.nanoscroller.min.js"></script>
				<script src="../../assets/js/core/source/App.js"></script>
				<script src="../../assets/js/core/source/AppNavigation.js"></script>
				<script src="../../assets/js/core/source/AppOffcanvas.js"></script>
				<script src="../../assets/js/core/source/AppCard.js"></script>
				<script src="../../assets/js/core/source/AppForm.js"></script>
				<script src="../../assets/js/core/source/AppNavSearch.js"></script>
				<script src="../../assets/js/core/source/AppVendor.js"></script>
				<script src="../../assets/js/core/demo/Demo.js"></script>
				<!-- END JAVASCRIPT -->

			</body>
		</html>
