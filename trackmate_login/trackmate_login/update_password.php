<?php
require_once "db_connect.php";

$email = "the_user_email@example.com"; // change to the account's email
$new_plain = "ThePlainPassword";       // the password you want to use

$hash = password_hash($new_plain, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE students SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $hash, $email);
$stmt->execute();

if ($stmt->affected_rows) echo "Password updated to hashed value.";
else echo "No row updated - check the email and table.";
?>
