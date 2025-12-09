<?php
include('connection.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}


$userID = $_SESSION['user_id'];

// Fetch current user details
$query = "SELECT userName, email FROM users WHERE userID = '$userID'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "<script>alert('User not found!'); window.location.href='customerDashboard.php';</script>";
    exit();
}

// Fetch user's current package
$packageQuery = "SELECT packageName FROM packages WHERE userID = '$userID'";
$packageResult = $conn->query($packageQuery);
$currentPackage = ($packageResult->num_rows > 0) ? $packageResult->fetch_assoc()['packageName'] : "No package selected";

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateProfile'])) {
    $name = $_POST['userName'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateQuery = "UPDATE users SET userName='$name', email='$email', password='$hashedPassword' WHERE userID='$userID'";
    } else {
        $updateQuery = "UPDATE users SET userName='$name', email='$email' WHERE userID='$userID'";
    }

    if ($conn->query($updateQuery) === TRUE) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='userPage.php';</script>";
    } else {
        echo "<script>alert('Error updating profile!');</script>";
    }
}

//Handle package update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updatePackage'])) {
    $newPackage = $_POST['package'];

    if ($packageResult->num_rows > 0) {
        $updatePackageQuery = "UPDATE packages SET packageName='$newPackage' WHERE userID='$userID'";
    } else {
        $updatePackageQuery = "INSERT INTO packages (userID, packageName) VALUES ('$userID', '$newPackage')";
    }

    if ($conn->query($updatePackageQuery) === TRUE) {
        echo "<script>alert('Package updated successfully!'); window.location.href='userPage.php';</script>";
    } else {
        echo "<script>alert('Error updating package!');</script>";
    }
}


// Fetch user's purchased classes
$classQuery = "SELECT optionID, className FROM options WHERE userID = '$userID'";
$classResult = $conn->query($classQuery);
$hasClasses = ($classResult->num_rows > 0);

// Handle class cancellation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancelClass'])) {
    if (isset($_POST['classID']) && !empty($_POST['classID'])) {
        $classID = $_POST['classID'];

        $deleteClassQuery = "DELETE FROM options WHERE optionID = '$classID' AND userID = '$userID'";
        
        if ($conn->query($deleteClassQuery) === TRUE) {
            echo "<script>alert('Class canceled successfully!'); window.location.href='userPage.php';</script>";
        } else {
            echo "<script>alert('Error canceling class: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Please select a class to cancel!');</script>";
    }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>

    <title>Edit Profile & Update Package</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/editProfile.css">

</head>
<body>

<!-- Nav Section -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
<div class="container-fluid">
    <a href="#">
        <img src="images/logo.png" style="width: 50px; height: 50px;" id="img">
    </a>
    
    <a href="userPage.php" class="btn btn-danger">Back</a>
</div>
</nav>

<div class="container mt-5 flex-grow-1">
<h3 class="text-center text-dark">Edit Profile</h3>
<form method="POST" action="editProfile.php" class="mx-auto" style="max-width: 500px;">
    <input type="hidden" name="updateProfile">
    <div class="mb-3">
        <label for="userName" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="userName" name="userName" value="<?php echo $user['userName']; ?>" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">New Password (Leave blank if not changing)</label>
        <input type="password" class="form-control" id="password" name="password">
    </div>
    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
</form>

<hr class="my-4">

<h3 class="text-center text-dark">Update Package</h3>
<form method="POST" action="editProfile.php" class="mx-auto" style="max-width: 500px;">
    <input type="hidden" name="updatePackage">
    <div class="mb-3">
        <label for="package" class="form-label">Select New Package</label>
        <select class="form-select" id="package" name="package" required>
            <option value="" disabled selected>--Select a package--</option>
            <option value="package1">package1</option>
            <option value="package2">package2</option>
            <option value="Premium Plan">Premium Plan</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Update Package</button>
</form>

<hr class="my-4">

<h3 class="text-center text-dark">Cancel a Class</h3>
<form method="POST" action="editProfile.php" class="mx-auto" style="max-width: 500px;">
    <input type="hidden" name="cancelClass">
    <div class="mb-3">
        <label for="classID" class="form-label">Select a Class to Cancel</label>
        <select class="form-select" id="classID" name="classID" required>
            <option value="" disabled selected>--Select a class to cancel--</option>
            <?php while ($row = $classResult->fetch_assoc()): ?>
                <option value="<?php echo $row['optionID']; ?>"><?php echo ucfirst($row['className']); ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary w-100">Cancel Class</button>
</form>
</div>


<!-- Footer -->
<div>
    <footer class="text-white text-center py-3  ">
        <p>Contact Us: support@fitzone.com | Phone: +94 77 123 4567 | Address: FitZone, Kurunegala</p>
    </footer>
</div>
</body>
</html>
