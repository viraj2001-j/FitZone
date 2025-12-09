<?php
session_start();
include('connection.php');

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

$userID = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $_POST['question'];

    $insertQuery = "INSERT INTO questions (userID, question) VALUES (?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("is", $userID, $question);

    if ($stmt->execute()) {
        echo "<script>alert('Question submitted successfully!'); window.location.href='userPage.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }

}

?>






