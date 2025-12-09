<?php
include('connection.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}


$userID = $_SESSION['user_id'];
$email = $_SESSION['email']; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $packageName = $_POST['package'];
 
    $packageQuery = "SELECT * FROM packages WHERE userID = '$userID' LIMIT 1";
    $result = $conn->query($packageQuery);

    if ($result->num_rows > 0) {

        echo "<script>alert('You have already purchased a package. Redirecting to dashboard.'); window.location.href='userPage.php';</script>";
    } else {
    
        $insertQuery = "INSERT INTO packages (userID, email, packageName) 
                        VALUES ('$userID', '$email', '$packageName')";
        
        if ($conn->query($insertQuery) === TRUE) {
            echo "<script>alert('Package purchased successfully!'); window.location.href='userPage.php';</script>";
        } else {
            echo "Error: " . $insertQuery . "<br>" . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Package</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/buyPackage.css">

</head>
<body>
<div class="container">
    <h3 class="text-center">Buy Package</h3>
    <form action="buyPackage.php" method="POST">
        <div class="mb-3">
            <label for="package" class="form-label">Select Package</label>
            <select class="form-select" id="package" name="package" required>
                <option value="" disabled selected>-- Select a package --</option>
                <option value="day">Day Package</option>
                <option value="month">Month Package</option>
                <option value="year">Year Package</option>
                <option value="premium1">Premium Package 1</option>
                <option value="premium2">Premium Package 2</option>
                <option value="premium3">Premium Package 3</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Buy Package</button>
    </form>
</div>
</body>
</html>
