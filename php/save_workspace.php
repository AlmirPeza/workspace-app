<?php
// ------------------
// This endpoint is called via AJAX when the user clicks “Save Workspace”
// in either the Cards template (cards/cards.php) or the Table template (tables/table.php).

// 1. Resume the session so we can check $_SESSION['user_id']
session_start();

// 2. Tell the client we’ll return JSON
header('Content-Type: application/json');

// 3. If the user isn’t logged in, bail out immediately
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in'
    ]);
    exit(); // stop execution
}
$user_id = (int) $_SESSION['user_id'];  // the authenticated user’s ID

// 4. Include our database connection ($conn)
require_once 'db.php';

// 5. Ensure proper UTF-8 handling (so emojis, etc. don’t break JSON)
$conn->set_charset('utf8mb4');

// 6. Read the raw POST body (the workspace data) and decode JSON
$raw_data = file_get_contents('php://input');
$data     = json_decode($raw_data, true);

// 7. Validate that we got a proper payload with the fields we need
if (
    !$data
    || !isset($data['name'], $data['title'], $data['template_type'], $data['tasks'])
) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing data'
    ]);
    exit();
}

// 8. Pull out and sanitize each piece
$workspace_id  = isset($data['workspace_id']) && $data['workspace_id'] !== null
                   ? (int) $data['workspace_id']
                   : null;          // null => INSERT, otherwise UPDATE
$name          = trim($data['name']);          // internal identifier
$title         = trim($data['title']);         // displayed heading
$template_type = trim($data['template_type']); // 'cards' or 'tables'
$tasks_json    = $data['tasks'];               // stringified JSON of all tasks

// 9. Quick sanity checks
if ($name === '' || $title === '' || $template_type === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Name, title, and template type are required'
    ]);
    exit();
}

// 10. Validate that tasks_json is valid JSON
if (!json_decode($tasks_json, true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid tasks data'
    ]);
    exit();
}

// 11. Only allow our two template types
$allowed = ['cards','tables'];
if (!in_array($template_type, $allowed, true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid template type'
    ]);
    exit();
}

try {
    // 12. Confirm this user actually exists in `users`
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    if (!$stmt) {
        throw new Exception('User check prepare failed: ' . $conn->error);
    }
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        throw new Exception('User not found');
    }
    $stmt->close();

    // 13. Decide INSERT vs UPDATE based on presence of workspace_id
    if ($workspace_id) {
        // a) UPDATE existing workspace
        $stmt = $conn->prepare("
            UPDATE workspaces
               SET name          = ?,
                   title         = ?,
                   template_type = ?,
                   tasks         = ?
             WHERE workspace_id = ?
               AND user_id      = ?
        ");
        $stmt->bind_param(
            'ssssii',
            $name,
            $title,
            $template_type,
            $tasks_json,
            $workspace_id,
            $user_id
        );
    } else {
        // b) INSERT new workspace
        $stmt = $conn->prepare("
            INSERT INTO workspaces
                (user_id, name, title, template_type, tasks)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            'issss',
            $user_id,
            $name,
            $title,
            $template_type,
            $tasks_json
        );
    }

    // 14. Run the query
    if (!$stmt->execute()) {
        throw new Exception('Save failed: ' . $stmt->error);
    }

    // 15. If this was an INSERT, grab the new ID
    if (!$workspace_id) {
        $workspace_id = $conn->insert_id;
    }

    // 16. Return success (and the workspace_id so the front end can UPDATE next time)
    echo json_encode([
        'success'      => true,
        'workspace_id' => $workspace_id
    ]);

    // 17. Clean up
    $stmt->close();
    $conn->close();
    exit();
} catch (Exception $e) {
    // 18. On any exception, return a JSON error
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    $conn->close();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save workspace: ' . $e->getMessage()
    ]);
    exit();
}
