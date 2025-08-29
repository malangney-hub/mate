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
  <title>Review Tasks & Logs</title>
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
    <h1>Review Tasks & Logs</h1>
    <a href="dashboard.php">⬅ Back</a>
  </header>

  <div class="container">
    <table>
      <tr>
        <th>Student</th>
        <th>Task</th>
        <th>Daily Log</th>
        <th>Date</th>
      </tr>
      <tr>
        <td>Maria Santos</td>
        <td>Prepare report</td>
        <td>Worked on financial data</td>
        <td>2025-08-30</td>
      </tr>
    </table>
  </div>
</body>
</html>
