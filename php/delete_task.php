<?php
// API endpoint to delete a specific task via AJAX from the workspace page

session_start();                          // Resume the user session (used to check login)
require_once 'db.php';                    // Include database connection ($conn)

header('Content-Type: application/json'); // All responses will be JSON

// If user is not logged in, return error
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in'
    ]);
    exit();                              // Stop further execution
}

$user_id = $_SESSION['user_id'];          // Get logged-in user's ID

// Read raw POST body (JSON) and decode it into an associative array
$raw_data = file_get_contents('php://input');
$data     = json_decode($raw_data, true);

// Validate input: we expect a task_id field
if (!$data || !isset($data['task_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid data'
    ]);
    exit();
}

$task_id = (int)$data['task_id'];         // Cast task_id to integer

// Verify that the requested task belongs to a workspace owned by this user
$stmt = $conn->prepare(
    "SELECT t.task_id
       FROM tasks t
       JOIN workspaces w
         ON t.workspace_id = w.workspace_id
      WHERE t.task_id = ?
        AND w.user_id = ?"
);
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

// If no matching row, the task doesn't exist or isn't owned by this user
if ($result->num_rows === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Task not found'
    ]);
    exit();
}

// Delete the task now that ownership is confirmed
$stmt = $conn->prepare("DELETE FROM tasks WHERE task_id = ?");
$stmt->bind_param("i", $task_id);

if ($stmt->execute()) {
    // Return success flag to the frontend
    echo json_encode(['success' => true]);
} else {
    // On database error, return failure
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
}

$stmt->close();  // Clean up statement
$conn->close();  // Close DB connection
?>
