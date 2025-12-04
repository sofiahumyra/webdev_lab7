<?php
session_start();

include 'Database.php';
include 'User.php';

// Create an instance of the Database class and get the connection
$database = new Database();
$db = $database->getConnection();

// Create an instance of the User class
$user = new User($db);

// Register the user using POST data
$result = $user->createUser(
    $_POST['matric'], 
    $_POST['name'], 
    $_POST['password'], 
    $_POST['role']
);

// Check the result and redirect accordingly
if ($result === true) {
    //SUCCESS - Redirect to LOGIN page with success message
    header("Location: login.php?success=Registration+successful");
    exit();
} else {
    //Redirect back to registration page with error
    header("Location: register.php?error=" . urlencode($result));
    exit();
}

?>
