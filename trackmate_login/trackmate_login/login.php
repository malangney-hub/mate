<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

session_start();
require_once "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "student"; // student | coordinator | superadmin

    if ($email === "" || $password === "") {
        $message = "Please enter email and password.";
    } else {
        // Map role to table + ID field
        $map = [
            "student" => ["table" => "students", "id" => "student_id"],
            "coordinator" => ["table" => "coordinators", "id" => "coordinator_id"],
            "superadmin" => ["table" => "superadmins", "id" => "admin_id"]
        ];

        $m = $map[$role];

        // Prepare and execute query safely
        $stmt = $conn->prepare("SELECT * FROM {$m['table']} WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Check password (plain text for now)
            if ($password === $user["password"]) {
                $_SESSION["role"] = $role;
                $_SESSION["user_id"] = $user[$m["id"]];
                $_SESSION["name"] = ($user["first_name"] ?? $user["username"] ?? "") . " " . ($user["last_name"] ?? "");

                // Redirect based on role
                $redirect = [
                    "student" => "dashboards/student_dashboard.php",
                    "coordinator" => "dashboards/coordinator_dashboard.php",
                    "superadmin" => "dashboards/admin_dashboard.php"
                ];
                header("Location: " . $redirect[$role]);
                exit;
            } else {
                $message = "Incorrect password.";
            }
        } else {
            $message = "Account not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TrackMate Login</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f7fb; display:flex; align-items:center; justify-content:center; height:100vh; }
.card { width: 360px; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
h2 { margin-top:0; }
.row { margin: 10px 0; }
input, select, button { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #dcdde1; }
button { border: none; background: #3b82f6; color: white; font-weight: bold; cursor: pointer; }
.msg { margin-top: 10px; color: #b91c1c; }
</style>
</head>
<body>
<div class="card">
<h2>TrackMate Login</h2>
<?php if ($message): ?><div class="msg"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
<form method="POST" action="">
  <div class="row">
    <label>Role</label>
    <select name="role" required>
      <option value="student">Student</option>
      <option value="coordinator">Coordinator</option>
      <option value="superadmin">SuperAdmin</option>
    </select>
  </div>
  <div class="row">
    <label>Email</label>
    <input type="email" name="email" required>
  </div>
  <div class="row">
    <label>Password</label>
    <input type="password" name="password" required>
  </div>
  <div class="row">
    <button type="submit">Log in</button>
  </div>
</form>
</div>
</body>
</html>
