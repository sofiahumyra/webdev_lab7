<?php
session_start();
if(!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['matric'])) {
    // Retrieve the matric value from the GET request
    $matric = $_GET['matric'];

    // Create an instance of the Database class and get the connection
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $userDetails = $user->getUser($matric);

    $db->close();

    if (!$userDetails) {
        die("User not found!");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Update User</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #e7caffff;
                margin: 0;
                padding: 20px;
            }
            
            .container {
                max-width: 500px;
                margin: 50px auto;
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            
            h2 {
                text-align: center;
                color: #333;
                margin-bottom: 30px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            label {
                display: block;
                margin-bottom: 8px;
                color: #555;
                font-weight: bold;
            }
            
            #matric_display,#name,select {
                width: 100%;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 4px;
                font-size: 16px;
            }
            
            select {
                cursor: pointer;
            }
            
            .btn {
                padding: 12px 20px;
                border: none;
                border-radius: 4px;
                font-size: 16px;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
            }
            
            .btn-primary {
                background-color: #814cafff;
                color: white;
            }
            
            .btn-primary:hover {
                background-color: #6d3c95;
            }
            
            .btn-secondary {
                background-color: #6c757d;
                color: white;
            }
            
            .btn-secondary:hover {
                background-color: #5a6268;
            }
            
            .form-actions {
                display: flex;
                gap: 10px;
                margin-top: 20px;
            }
            
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Update User</h2>
            
            <form action="update.php" method="post">
                <!-- Hidden field for matric (cannot be changed) -->
                <input type="hidden" name="matric" value="<?php echo htmlspecialchars($userDetails['matric']); ?>">
                
                <div class="form-group">
                    <label for="matric_display">Matric Number:</label>
                    <input type="text" id="matric_display" value="<?php echo htmlspecialchars($userDetails['matric']); ?>" disabled>
                    <small>Matric cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($userDetails['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Access Level:</label>
                    <select name="role" id="role" required>
                        <option value="">Please select</option>
                        <option value="lecturer" <?php echo ($userDetails['role'] == 'lecturer') ? 'selected' : ''; ?>>Lecturer</option>
                        <option value="student" <?php echo ($userDetails['role'] == 'student') ? 'selected' : ''; ?>>Student</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update User</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </body>
    </html>
    <?php
} else {
    // If no matric provided, redirect to index
    header("Location: index.php");
    exit();
}
?>