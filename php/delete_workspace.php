<?php
// Start the session so we can check the logged-in user
session_start();

// Include the database connection ($conn)
require_once 'db.php';

// Tell the client we're returning JSON
header('Content-Type: application/json');

// 1. Authentication check  
// If there’s no user_id in session, the user isn’t signed in.
// Return an error JSON so the frontend can alert the user.
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

// Retrieve the authenticated user’s ID
$user_id = $_SESSION['user_id'];

// 2. Read & parse the incoming JSON body
$raw_data = file_get_contents('php://input');
$data = json_decode($raw_data, true);

// Validate that we got a workspace_id
if (!$data || !isset($data['workspace_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

// Cast to int to prevent SQL injection
$workspace_id = (int)$data['workspace_id'];

// 3. Prepare and execute the DELETE query
// Only delete if the workspace belongs to this user
$stmt = $conn->prepare("
    DELETE FROM workspaces 
    WHERE workspace_id = ? 
      AND user_id = ?
");
$stmt->bind_param("ii", $workspace_id, $user_id);

if ($stmt->execute()) {
    // Check how many rows were affected
    if ($stmt->affected_rows > 0) {
        // Success: workspace existed and was owned by this user
        echo json_encode(['success' => true, 'message' => 'Workspace deleted successfully']);
    } else {
        // No rows: either it didn’t exist or belonged to someone else
        echo json_encode(['success' => false, 'message' => 'Workspace not found or not authorized']);
    }
} else {
    // Log the SQL error for debugging, and inform the client
    error_log("Database error in delete_workspace.php: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}

// 4. Clean up
$stmt->close();
$conn->close();
