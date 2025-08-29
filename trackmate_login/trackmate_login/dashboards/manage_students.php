<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "coordinator") {
    header("Location: ../login.php");
    exit;
}

require_once "../db_connect.php";

$msg = "";

// Handle Add Student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    if ($name && $email) {
        $stmt = $conn->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();
        $stmt->close();
        $msg = "Student added successfully!";
    }
}

// Handle Edit Student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    if ($name && $email) {
        $stmt = $conn->prepare("UPDATE students SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $id);
        $stmt->execute();
        $stmt->close();
        $msg = "Student updated successfully!";
    }
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $msg = "Student deleted successfully!";
}

// Fetch all students
$result = $conn->query("SELECT id, name, email FROM students ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Students</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f7fb; margin:0; }
header { background:#3b82f6; color:#fff; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { margin:0; font-size:20px; }
header a { color:#fff; text-decoration:none; font-weight:bold; }
.container { padding:30px; max-width:800px; margin:auto; }
form, table { background:#fff; padding:20px; border-radius:8px; margin-bottom:20px; }
label { display:block; margin:10px 0 5px; }
input, button { width:100%; padding:10px; margin-bottom:10px; border:1px solid #ddd; border-radius:6px; }
button { background:#3b82f6; color:#fff; font-weight:bold; border:none; cursor:pointer; }
table { width:100%; border-collapse:collapse; }
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left; }
th { background:#f0f4f9; }
a.delete { color:#ef4444; text-decoration:none; font-weight:bold; }
a.edit { color:#10b981; text-decoration:none; font-weight:bold; }
.msg { padding:10px; background:#d1fae5; color:#065f46; border-radius:6px; margin-bottom:10px; }
</style>
</head>
<body>
<header>
<h1>Manage Students</h1>
<a href="dashboard.php">⬅ Back</a>
</header>

<div class="container">
<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

<!-- Add Student Form -->
<form method="post" action="">
    <input type="hidden" name="action" value="add">
    <label for="name">Student Name</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <button type="submit">Add Student</button>
</form>

<!-- Students Table -->
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Actions</th>
</tr>
<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>
            <a class="edit" href="?edit=<?= $row['id'] ?>">Edit</a> |
            <a class="delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="4">No students found.</td></tr>
<?php endif; ?>
</table>

<?php
// Edit Student Form
if(isset($_GET['edit'])):
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT id, name, email FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editResult = $stmt->get_result()->fetch_assoc();
?>
<form method="post" action="">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" value="<?= $editResult['id'] ?>">

    <label for="edit_name">Student Name</label>
    <input type="text" id="edit_name" name="name" value="<?= htmlspecialchars($editResult['name']) ?>" required>

    <label for="edit_email">Email</label>
    <input type="email" id="edit_email" name="email" value="<?= htmlspecialchars($editResult['email']) ?>" required>

    <button type="submit">Update Student</button>
</form>
<?php endif; ?>
</div>
</body>
</html>
