<?php
$targetDir = "uploads/";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["attachment"]) && isset($_POST["workspace_id"]) && isset($_POST["task_id"])) {
        $workspaceId = intval($_POST["workspace_id"]);
        $taskId = htmlspecialchars($_POST["task_id"]);
        $fileName = basename($_FILES["attachment"]["name"]);
        $targetFile = $targetDir . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $targetFile)) {
            // Connect to database
            $conn = new mysqli("localhost", "root", "", "workspace_db");
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Save metadata
            $stmt = $conn->prepare("INSERT INTO attachments (workspace_id, task_id, file_name, file_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $workspaceId, $taskId, $fileName, $targetFile);
            $stmt->execute();
            $stmt->close();
            $conn->close();

            echo json_encode(["success" => true, "message" => "File uploaded."]);
        } else {
            echo json_encode(["success" => false, "message" => "Upload failed."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Missing data."]);
    }
}
?>
