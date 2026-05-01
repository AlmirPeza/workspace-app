<?php
// Handles an AJAX file upload for attaching documents to a task within a workspace.

// 1. Start the session to identify the logged-in user
session_start();

// 2. Set the response header to JSON (JavaScript expects JSON back)
header('Content-Type: application/json');

// 3. Ensure the user is authenticated
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'User not logged in'
    ]);
    exit();
}
$user_id = (int)$_SESSION['user_id'];

// 4. Validate required POST fields: workspace_id and task_id
$workspace_id = isset($_POST['workspace_id']) ? (int)$_POST['workspace_id'] : null;
$task_id      = isset($_POST['task_id'])      ? (int)$_POST['task_id']      : null;

if (!$workspace_id || !$task_id) {
    echo json_encode([
        'success' => false,
        'message' => 'Workspace ID and Task ID are required'
    ]);
    exit();
}

// 5. Prepare the uploads directory
$upload_dir = __DIR__ . '/uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// 6. Ensure the directory is writable
if (!is_writable($upload_dir)) {
    echo json_encode([
        'success' => false,
        'message' => 'Upload directory is not writable'
    ]);
    exit();
}

// 7. Check that a file was sent in the "file" field
if (!isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
    echo json_encode([
        'success' => false,
        'message' => 'No file uploaded'
    ]);
    exit();
}

$file = $_FILES['file'];

// 8. Validate MIME type against allowed list
$allowed_types = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'text/plain'
];
if (!in_array($file['type'], $allowed_types, true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid file type. Allowed types: PDF, DOC, DOCX, TXT'
    ]);
    exit();
}

// 9. Enforce a maximum file size (e.g., 5MB)
$max_size = 5 * 1024 * 1024; // bytes
if ($file['size'] > $max_size) {
    echo json_encode([
        'success' => false,
        'message' => 'File size exceeds the maximum limit of 5MB'
    ]);
    exit();
}

// 10. Generate a unique filename and move the uploaded file
$unique_name = uniqid('attach_') . '_' . basename($file['name']);
$destination = $upload_dir . $unique_name;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    echo json_encode([
        'success' => false,
        'message' => 'File upload failed'
    ]);
    exit();
}

// 11. Return success with a dummy attachment ID and filename
//     (In a real app, you'd insert a record into attachments table)
echo json_encode([
    'success'       => true,
    'attachment_id' => uniqid(),
    'filename'      => $unique_name
]);
