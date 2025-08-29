<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "coordinator") {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Monitor Logins</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f7fb; margin:0; }
    header { background:#3b82f6; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
    header h1 { margin:0; font-size:20px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; }
    .container { padding:30px; }
    table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; border-radius:8px; overflow:hidden; }
    th, td { padding:12px; border-bottom:1px solid #ddd; text-align:left; }
    th { background:#f0f4f9; }
  </style>
</head>
<body>
  <header>
    <h1>Monitor Logins</h1>
    <a href="dashboard.php">⬅ Back</a>
  </header>

  <div class="container">
    <table>
      <tr>
        <th>Student</th>
        <th>Time In</th>
        <th>Time Out</th>
        <th>Status</th>
      </tr>
      <tr>
        <td>Juan Dela Cruz</td>
        <td>08:00 AM</td>
        <td>05:00 PM</td>
        <td>Present</td>
      </tr>
    </table>
  </div>
</body>
</html>
