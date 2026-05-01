<?php
// table.php – Table-based workspace template page

// 1. Ensure session cookies are scoped to the app path, then start session
session_set_cookie_params(['path' => '/']);
session_start();

// 2. If user not logged in, show alert and redirect back to 'My Board'
if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger text-center">'
        . 'Please sign in to access this page.'
        . '</div>';
    header("Refresh: 1; url=../my_board.php");
    exit();
}

// 3. Capture optional workspace_id from query string for loading/saving
$workspace_id = isset($_GET['workspace_id'])
    ? (int)$_GET['workspace_id']
    : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- 4. Meta tags for character set and responsive behavior -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Template – w1853174 Workspace</title>

    <!-- 5. Stylesheets: Bootstrap, Google Fonts, global styles, table-specific -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="table.css">
</head>
<body>
    <!-- 6. Navigation bar with link back to My Board, workspace title input, template switch & logout -->
    <nav class="navbar workspace-header px-3 sticky-top px-3">
        <!-- My Board link -->
        <a href="../my_board.php" class="workspace-title">w1853174 Workspace</a>

        <!-- Editable workspace title -->
        <input
            type="text"
            id="workspaceTitle"
            class="form-control title-input mx-auto"
            placeholder="Add Workspace Title..."
            aria-label="Workspace title"
        >

        <!-- Switch to Cards template and Logout buttons -->
        <div class="d-flex gap-2">
            <a href="../php/logout.php" class="btn btn-outline-danger" aria-label="Logout">
                Logout
            </a>
        </div>
    </nav>

    <!-- 7. Main container -->
    <div class="container mt-4">
        <!-- 7a. Toast notification for save confirmation -->
        <div class="toast-container">
            <div
                id="saveToast"
                class="toast"
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
            >
                <div class="toast-header">
                    <strong class="me-auto">Notification</strong>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="toast"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="toast-body">
                    Workspace saved
                </div>
            </div>
        </div>

        <!-- 7b. Search bar to filter rows -->
        <div class="search-bar mx-auto">
            <input
                type="text"
                id="searchInput"
                class="form-control"
                placeholder="Search rows..."
                aria-label="Search rows"
            >
        </div>

        <!-- 7c. Default status rows (To Do, Doing, Done) and control panel -->
        <div class="row">
            <!-- Left: the three built-in rows -->
            <div class="col-md-8 default-rows">
                <?php
                // Iterate over the three default statuses
                foreach (["todo" => "To Do", "doing" => "Doing", "done" => "Done"] as $status => $label):
                ?>
                    <div
                        class="card default-row mt-3"
                        data-status="<?php echo $status; ?>"
                    >
                        <div class="card-header">
                            <!-- Display the human‐readable label -->
                            <span class="default-title"><?php echo $label; ?></span>
                        </div>
                        <div class="card-body">
                            <!-- Textarea for task content -->
                            <textarea
                                class="task-textarea"
                                placeholder="Start Writing..."
                                aria-label="Task description"
                            ></textarea>
                            <!-- Attachment previews will go here -->
                            <div class="attachments" id="attachments-<?php echo $status; ?>-0"></div>
                            <!-- Status dropdown and Attach button -->
                            <div class="card-actions mt-2">
                                <select
                                    class="form-select status-select d-inline-block w-auto"
                                    aria-label="Status select for <?php echo $label; ?>"
                                >
                                    <option>Status</option>
                                    <option value="todo">To Do</option>
                                    <option value="doing">Doing</option>
                                    <option value="done">Done</option>
                                </select>
                                <button
                                    class="btn btn-sm btn-outline-primary attach-btn"
                                    aria-label="Attach file"
                                >Attach</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: control panel for workspace actions -->
            <div class="col-md-4 control-div">
                <div class="card control-card">
                    <div class="card-body d-flex flex-column gap-2">
                        <!-- Rename, Save, Add New Row buttons -->
                        <button
                            id="renameWorkspaceBtn"
                            class="btn btn-outline-primary"
                            aria-label="Rename workspace"
                        >Rename Workspace</button>
                        <button
                            id="saveWorkspaceBtn"
                            class="btn btn-success"
                            aria-label="Save workspace"
                        >Save Workspace</button>
                        <button
                            id="addNewRowBtn"
                            class="btn btn-primary"
                            aria-label="Add new row"
                        >Add New Row</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 7d. Container where dynamic custom rows will be injected by JS -->
        <div id="customRows" class="mt-4"></div>
    </div>

    <!-- 8. Scripts: Bootstrap JS bundle and the table.js.php logic -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="table.js.php"></script>
</body>
</html>
