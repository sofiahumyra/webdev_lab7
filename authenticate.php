<?php
session_start();

include 'Database.php';
include 'User.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric = $_POST['matric'];
    $password = $_POST['password'];
    
    // Get user by matric
    $user = new User($db);
    $userData = $user->getUser($matric);
    
    if ($userData && password_verify($password, $userData['password'])) {
        // Login successful - Set session variables
        $_SESSION['loggedin'] = true;
        $_SESSION['matric'] = $userData['matric'];
        $_SESSION['name'] = $userData['name'];
        $_SESSION['role'] = $userData['role'];
        
        // Redirect to index.php
        header("Location: index.php");
        exit();
    } else {
        // Login failed
        header("Location: login.php?error=Invalid matric or password");
        exit();
    }
}

$db->close();

// If someone accesses this page directly without POST, redirect to login
header("Location: login.php");
exit();
?>