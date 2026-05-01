<?php
// Restrict session cookie to this app’s path, then start/resume session
session_set_cookie_params(['path' => '/']);
session_start();

// If user not logged in, redirect to sign-in page
if (!isset($_SESSION['user_id'])) {
    header("Location: /workspace_app/signin.php");
    exit();
}

// Grab the workspace_id from URL (if resuming an existing workspace)
$workspace_id = isset($_GET['workspace_id']) ? (int)$_GET['workspace_id'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Card Template - w1853174 Workspace</title>

  <!-- Bootstrap CSS for layout & components -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet"/>
  <!-- App-wide styles -->
  <link rel="stylesheet" href="/~w1853174/workspace_app/css/styles.css"/>
<script src="/~w1853174/workspace_app/cards/cards.js"></script>
  <!-- Card-specific overrides -->
  <style>
    /* Body & font */
    body {
      font-family: 'Poppins', sans-serif;
      background: #f8f9fa;
      margin: 0;
    }
    /* Top nav styling */
    .workspace-header {
      background: white;
      padding: 15px 20px;
      display: flex; justify-content: space-between; align-items: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    /* Logo/title */
    .workspace-title {
      font-size: 1.5rem; font-weight: bold;
      text-decoration: none; color: black;
    }
    /* Editable title input */
    .title-input {
      width: 300px; font-size: 1.5rem; font-weight: bold;
      border: none; text-align: center;
    }
    .title-input:focus { outline: none; border-bottom: 2px solid #007bff; }
    /* Grid of cards */
    .cards-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px; padding: 20px;
    }
    /* Individual card box */
    .card-wrapper {
      background: white; border: 1px solid #dee2e6;
      border-radius: 5px; padding: 10px;
      display: flex; flex-direction: column; gap: 10px;
      min-width: 250px;
    }
    /* Header inside each card */
    .card-header {
      font-weight: bold; display: flex; justify-content: space-between;
      border-bottom: 1px solid #ccc; padding-bottom: 5px;
    }
    /* Task textarea */
    .task-textarea {
      width: 100%; height: 120px; resize: vertical;
      border: 1px solid #dee2e6; border-radius: 4px; padding: 6px;
    }
    .task-textarea:focus { border-color: #007bff; outline: none; }
    /* Bottom row of action buttons */
    .card-actions {
      display: flex; gap: 10px; flex-wrap: wrap;
    }
    /* Control‐card buttons style */
    .control-card .btn { width: 100%; margin-bottom: 10px; }
    /* Toast container (save notification) */
    .toast-container {
      position: fixed; top: 20px; right: 20px; z-index: 1055;
    }
    /* Highlight pinned cards in gold */
    .custom-card.pinned {
      border: 2px solid #ffc107 !important;
    }
    /* Responsive: single‐column on small screens */
    @media (max-width: 768px) {
      .cards-container { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <!-- Top navigation bar -->
  <nav class="navbar workspace-header sticky-top">
    <!-- Back to board -->
    <a href="../my_board.php" class="workspace-title">w1853174 Workspace</a>
    <!-- Editable workspace title -->
    <input 
      type="text" id="workspaceTitle" 
      class="form-control title-input" 
      placeholder="Workspace Title" 
    />
    <div class="d-flex gap-2">
      <!-- Logout button -->
      <a href="../php/logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
  </nav>

  <!-- Save‐confirmation toast -->
  <div class="toast-container">
    <div id="saveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <strong class="me-auto">Notification</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
      </div>
      <div class="toast-body">Workspace saved</div>
    </div>
  </div>

  <div class="container mt-4">
    <!-- Search bar filters both default and custom cards -->
    <div class="mb-3 text-center">
      <input 
        type="text" id="searchInput" 
        class="form-control mx-auto" 
        style="max-width:400px;" 
        placeholder="Search cards..." 
        oninput="searchCards()"
      >
    </div>

    <!-- Default To-Do/Doing/Done cards -->
    <div class="cards-container" id="defaultCards">
      <!-- To Do column -->
      <div class="card-wrapper default-card" data-status="todo">
        <div class="card-header">To Do</div>
        <textarea class="task-textarea" placeholder="Task details..." oninput="updateTaskText(this,'todo',0)"></textarea>
        <div class="card-actions">
          <select class="form-select w-auto mark-as" onchange="markDefault(this,'todo',0)">
            <option>Status</option>
            <option value="todo">To Do</option>
            <option value="doing">Doing</option>
            <option value="done">Done</option>
          </select>
          <button class="btn btn-outline-primary btn-sm attach-btn" onclick="attachFile(this,'todo',0)">Attach</button>
        </div>
      </div>

      <!-- Doing column -->
      <div class="card-wrapper default-card" data-status="doing">
        <div class="card-header">Doing</div>
        <textarea class="task-textarea" placeholder="Task details..." oninput="updateTaskText(this,'doing',0)"></textarea>
        <div class="card-actions">
          <select class="form-select w-auto mark-as" onchange="markDefault(this,'doing',0)">
            <option>Status</option>
            <option value="todo">To Do</option>
            <option value="doing">Doing</option>
            <option value="done">Done</option>
          </select>
          <button class="btn btn-outline-primary btn-sm attach-btn" onclick="attachFile(this,'doing',0)">Attach</button>
        </div>
      </div>

      <!-- Done column -->
      <div class="card-wrapper default-card" data-status="done">
        <div class="card-header">Done</div>
        <textarea class="task-textarea" placeholder="Task details..." oninput="updateTaskText(this,'done',0)"></textarea>
        <div class="card-actions">
          <select class="form-select w-auto mark-as" onchange="markDefault(this,'done',0)">
            <option>Status</option>
            <option value="todo">To Do</option>
            <option value="doing">Doing</option>
            <option value="done">Done</option>
          </select>
          <button class="btn btn-outline-primary btn-sm attach-btn" onclick="attachFile(this,'done',0)">Attach</button>
        </div>
      </div>

      <!-- Control card: Go to Pinned, Add, Rename, Save -->
      <div class="card-wrapper control-card">
        <button class="btn btn-warning" id="goToPinnedBtn">Go to Pinned</button>
        <button class="btn btn-primary" onclick="addNewCard()">Add New Card</button>
        <button class="btn btn-outline-primary" onclick="renameWorkspace()">Rename Workspace</button>
        <button class="btn btn-success" onclick="saveWorkspace()">Save Workspace</button>
      </div>
    </div>

    <!-- Container where custom cards appear -->
    <div class="cards-container mt-4" id="customCardsContainer"></div>
  </div>

  <!-- Bootstrap JS bundle (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- App logic for cards (add, pin, rename, remove, save, search) -->
  <script src="cards.js"></script>
</body>
</html>
