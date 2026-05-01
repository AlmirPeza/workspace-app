<?php
session_start(); // Resume session to identify the logged-in user
require_once 'db.php'; // Include database connection ($conn)

header('Content-Type: application/json'); // Tell client we’re returning JSON

// 1. Authentication check: if no user_id in session, reject the request
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$user_id = (int)$_SESSION['user_id'];                                  // Current user’s ID
$workspace_id = isset($_GET['workspace_id']) ? (int)$_GET['workspace_id'] : null;  // Optional URL param

// 2. Prepare SQL: fetch one workspace if ID given, else fetch all for this user
if ($workspace_id) {
    $stmt = $conn->prepare("
        SELECT workspace_id, name, title, template_type, tasks
        FROM workspaces
        WHERE user_id = ? AND workspace_id = ?
    ");
    $stmt->bind_param("ii", $user_id, $workspace_id);
} else {
    $stmt = $conn->prepare("
        SELECT workspace_id, name, title, template_type, tasks
        FROM workspaces
        WHERE user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();                        // Run the query
$result = $stmt->get_result();           // Grab the result set

$workspaces = [];                        // Will hold decoded rows
while ($row = $result->fetch_assoc()) {
    // 3. Decode the JSON-encoded `tasks` column
    $row['tasks'] = json_decode($row['tasks'], true);
    if ($row['tasks'] === null) {
        error_log("load_workspace.php: JSON decode failed for workspace {$row['workspace_id']}");
        $row['tasks'] = []; // Fallback on error
    }
    $workspaces[] = $row;                // Collect into array
}

// 4. Return results or an error if none found
if (!empty($workspaces)) {
    if ($workspace_id) {
        // Single workspace requested
        echo json_encode(['success' => true, 'workspace' => $workspaces[0]]);
    } else {
        // No ID => return list
        echo json_encode(['success' => true, 'workspaces' => $workspaces]);
    }
} else {
    error_log("load_workspace.php: no workspaces for user_id $user_id");
    echo json_encode(['success' => false, 'message' => 'No workspaces found']);
}

$stmt->close(); // Clean up
$conn->close();
