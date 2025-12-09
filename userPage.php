<?php

include('connection.php');
include('askQuestion.php');

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You need to log in first!'); window.location.href='login.php';</script>";
    exit();
}

$userID = $_SESSION['user_id'];
$email = $_SESSION['email'];


$query = "SELECT * FROM users WHERE userID = '$userID'";
$result = $conn->query($query);
$user = ($result->num_rows > 0) ? $result->fetch_assoc() : null;


$packageQuery = "SELECT packageName FROM packages WHERE userID = '$userID'";
$packageResult = $conn->query($packageQuery);
$package = ($packageResult->num_rows > 0) ? $packageResult->fetch_assoc()['packageName'] : "No Package Purchased";


$classQuery = "SELECT className, sessionName FROM options WHERE userID = '$userID'";
$classResult = $conn->query($classQuery);

if ($classResult->num_rows > 0) {
    $row = $classResult->fetch_assoc();
    $class = $row['className'] . " , " . $row['sessionName']; 
} else {
    $class = "No Class or Session Purchased";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>User Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="css/userPage.css"/>
</head>
<body id="user-body">

<!-- Nav Section -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="#">
      <img src="images/logo.png" style="width: 50px; height: 50px;" id="img" alt="Logo">
    </a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>
</nav>

<!-- Search Section -->
<?php include 'search.php'; ?>

<div class="container mt-4">
<h1 class="text-center" id="title">Welcome, <?php echo htmlspecialchars($user['userName']); ?>!</h1>

<div class="row g-4 mt-2 justify-content-center">
<!-- Profile Card -->
<div class="col-md-4">
  <div class="card h-100">
    <div class="card-body">
      <h5 class="card-title text-center">Profile Details</h5>
      <p><strong>Name:</strong> <?php echo htmlspecialchars($user['userName']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>Membership:</strong> <?php echo $package; ?></p>
      <p><strong>Other Option:</strong> <?php echo $class; ?></p>
    </div>
    <a href="editProfile.php" class="btn btn-primary" id="btn-pri">Edit Profile</a>
  </div>
</div>

<!-- More Options -->
<div class="col-md-4">
  <div class="card h-100">
    <div class="card-body text-center">
      <h5 class="card-title">More Options</h5>
      <br>
      <p>See classes and sessions</p>
      <br><br><br>
      <a href="option.php" class="btn btn-primary mt-3" id="btn-pri">More Options</a>
    </div>
  </div>
</div>

  <!-- Progress Tracker -->
<div class="col-md-4">
  <div class="card h-100">
    <div class="card-body text-center">
      <h5 class="card-title" id="progressTitle">Progress Tracker</h5>
      <br>
      <?php include 'progressTracker.php'; ?>
    </div>
  </div>
</div>

</div>

<div class="row mt-4">
<!-- Ask a Question -->
<div class="col-md-6">
  <div class="card h-100">
    <div class="card-body d-flex flex-column">
      <h5 class="card-title">Ask a Question</h5>
      <form id="questionForm" action="askQuestion.php" method="POST" class="d-flex flex-column flex-grow-1">
        <textarea class="form-control mb-2 flex-grow-1" name="question" id="question" placeholder="Type your question..." required></textarea>
        <button type="submit" class="btn btn-primary w-100 mt-auto">Submit</button>
      </form>
      <div id="responseMessage" class="mt-2"></div>
    </div>
  </div>
</div>

<!-- Calendar -->
<div class="col-md-6">
  <div class="card h-100">
    <div class="card-body">
      <h5 class="card-title">Calendar</h5>
      <?php include 'calendar.php'; ?>
    </div>
  </div>
</div>
</div>

<!-- Nutrition Plans -->
<section class="mt-5">
  <h2 class="text-center">Nutrition Plans</h2>
  <div id="nutritionCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <p class="w-75 mx-auto">
          <strong style="font-size: 20px">Muscle Gain (Bulking)</strong><br><br>
          - Breakfast: 3 eggs scrambled + 1 slice whole grain toast<br>
          - Snack: Protein shake + banana<br>
          - Lunch: Grilled chicken breast + quinoa + mixed veggies<br>
          - Snack: Greek yogurt + almonds<br>
          - Dinner: Salmon + sweet potato + steamed broccoli<br>
          - Before Bed: Cottage cheese + peanut butter
        </p>
      </div>

      <div class="carousel-item">
        <p class="w-75 mx-auto">
          <strong style="font-size: 20px">Fat Loss (Cutting)</strong><br>
          - Breakfast: 2 egg whites + spinach<br>
          - Snack: Apple + almonds<br>
          - Lunch: Grilled chicken breast + mixed salad (with olive oil)<br>
          - Snack: Protein shake<br>
          - Dinner: Turkey or fish + steamed veggies<br>
          - Before Bed: Cottage cheese
        </p>
      </div>

      <div class="carousel-item">
        <p class="w-75 mx-auto">
          <strong style="font-size: 20px">Maintenance</strong><br>
          - Breakfast: 2 eggs + avocado on whole-grain toast<br>
          - Snack: Greek yogurt + berries<br>
          - Lunch: Grilled chicken + brown rice + veggies<br>
          - Snack: Protein shake or nuts<br>
          - Dinner: Lean steak or fish + sweet potato + greens<br>
          - Before Bed: Cottage cheese
        </p>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#nutritionCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#nutritionCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>

<!-- Events Section -->
<section class="mt-5">
  <h2 class="text-center">Events and Promotions</h2>
  <div id="eventsCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <p class="w-75 mx-auto">
          <strong>Fitness Challenge Week</strong><br>
          Daily challenges like push-ups, squats, and endurance. Prizes include memberships and gear!
        </p>
      </div>

      <div class="carousel-item">
        <p class="w-75 mx-auto">
          <strong>Bootcamp & Outdoor Workout</strong><br>
          High-intensity outdoor sessions with HIIT, drills, and group challenges. Free health assessments!
        </p>
      </div>

      <div class="carousel-item">
        <p class="w-75 mx-auto">
          <strong>Strength & Powerlifting</strong><br>
          Bench press, deadlifts, and squats! Win trophies, gym access, and consultations.
        </p>
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#eventsCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#eventsCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</section>
</div>

<!-- Training Schedule -->
<div class="d-flex justify-content-center align-items-center " id="hSchedule">
  <section class="container my-5 mx-5" id="hSchedule">
    <h2 class="text-center text-primary" >Training Schedule</h2>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <ul class="nav nav-tabs justify-content-center" id="scheduleTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="monday-tab" data-bs-toggle="tab" data-bs-target="#monday" type="button" role="tab">Monday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tuesday-tab" data-bs-toggle="tab" data-bs-target="#tuesday" type="button" role="tab">Tuesday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="wednesday-tab" data-bs-toggle="tab" data-bs-target="#wednesday" type="button" role="tab">Wednesday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="thursday-tab" data-bs-toggle="tab" data-bs-target="#thursday" type="button" role="tab">Thursday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="friday-tab" data-bs-toggle="tab" data-bs-target="#friday" type="button" role="tab">Friday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="saturday-tab" data-bs-toggle="tab" data-bs-target="#saturday" type="button" role="tab">Saturday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sunday-tab" data-bs-toggle="tab" data-bs-target="#sunday" type="button" role="tab">Sunday</button>
                </li>
            </ul>

            <div class="tab-content mt-3" id="scheduleTabContent">
                <div class="tab-pane fade show active" id="monday" role="tabpanel">
                    <div class="card bg-primary text-white text-center p-3">
                        <h4>6 AM - 10 PM</h4>
                        <p>Gym Open</p>
                        <h4>6 AM - 8 AM</h4>
                        <p>Kickboxing (by Jason Lee)</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="tuesday" role="tabpanel">
                    <div class="card bg-success text-white text-center p-3">
                        <h4>6 AM - 10 PM</h4>
                        <p>Gym Open</p>
                        <h4>6 AM - 8 AM</h4>
                        <p>Strength Training (by Alex Carter)</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="wednesday" role="tabpanel">
                    <div class="card bg-warning text-white text-center p-3">
                        <h4>6 AM - 10 PM</h4>
                        <p>Gym Open</p>
                        <h4>6 AM - 8 AM</h4>
                        <p>Cardio (by Jason Lee)</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="thursday" role="tabpanel">
                    <div class="card bg-danger text-white text-center p-3">
                        <h4>6 AM - 10 PM</h4>
                        <p>Gym Open</p>
                        <h4>6 AM - 8 AM</h4>
                        <p>Yoga (by Sophia Martinez)</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="friday" role="tabpanel">
                    <div class="card bg-info text-white text-center p-3">
                        <h4>6 AM - 10 PM</h4>
                        <p>Gym Open</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="saturday" role="tabpanel">
                    <div class="card bg-secondary text-white text-center p-3">
                        <h4>6 AM - 10 PM</h4>
                        <p>Gym Open</p>
                    </div>
                </div>
                <div class="tab-pane fade" id="sunday" role="tabpanel">
                    <div class="card bg-dark text-white text-center p-3">
                        <h4>6 AM - 12 PM</h4>
                        <p>Gym Open</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

  <!-- Footer -->
  <footer class="text-center py-3 mt-4">
    <p>Contact Us: support@fitzone.com | Phone: +94 77 123 4567 | Address: FitZone, Kurunegala</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
