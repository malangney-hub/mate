<?php
// seed_users.php - run once to create sample accounts with hashed passwords
require_once "db_connect.php";

function create_student($conn, $email, $pass) {
    $sql = "INSERT INTO students (first_name,last_name,email,password,contact_number,year_level,course,OJT_company,OJT_hour_required,OJT_hour_rendered)
            VALUES (?,?,?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt->bind_param("ssssssssii",
        $first="Juan", $last="Dela Cruz", $email, $hash,
        $phone="09171234567", $year="4th Year", $course="BSIT",
        $company="ABC Corp", $req=500, $rend=0);
    $stmt->execute();
}

function create_coordinator($conn, $email, $pass) {
    $sql = "INSERT INTO coordinators (first_name,last_name,email,password,contact_number,department,status)
            VALUES (?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt->bind_param("sssssss",
        $first="Maria", $last="Santos", $email, $hash,
        $phone="09991234567", $dept="IT Department", $status="active");
    $stmt->execute();
}

function create_admin($conn, $username, $email, $pass) {
    $sql = "INSERT INTO superadmins (username,email,password,status) VALUES (?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt->bind_param("ssss", $username, $email, $hash, $status="active");
    $stmt->execute();
}

try {
    create_student($conn, "student@example.com", "Passw0rd!");
    create_coordinator($conn, "coordinator@example.com", "Passw0rd!");
    create_admin($conn, "admin", "admin@example.com", "Passw0rd!");
    echo "Seed created. Log in using:<br>Student: student@example.com / Passw0rd!<br>Coordinator: coordinator@example.com / Passw0rd!<br>SuperAdmin: admin@example.com / Passw0rd!";
} catch (Throwable $e) {
    echo "Error seeding users: " . $e->getMessage();
}
