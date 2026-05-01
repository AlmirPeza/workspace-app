<?php
session_set_cookie_params(['path' => '/']);  // ensure session cookie is sent on all app paths
session_start();                             // start or resume session to track login

// redirect if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: /workspace_app/signin.php");
    exit();
}

require_once 'php/db.php';                   // load database connection
$user_id = $_SESSION['user_id'];             // retrieve logged-in user ID

// prepare and execute query to fetch this user’s workspaces
$stmt = $conn->prepare("
    SELECT workspace_id, name, title, template_type 
    FROM workspaces 
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// collect all workspaces into array
$workspaces = [];
while ($row = $result->fetch_assoc()) {
    $workspaces[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">                             <!-- document encoding -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- responsive -->
    <title>My Board - w1853174 Workspace</title>        <!-- browser title -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> <!-- bootstrap -->
    <link rel="stylesheet" href="css/styles.css">        <!-- global styles -->
    <style>
        /* header bar styling */
        .workspace-header {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 20px;
        }
        /* title link styling */
        .workspace-title {
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
            color: black;
        }
        /* card hover shadow */
        .workspace-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #000;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .workspace-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        /* card body layout */
        .workspace-card .card-body {
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .workspace-card .card-title {
            font-size: 1.2rem;
            font-weight: bold;
        }
        /* separator line under header */
        .separator-line {
            border-top: 1px solid #000;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar workspace-header sticky-top px-3">
        <div class="container d-flex justify-content-between align-items-center">
            <!-- logo or home link -->
            <a href="index.php" class="workspace-title">w1853174 Workspace</a>
            <div>
                <!-- sign out button -->
                <a href="php/logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- button to create new workspace -->
            <a href="index.php" class="btn btn-primary">Create New Workspace</a>
            <h2>My Board</h2>
            <!-- filter input for workspace titles -->
            <input
                type="text"
                class="form-control w-25"
                id="searchTitle"
                placeholder="Search Title"
                oninput="filterWorkspaces()"
            >
        </div>
        <hr class="separator-line">

        <div class="row" id="workspaceList">
            <?php if (empty($workspaces)): ?>
                <!-- message when no workspaces exist -->
                <div class="col-12 text-center text-muted">
                    No workspaces found. Create a new one to get started!
                </div>
            <?php else: ?>
                <?php foreach ($workspaces as $ws): ?>
                    <div
                        class="col-md-4 mb-4 workspace-item"
                        data-title="<?php echo htmlspecialchars($ws['title']); ?>"
                    >
                        <div class="card workspace-card">
                            <div class="card-body">
                                <!-- display workspace title -->
                                <h5 class="card-title">
                                    Workspace Name: <?php echo htmlspecialchars($ws['title']); ?>
                                </h5>
                                <!-- display template type -->
                                <p class="mb-3">
                                    <strong>Template:</strong>
                                    <?php echo ucfirst($ws['template_type']); ?> Template
                                </p>
                                <div class="d-flex gap-2 justify-content-between">
                                    <!-- resume button -->
                                    <a
                                        href="<?php echo $ws['template_type'] === 'cards'
                                            ? 'cards/cards.php'
                                            : 'tables/table.php'; ?>?workspace_id=<?php echo $ws['workspace_id']; ?>"
                                        class="btn btn-primary"
                                    >Resume</a>
                                    <!-- delete button triggers AJAX -->
                                    <button
                                        class="btn btn-danger"
                                        onclick="deleteWorkspace(<?php echo $ws['workspace_id']; ?>)"
                                    >Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // send deletion request for specified workspace ID
        function deleteWorkspace(id) {
            if (!confirm('Are you sure you want to delete this workspace?')) return;
            fetch('php/delete_workspace.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ workspace_id: id })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();     // refresh list on success
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
        // filter displayed workspaces by title input
        function filterWorkspaces() {
            const term = document.getElementById('searchTitle').value.toLowerCase();
            document.querySelectorAll('.workspace-item').forEach(item => {
                const title = item.getAttribute('data-title').toLowerCase();
                item.style.display = title.includes(term) ? '' : 'none';
            });
        }
    </script>
</body>
</html>