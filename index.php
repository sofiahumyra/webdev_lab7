<?php
session_start();
if(!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

// Rest of your existing code
include 'Database.php';
include 'User.php';

// Create an instance of the Database class and get the connection
$database = new Database();
$db = $database->getConnection();

// Create an instance of the User class
$user = new User($db);
$result = $user->getUsers();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <title>Homepage</title>
    <style>
        body {
            background-color: #e7caffff;
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #814cafff;
        }
        
        h1 {
            color: #333;
            margin: 0;
        }
        
        /* Alert Messages Styling */
        .alert-container {
            position: relative;
            margin-bottom: 20px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 4px;
            margin-bottom: 10px;
            border: 1px solid transparent;
            position: relative;
            animation: slideIn 0.5s ease-out;
            overflow: hidden;
        }
        
        .alert::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background-color: rgba(0,0,0,0.1);
            width: 100%;
            animation: progress 5s linear forwards;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border-color: #bee5eb;
        }
        
        .close-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            font-size: 20px;
            color: inherit;
            opacity: 0.7;
            cursor: pointer;
            padding: 0 5px;
        }
        
        .close-btn:hover {
            opacity: 1;
        }
        
        table {
            width: 100%;
            border-spacing: 0;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border: 1px solid #ddd;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #814cafff;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:nth-child(odd) {
            background-color: #fef9ffff;
        }
        
        tr:hover {
            background-color: #e6e6e6;
        }
        
        .action-links {
            display: flex;
            gap: 8px;
        }
        
        .action-links .btn {
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 3px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #337ab7;
            color: white;
            border: 1px solid #2e6da4;
        }
        
        .btn-primary:hover {
            background-color: #286090;
            border-color: #204d74;
        }
        
        .btn-danger {
            background-color: #d9534f;
            color: white;
            border: 1px solid #d43f3a;
        }
        
        .btn-danger:hover {
            background-color: #c9302c;
            border-color: #ac2925;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }
        
        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes progress {
            from {
                width: 100%;
            }
            to {
                width: 0%;
            }
        }
        
        @keyframes fadeOut {
            from {
                opacity: 1;
                max-height: 100px;
                margin-bottom: 10px;
            }
            to {
                opacity: 0;
                max-height: 0;
                margin-bottom: 0;
                padding: 0;
                border: 0;
            }
        }
        
        /* Auto-hide animation */
        .alert.auto-hide {
            animation: slideIn 0.5s ease-out, fadeOut 0.5s ease 5s forwards;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
                margin: 10px;
            }
            
            .header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .action-links {
                flex-direction: column;
                gap: 5px;
            }
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>List of Users</h1>
        </div>
        
        <!-- Success/Error Messages -->
        <div class="alert-container">
            <?php
            // Check for success message
            if (isset($_GET['success'])) {
                $message = htmlspecialchars($_GET['success']);
                echo '<div class="alert alert-success auto-hide">';
                echo '<strong>Success!</strong> ' . $message;
                echo '<button type="button" class="close-btn" onclick="this.parentElement.style.display=\'none\'">×</button>';
                echo '</div>';
            }
            
            // Check for error message
            if (isset($_GET['error'])) {
                $message = htmlspecialchars($_GET['error']);
                echo '<div class="alert alert-danger auto-hide">';
                echo '<strong>Error!</strong> ' . $message;
                echo '<button type="button" class="close-btn" onclick="this.parentElement.style.display=\'none\'">×</button>';
                echo '</div>';
            }
            
            // Check for info message
            if (isset($_GET['info'])) {
                $message = htmlspecialchars($_GET['info']);
                echo '<div class="alert alert-info auto-hide">';
                echo '<strong>Info!</strong> ' . $message;
                echo '<button type="button" class="close-btn" onclick="this.parentElement.style.display=\'none\'">×</button>';
                echo '</div>';
            }
            ?>
        </div>    
        <table>
            <thead>
                <tr>
                    <th>Matric</th>
                    <th>Name</th>
                    <th>Level</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    // Fetch each row from the result set
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["role"]); ?></td>
                            <td class="action-links">
                                <a href="update_form.php?matric=<?php echo urlencode($row["matric"]); ?>" 
                                   class="btn btn-primary">Update</a>
                                <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="4" class="no-data">No users found. Click "Add New User" to create one.</td></tr>';
                }
                // Close connection
                $db->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>