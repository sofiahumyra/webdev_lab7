<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the data from the POST request
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    // Create an instance of the Database class and get the connection
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $result = $user->updateUser($matric, $name, $role);

    // Close the connection
    $db->close();
    
    // Check result and redirect
    if ($result === true) {
        // Success - redirect to index.php
        header("Location: index.php?success=User+updated+successfully");
        exit();
    } else {
        // Error - redirect back to update form
        header("Location: update_form.php?matric=" . $matric . "&error=" . urlencode($result));
        exit();
    }
} else {
    // If not POST request, redirect to index
    header("Location: index.php");
    exit();
}
?>