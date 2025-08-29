<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "superadmin") {
  header("Location: ../login.php"); exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Admin Dashboard</title></head>
<body>
  <h2>SuperAdmin Dashboard</h2>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION["name"] ?? ""); ?>!</p>
  <p>Your User ID: <?php echo (int)($_SESSION["user_id"] ?? 0); ?></p>
  <a href="../logout.php">Logout</a>
</body></html>
