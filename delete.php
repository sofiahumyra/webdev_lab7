<?php
session_start();
if(!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

// Check if matric parameter exists
if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // Create User instance and delete user - STORE THE RESULT
    $user = new User($db);
    $result = $user->deleteUser($matric);  // Store the return value!
    
    // Close connection
    $db->close();
    
    // Check the result and redirect
    if ($result === true) {
        header("Location: index.php?success=" . urlencode("User deleted successfully"));
        exit();
    } else {
        // $result contains the error message from deleteUser()
        header("Location: index.php?error=" . urlencode($result));
        exit();
    }
} else {
    // No matric provided
    header("Location: index.php?error=" . urlencode("No user specified"));
    exit();
}
?>