<?php
include('connection.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Check if the user exists with the given email and role
    $query = "SELECT * FROM users WHERE email = '$email' AND role = '$role'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            
            session_start();
            $_SESSION['user_id'] = $row['userID'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role']; 

            // Redirect based on role
            if ($role == 'admin') {
                header('Location: adminPage.php'); 
            } else {
    
                 // Check if customer has purchased a package
                 $user_id = $row['userID'];
                 $package_query = "SELECT * FROM packages WHERE userID = '$user_id' LIMIT 1";
                 $package_result = $conn->query($package_query);
 
                 if ($package_result->num_rows > 0) {
                     
                     header('Location: userPage.php'); 
                 } else {
                   
                     header('Location: buyPackage.php');
                 }
            }
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('No user found with this email and role combination!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="container">
    <div class="login-container">
        <h3 class="text-center">Login</h3>
        <form id="loginForm" action="login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <!-- Dropdown for User Role -->
            <div class="mb-3">
                <label for="role" class="form-label">User Role</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3">Don't have an account? <a href="signup.php">Sign up</a></p>
        <p class="text-center mt-3">Back to home <a href="index.php">Back</a></p>
    </div>
</div>


    <script src=js/login.js></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
