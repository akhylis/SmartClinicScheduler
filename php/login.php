<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if (!$userFound) {
    header("Location: ../index.html?error=Invalid+username+or+password");
    exit();
}


if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['user'] = $user;
    $role = $user['role'];
    header("Location: ../dashboard/{$role}.html");
} else {
    echo "Invalid credentials.";
}
?>
