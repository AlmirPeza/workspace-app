<?php
session_set_cookie_params(['path' => '/']);  // Scope session cookie to the app root
session_start();

// Log session for debugging (optional)
error_log('Session ID: ' . session_id());
error_log('User ID in session: ' . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Not set'));
error_log('Session save path: ' . session_save_path());
error_log('Session data: ' . print_r($_SESSION, true));

$session_file = session_save_path() . '/sess_' . session_id();
if (file_exists($session_file)) {
    error_log('Raw session file: ' . file_get_contents($session_file));
} else {
    error_log('Session file not found');
}

// If not signed in, send to sign-in
if (!isset($_SESSION['user_id'])) {
    header("Location: /workspace_app/signin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/workspace_app/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>w1853174 Workspace</title>

    <!-- Bootstrap & fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Global styles -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Page-specific overrides -->
    <style>
      body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);
        color:#333; margin:0;
      }
      .navbar { background:#fff; padding:8px 20px; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
      .navbar-logo { max-height:50px; display:block; margin:0 auto; }
      .btn-login { background:#000;color:#fff;border:none;transition:background-color .3s }
      .btn-login:hover { background:#333 }
      .hero-section { text-align:center; padding:40px 20px; background:transparent }
      .hero-section h1 { font-size:2.8rem;font-weight:600;color:#5C2D91;margin-bottom:20px }
      .hero-section p { font-size:1.3rem;color:#666; margin-bottom:40px; max-width:600px; margin:0 auto; white-space:pre-line }
      .template-card { position:relative; overflow:hidden; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1); transition:transform .3s,box-shadow .3s; background:#fff; margin-bottom:30px; cursor:pointer; height:500px; display:flex;flex-direction:column;justify-content:space-between }
      .template-card:hover { transform:translateY(-10px); box-shadow:0 12px 30px rgba(0,0,0,0.15) }
      .template-card img { width:100%; height:275px; object-fit:cover; border-bottom:3px solid #5C2D91 }
      .template-card .card-body { padding:20px 20px 30px; text-align:center; flex-grow:1; display:flex; flex-direction:column; justify-content:flex-start }
      .template-card .card-title { font-size:1.4rem; font-weight:600; color:#5C2D91; margin-bottom:10px }
      .template-card .card-text { font-size:1rem; color:#666; margin-bottom:15px }
      .template-card .btn-select { background:#5C2D91;color:#fff;border:none;padding:10px 20px;border-radius:25px;transition:background-color .3s;margin-top:auto }
      .template-card .btn-select:hover { background:#4a2375 }
      @media (max-width:768px) {
        .hero-section h1 { font-size:2rem }
        .hero-section p { font-size:1.1rem }
        .template-card { height:400px }
        .template-card img { height:225px }
      }
    </style>
</head>
<body>
  <nav class="navbar workspace-header sticky-top px-3">
    <div class="container">
      <img src="assets/images/logo.png" alt="Univ Logo" class="navbar-logo">
      <a href="my_board.php" class="btn btn-login">My Board</a>
    </div>
  </nav>

  <div class="hero-section">
    <h1>Set Up Your Environment</h1>
    <p>Manage your notes and tasks with ease</p>
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="card template-card" role="button" onclick="location.href='cards/cards.php'">
            <img src="assets/images/cards.jpg" alt="Card Template" onerror="this.src='assets/images/fallback.jpg'">
            <div class="card-body">
              <h5 class="card-title">Card Template</h5>
              <p class="card-text">Organize tasks in a Kanban-style board with To Do, Doing, and Done.Drag and drop cards effortlessly to update status and maintain clear workflow visibility.</p>
              <button class="btn btn-select" onclick="location.href='cards/cards.php'">Select</button>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card template-card" role="button" onclick="location.href='tables/table.php'">
            <img src="assets/images/table.png" alt="Table Template" onerror="this.src='assets/images/fallback.jpg'">
            <div class="card-body">
              <h5 class="card-title">Table Template</h5>
              <p class="card-text">Manage tasks in a structured table format with editable rows.Benefit from inline editing and sortable columns for precise task tracking and reporting.</p>
              <button class="btn btn-select" onclick="location.href='tables/table.php'">Select</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll('img').forEach(img => {
      img.addEventListener('error', ()=>console.log('Load error:',img.src));
      img.addEventListener('load', ()=>console.log('Loaded:',img.src));
    });
  </script>
</body>
</html>