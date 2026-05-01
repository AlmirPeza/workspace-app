<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up – w1853174 Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/workspace_app/css/styles.css">
    <style>
        .signup-container {
            max-width: 400px;
            margin: 100px auto 0;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .signup-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #343a40;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-weight: bold;
            color: #343a40;
        }
        .form-group input {
            border-radius: 4px;
        }
        .btn-signup {
            width: 100%;
            background-color: #007bff;
            border: none;
        }
        .btn-signup:hover {
            background-color: #0056b3;
        }
        .signin-link {
            text-align: center;
            margin-top: 15px;
        }
        .signin-link a {
            color: #007bff;
            text-decoration: none;
        }
        .signin-link a:hover {
            text-decoration: underline;
        }
        .alert {
            margin-bottom: 20px;
        }
        .workspace-header {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .workspace-title {
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
            color: black;
        }
    </style>
</head>
<body>
    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    ?>
    <nav class="navbar workspace-header px-3">
        <a href="/workspace_app/index.php" class="workspace-title">w1853174 Workspace</a>
    </nav>

    <div class="container">
        <div class="signup-container">
            <h2>Sign Up</h2>
            <?php
            session_start();
            if (!empty($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
                $_SESSION['success'] = '';
            }
            if (!empty($_SESSION['error'])) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error']) . '</div>';
                $_SESSION['error'] = '';
            }
            ?>
            <form action="/workspace_app/php/signup.php" method="POST" id="signupForm" novalidate>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        class="form-control" 
                        id="email" 
                        name="email" 
                        placeholder="e.g., user@example.com" 
                        required 
                        aria-label="Email address"
                    >
                    <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password" 
                        required 
                        minlength="6"
                        aria-label="Password"
                    >
                    <div class="invalid-feedback">Password must be at least 6 characters long.</div>
                </div>
                <button 
                    type="submit" 
                    class="btn btn-primary btn-signup" 
                    aria-label="Sign up"
                >
                    Sign Up
                </button>
            </form>
            <div class="signin-link">
                <p>
                    Already have an account?
                    <a href="/workspace_app/signin.php" aria-label="Sign in to your account">Sign In</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Client-side form validation
        (function () {
            'use strict';
            const form = document.getElementById('signupForm');
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        })();
    </script>
</body>
</html>
