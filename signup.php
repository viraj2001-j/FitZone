
<?php
include('connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $userName = $_POST['userName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $role = $_POST['role'];

    // Check if passwords match
    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Check if the email already exists
        $emailQuery = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($emailQuery);

        if ($result->num_rows > 0) {
            // Email already exists
            echo "<script>alert('Email is already registered!');</script>";
        } else {
            // Insert new user into database
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert query including the role
            $insertQuery = "INSERT INTO users (userName, email, password, role) VALUES ('$userName', '$email', '$hashedPassword', '$role')";
            
            if ($conn->query($insertQuery) === TRUE) {
                echo "<script>alert('Registration successful!'); window.location.href='login.php';</script>";
            } else {
                echo "Error: " . $insertQuery . "<br>" . $conn->error;
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/signup.css">
</head>

<body>
<div class="signup">
<h3 class="text-center">Sign Up</h3>
<form id="signupForm" action="signup.php" method="POST">
    <div class="mb-3">
        <label for="userName" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="userName" name="userName" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <div class="mb-3">
        <label for="confirmPassword" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
    </div>

    <!-- Dropdown field added here -->
    <div class="mb-3">
        <label for="role" class="form-label">User Role</label>
        <select class="form-select" id="role" name="role" required>
            <option value="" placeholder="--Select a role--">--Select a role--</option>
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">Sign Up</button>
</form>
<p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
</div>

    <script src=js/signup.js></script>
</body>
</html>
