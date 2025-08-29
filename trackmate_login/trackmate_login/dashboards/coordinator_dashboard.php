<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "coordinator") {
    header("Location: ../login.php");
    exit;
}
$name = $_SESSION["name"] ?? "Coordinator";
$userId = $_SESSION["user_id"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Coordinator Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f7fb; margin:0; }
    header { background:#3b82f6; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
    header h1 { margin:0; font-size:20px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; }

    .container { padding:30px; }
    .welcome { margin-bottom:20px; }

    .grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:20px; }
    .card { background:#fff; padding:20px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center; transition:.2s; }
    .card:hover { transform:translateY(-5px); }
    .card h3 { margin:10px 0; font-size:18px; }
    .card p { font-size:14px; color:#555; min-height:40px; }
    .btn { display:inline-block; margin-top:10px; padding:8px 14px; border-radius:8px; background:#3b82f6; color:#fff; text-decoration:none; font-weight:bold; }
    .icon { font-size:40px; }
  </style>
</head>
<body>
  <header>
    <h1>Coordinator Dashboard</h1>
    <a href="../logout.php">Logout</a>
  </header>

  <div class="container">
    <div class="welcome">
      <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>
      <p>Your User ID: <?php echo htmlspecialchars($userId); ?></p>
    </div>

    <div class="grid">
      <div class="card">
        <div class="icon">👨‍🎓</div>
        <h3>Manage Students</h3>
        <p>Add, update, or remove student accounts.</p>
        <a class="btn" href="manage_students.php">Open</a>
      </div>

      <div class="card">
        <div class="icon">⏱</div>
        <h3>Monitor Logins</h3>
        <p>Track student time-ins and time-outs.</p>
        <a class="btn" href="monitor_logins.php">Open</a>
      </div>

      <div class="card">
        <div class="icon">📅</div>
        <h3>Attendance Review</h3>
        <p>Check student attendance records.</p>
        <a class="btn" href="attendance_review.php">Open</a>
      </div>

      <div class="card">
        <div class="icon">📝</div>
        <h3>Review Tasks & Logs</h3>
        <p>View submitted tasks and daily logs.</p>
        <a class="btn" href="review_tasks_logs.php">Open</a>
      </div>

      <div class="card">
        <div class="icon">⭐</div>
        <h3>Evaluate Students</h3>
        <p>Provide performance evaluations.</p>
        <a class="btn" href="evaluate_students.php">Open</a>
      </div>
    </div>
  </div>
</body>
</html>
