<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In – w1853174 Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/workspace_app/css/styles.css">
    <style>
        .signin-container {
            max-width: 400px;
            margin: 100px auto 0;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .signin-container h2 {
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
        .btn-signin {
            width: 100%;
            background-color: #007bff;
            border: none;
        }
        .btn-signin:hover {
            background-color: #0056b3;
        }
        .signup-link {
            text-align: center;
            margin-top: 15px;
        }
        .signup-link a {
            color: #007bff;
            text-decoration: none;
        }
        .signup-link a:hover {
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
    <nav class="navbar workspace-header px-3">
        <a href="/workspace_app/my_board.php" class="workspace-title">w1853174 Workspace</a>
    </nav>

    <div class="container">
        <div class="signin-container">
            <h2>Sign In</h2>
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
            <form action="/workspace_app/php/signin.php" method="POST">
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
                        aria-label="Password"
                    >
                </div>
                <button 
                    type="submit" 
                    class="btn btn-primary btn-signin" 
                    aria-label="Sign in"
                >
                    Sign In
                </button>
            </form>
            <div class="signup-link">
                <p>
                    Don't have an account?
                    <a href="/workspace_app/signup.php" aria-label="Sign up for a new account">Sign Up</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>