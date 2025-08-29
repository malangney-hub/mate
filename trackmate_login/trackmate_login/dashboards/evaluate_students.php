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
  <title>Evaluate Students</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f7fb; margin:0; }
    header { background:#3b82f6; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
    header h1 { margin:0; font-size:20px; }
    header a { color:#fff; text-decoration:none; font-weight:bold; }
    .container { padding:30px; }
    form { background:#fff; padding:20px; border-radius:8px; max-width:400px; }
    label { display:block; margin:10px 0 5px; }
    select, textarea, button { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ddd; border-radius:6px; }
    button { background:#3b82f6; color:#fff; font-weight:bold; border:none; }
  </style>
</head>
<body>
  <header>
    <h1>Evaluate Students</h1>
    <a href="dashboard.php">⬅ Back</a>
  </header>

  <div class="container">
    <form method="post" action="#">
      <label for="student">Select Student</label>
      <select id="student" name="student">
        <option>Juan Dela Cruz</option>
        <option>Maria Santos</option>
      </select>

      <label for="rating">Performance Rating</label>
      <select id="rating" name="rating">
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Poor</option>
      </select>

      <label for="remarks">Remarks</label>
      <textarea id="remarks" name="remarks" rows="4"></textarea>

      <button type="submit">Submit Evaluation</button>
    </form>
  </div>
</body>
</html>
