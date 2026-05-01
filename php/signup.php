<?php
// Debug: Enable error display
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Handles user registration: validates input, checks for existing email, creates a new user account.

// 1. Resume the session to store error/success messages
session_start();
error_log("Signup.php: Session started, session data: " . print_r($_SESSION, true));

// 2. Initialize session error/success slots
$_SESSION['error'] = $_SESSION['error'] ?? '';
$_SESSION['success'] = $_SESSION['success'] ?? '';

// 3. Include the database connection
require_once 'db.php';
error_log("Signup.php: Database connection included");

// Test database connection
try {
    $conn->query("SELECT 1");
    error_log("Signup.php: Database connection test successful");
} catch (Exception $e) {
    $_SESSION['error'] = 'Database connection failed. Please try again later.';
    error_log("Signup.php: Database connection test failed: " . $e->getMessage());
    header('Location: /workspace_app/signup.php');
    exit();
}

// 4. Only process POST requests (form submissions)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Signup.php: POST request received");
    
    // 4.1. Retrieve and trim submitted email and password
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    error_log("Signup.php: Email: $email, Password length: " . strlen($password));

    // 4.2. Validate inputs
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields.';
        error_log("Signup failed: Empty email or password");
        header('Location: /workspace_app/signup.php');
        exit();
    }

    // 4.3. Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email format.';
        error_log("Signup failed: Invalid email format ($email)");
        header('Location: /workspace_app/signup.php');
        exit();
    }

    // 4.4. Validate password length
    if (strlen($password) < 6) {
        $_SESSION['error'] = 'Password must be at least 6 characters long.';
        error_log("Signup failed: Password too short for email $email");
        header('Location: /workspace_app/signup.php');
        exit();
    }

    // 5. Check if the email is already registered
    try {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        if (!$stmt) {
            throw new Exception('Prepare statement failed: ' . $conn->error);
        }
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        error_log("Signup.php: Checked for existing email, rows: " . $result->num_rows);

        if ($result->num_rows > 0) {
            $_SESSION['error'] = 'Email already registered.';
            error_log("Signup failed: Email already registered ($email)");
            $stmt->close();
            header('Location: /workspace_app/signup.php');
            exit();
        }
        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error'] = 'Database error occurred. Please try again.';
        error_log("Signup failed: Database error - " . $e->getMessage());
        header('Location: /workspace_app/signup.php');
        exit();
    }

    // 6. Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    if (!$hashed_password) {
        $_SESSION['error'] = 'Password hashing failed. Please try again.';
        error_log("Signup failed: Password hashing failed for email $email");
        header('Location: /workspace_app/signup.php');
        exit();
    }
    error_log("Signup.php: Password hashed successfully");

    // 7. Insert the new user record
    try {
        error_log("Signup.php: Before insert query");
        $stmt = $conn->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
        if (!$stmt) {
            throw new Exception('Prepare statement failed: ' . $conn->error);
        }
        $stmt->bind_param('ss', $email, $hashed_password);
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Registration successful! Please sign in.';
            error_log("Signup successful for email $email");
            $stmt->close();
            $conn->close();
            header('Location: /workspace_app/signin.php');
            exit();
        } else {
            throw new Exception('Insert failed: ' . $conn->error);
        }
    } catch (Exception $e) {
        if ($conn->errno === 1062) { // Duplicate entry error code
            $_SESSION['error'] = 'Email already registered.';
            error_log("Signup failed: Duplicate email ($email)");
        } else {
            $_SESSION['error'] = 'An error occurred during registration. Please try again.';
            error_log("Signup failed: Database error - " . $e->getMessage());
        }
        if (isset($stmt) && $stmt instanceof mysqli_stmt) {
            $stmt->close();
        }
        $conn->close();
        header('Location: /workspace_app/signup.php');
        exit();
    }
} else {
    // 8. Redirect to signup form for non-POST requests
    error_log("Signup.php: Non-POST request, redirecting");
    header('Location: /workspace_app/signup.php');
    exit();
}
?>