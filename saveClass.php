<?php
session_start();
include('connection.php');


if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

$userID = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $className = $_POST['class_name'];
    $sessionName = $_POST['session_name'];

    // Check if the user already purchased this class (regardless of session type)
    $checkQuery = "SELECT * FROM options WHERE userID = ? AND className = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("is", $userID, $className);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // If the same class exists, prevent duplicate purchase
        echo "<script>alert('You have already purchased this class!'); window.location.href='userPage.php';</script>";
    
    } else {
        // Insert new record (allow different classes)
        $insertQuery = "INSERT INTO options (userID, className, sessionName) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("iss", $userID, $className, $sessionName);

        if ($stmt->execute()) {
            echo "<script>alert('Class purchased successfully!'); window.location.href='userPage.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    $stmt->close();
    $conn->close();
}
?>
