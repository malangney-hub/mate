<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "student") {
    header("Location: ../login.php");
    exit;
}
$name = $_SESSION["name"] ?? "Student";
$user_id = $_SESSION["user_id"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f4f8;
      color: #333;
    }
    header {
      background: #3b82f6;
      color: white;
      padding: 20px;
      text-align: center;
    }
    header h1 {
      margin: 0;
      font-size: 28px;
    }
    .container {
      max-width: 900px;
      margin: 30px auto;
      padding: 20px;
    }
    .card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    .card:hover {
      transform: translateY(-3px);
    }
    .welcome {
      font-size: 20px;
      margin-bottom: 10px;
    }
    .userid {
      font-size: 14px;
      color: #666;
    }
    .btn {
      display: inline-block;
      background: #ef4444;
      color: white;
      padding: 10px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.2s ease;
    }
    .btn:hover {
      background: #dc2626;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }
    .feature {
      text-align: center;
      padding: 20px;
    }
    .feature h3 {
      margin: 10px 0;
      color: #3b82f6;
    }
  </style>
</head>
<body>
  <header>
    <h1>📘 Student Dashboard</h1>
  </header>

  <div class="container">
    <div class="card">
      <div class="welcome">Welcome, <strong><?php echo htmlspecialchars($name); ?></strong> 🎉</div>
      <div class="userid">Your User ID: <strong><?php echo htmlspecialchars($user_id); ?></strong></div>
      <p style="margin-top:15px;">
        <a href="../logout.php" class="btn">Logout</a>
      </p>
    </div>

    <div class="grid">
      <div class="card feature">
        <h3>🕒 Attendance</h3>
        <p>View your time-in / time-out records.</p>
      </div>
      <div class="card feature">
        <h3>📝 Tasks</h3>
        <p>Submit and track your daily tasks and logs.</p>
      </div>
      <div class="card feature">
        <h3>📊 Progress</h3>
        <p>Check your rendered OJT hours vs required hours.</p>
      </div>
      <div class="card feature">
        <h3>📨 Messages</h3>
        <p>Receive updates from your coordinator.</p>
      </div>
    </div>
  </div>
</body>
</html>
