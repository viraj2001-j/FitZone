
<?php

include('connection.php'); 
include('saveClass.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Buy Class</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/buyClass.css">
</head>

<body class="d-flex flex-column min-vh-100 ">

 <!-- Navbar -->
 <nav class="navbar navbar-dark px-3">
     <a href="#">
        <img src="images/logo.png" style="width: 50px; height: 50px" id="img" >
    </a>
    <a class="navbar-brand" href="#">Classes and Sessions</a>
    <a href="userPage.php" class="btn btn-danger">Back</a>
</nav>

<div class="">
<div class="container mt-5 flex-grow-1">
    <h3 class="text-center text-dark">Buy a Class</h3>
    <form action="saveClass.php" method="POST">
        <div class="mb-3">
            <label for="class_name" class="form-label">Select Class</label>
            <select class="form-select" id="class_name" name="class_name" required>
                <option value="" disabled selected>-- Select a class --</option>
                <option value="cardio">Cardio</option>
                <option value="strengthTraining">Strength Training</option>
                <option value="yoga">Yoga</option>
                <option value="kickboxing">Kickboxing</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="session_name" class="form-label">Select Session</label>
            <select class="form-select" id="session_name" name="session_name" required>
                <option value="" disabled selected>-- Select a session --</option>
                <option value="private">Private Session</option>
                <option value="group">Group Session</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Buy Class</button>
    </form>
</div>

<!-- Footer -->
<div>
    <footer class="text-white text-center py-3  ">
        <p>Contact Us: support@fitzone.com | Phone: +94 77 123 4567 | Address: FitZone, Kurunegala</p>
    </footer>
</div>
</div> 

</body>
</html>
