<?php
// Handles creating or updating a single task within a workspace via AJAX.

// 1. Resume session to get current user
session_start();                     

// 2. Include the database connection ($conn)
require_once 'db.php';              

// 3. We will return JSON
header('Content-Type: application/json');

// 4. Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}
$user_id = (int)$_SESSION['user_id']; // The ID of the currently authenticated user

// 5. Read and decode the JSON payload from the request body
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

// 6. Validate that all required fields are present
if (
    empty($data['workspace_id']) ||
    !isset($data['title']) ||
    !isset($data['content']) ||
    !isset($data['status']) ||
    !isset($data['position'])
) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

// 7. Extract and sanitize inputs
$workspace_id = (int)$data['workspace_id'];
$title        = trim($data['title']);
$content      = trim($data['content']);
$status       = trim($data['status']);
$position     = (int)$data['position'];
$task_id      = isset($data['task_id'])      ? (int)$data['task_id']      : null;
$is_default   = isset($data['is_default'])   ? (int)$data['is_default']   : 0;

// 8. Verify that this workspace belongs to the logged-in user
$stmt = $conn->prepare("
    SELECT 1 
    FROM workspaces 
    WHERE workspace_id = ? 
      AND user_id = ?
");
$stmt->bind_param("ii", $workspace_id, $user_id);
$stmt->execute();
if (!$stmt->get_result()->num_rows) {
    echo json_encode(['success' => false, 'message' => 'Workspace not found']);
    exit();
}
$stmt->close();

// 9. Decide whether to INSERT a new task or UPDATE an existing one
if ($task_id) {
    // Update existing task
    $stmt = $conn->prepare("
        UPDATE tasks 
        SET title = ?, content = ?, status = ?, position = ?
        WHERE task_id = ? 
          AND workspace_id = ?
    ");
    $stmt->bind_param(
        "sssiii",
        $title,
        $content,
        $status,
        $position,
        $task_id,
        $workspace_id
    );
} else {
    // Insert new task
    $stmt = $conn->prepare("
        INSERT INTO tasks 
          (workspace_id, title, content, status, position, is_default) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "isssii",
        $workspace_id,
        $title,
        $content,
        $status,
        $position,
        $is_default
    );
}

// 10. Execute the statement and respond with success/failure
if ($stmt->execute()) {
    if (!$task_id) {
        // New task: retrieve its auto-generated ID
        $task_id = $conn->insert_id;
    }
    echo json_encode(['success' => true, 'task_id' => $task_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

// 11. Clean up
$stmt->close();
$conn->close();
