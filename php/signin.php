<?php
// Debug: Enable error display
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Processes the “Sign In” form submission, authenticates the user,
// and on success redirects to My Board; on failure, sets an error message
// and redirects back to the sign-in page.

// 1. Resume session so we can store error messages and user state
session_start();
error_log("Signin.php: Session started, session data: " . print_r($_SESSION, true));

// 2. Include database connection (provides $conn)
require_once 'db.php';
error_log("Signin.php: Database connection included");

// 3. Ensure the error message slot exists
if (!isset($_SESSION['error'])) {
    $_SESSION['error'] = '';
}

// 4. Only handle POST requests (form submissions)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Signin.php: POST request received");
    
    // 4.1. Retrieve and trim the submitted email & password
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    error_log("Signin.php: Email: $email, Password length: " . strlen($password));

    // 4.2. Basic validation: both fields are required
    if ($email === '' || $password === '') {
        $_SESSION['error'] = 'Please fill in all fields.';
        error_log("Signin failed: Empty email or password");
        header('Location: /workspace_app/signin.php');
        exit();
    }

    // 5. Look up the user record by email
    $stmt = $conn->prepare("
        SELECT id, email, password
        FROM users
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    error_log("Signin.php: Queried users table, rows: " . $result->num_rows);

    // 6. If we found exactly one matching user...
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 6.1. Verify the submitted password against the stored hash
        if (password_verify($password, $user['password'])) {
            // 6.2. Authentication successful: store user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email']   = $user['email'];
            error_log("Signin successful for email: $email");
            header('Location: /workspace_app/my_board.php');
            exit();
        } else {
            // 6.4. Password mismatch
            $_SESSION['error'] = 'Invalid email or password.';
            error_log("Signin failed: Password mismatch for email $email");
            header('Location: /workspace_app/signin.php');
            exit();
        }
    } else {
        // 7. No user found with that email
        $_SESSION['error'] = 'Invalid email or password.';
        error_log("Signin failed: No user found for email $email");
        header('Location: /workspace_app/signin.php');
        exit();
    }

    // 8. Clean up database resources
    $stmt->close();
    $conn->close();
} else {
    // 9. If someone navigates here via GET, send them back to the form
    error_log("Signin.php: Non-POST request, redirecting");
    header('Location: /workspace_app/signin.php');
    exit();
}
?>