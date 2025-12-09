<!DOCTYPE html>
<html lang="en">
<head>
    <title>FitZone Fitness Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="">

<!-- Nav Section -->
<nav class="navbar navbar-expand-lg navbar-light custom-navbar" id="fixed-bottom">
    <div class="container-fluid">
        <a href="#" id="img">
            <img src="images/logo.png" style="width: 40px; height: 40px" id="img">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li><a class="nav-link" href="index.php">Home</a></li>
                <li><a class="nav-link" href="#hAbout">About</a></li>
                <li><a class="nav-link" href="#hOffer">Offers</a></li>
                <li><a class="nav-link" href="#hCoach">Trainers</a></li>
                <li><a class="nav-link" href="#hCourse">Courses</a></li>
                <li><a class="nav-link" href="#hPrice">Packages</a></li>
                <li><a class="nav-link" href="#hReview">Reviews</a></li>
                <li><a class="nav-link" href="#hSchedule">Schedule</a></li>
                <li><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li><a class="nav-link" href="#hBlog">Blogs</a></li>
                <li><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
        </div>
        <a href="login.php" class="btn btn-danger">Login</a>
    </div>
</nav>

<!-- Search Section -->
<?php include 'search.php'; ?>


<secrion>
    <div class="hero-section ">
        <h1>FitZone Gym</h1>
        <p>Your Zone, Your Strength, Your Transformation!</p>
    </div>
</section>

<!-- Carousel Section -->
<section>
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/fitzone.jpg" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="images/banner.jpg" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="images/g5.jpg" class="d-block w-100" alt="Slide 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    </section>

<!-- About Gym -->
<section class="container my-5" id="hAbout">
    <div class="row">
        <div class="col-lg-8">
            <h2 class="text-primary" >About Our Gym</h2>
            <p>We offer top-notch fitness equipment, expert trainers, and personalized fitness plans to help you achieve your health goals. Whether you're looking to lose weight, build muscle, or improve your overall fitness, we have the tools and support you need.</p>
            <a href="about.php" class="btn btn-info">More Details</a>
        </div>
        <div class="col-lg-4">
            <img src="images/about.jpg" class="img-fluid" alt="Gym Image">
        </div>
    </div>
</section>

<!-- Offers Section -->
<section class="container bg-white  my-5" id="hOffer">
<h2 class="text-center text-primary mb-4">Special Offers</h2>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

    <div class="col">
        <div class="card offer-card h-100 shadow-lg border-0">
            <img src="images/off.jpg" class="card-img-top" alt="Offer 1">
            <div class="card-body text-center">
                <h5 class="card-title text-dark">50% Off Membership</h5>
                <p class="card-text">Get 50% off on your first membership!</p>
                <a href="#" class="btn btn-success">Claim Offer</a>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card offer-card h-100 shadow-lg border-0">
            <img src="images/off.jpg" class="card-img-top" alt="Offer 2">
            <div class="card-body text-center">
                <h5 class="card-title text-dark">Discount for Students</h5>
                <p class="card-text">Students get 30% off on all memberships.</p>
                <a href="#" class="btn btn-success">Claim Offer</a>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card offer-card h-100 shadow-lg border-0">
            <img src="images/off.jpg" class="card-img-top" alt="Offer 3">
            <div class="card-body text-center">
                <h5 class="card-title text-dark">Free Gym Bag</h5>
                <p class="card-text">Sign up now and get a free gym bag!</p>
                <a href="#" class="btn btn-success">Claim Offer</a>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card offer-card h-100 shadow-lg border-0">
            <img src="images/off.jpg" class="card-img-top" alt="Offer 4">
            <div class="card-body text-center">
                <h5 class="card-title text-dark">Refer a Friend</h5>
                <p class="card-text">Refer a friend and get a free month of membership!</p>
                <a href="#" class="btn btn-success">Claim Offer</a>
            </div>
        </div>
    </div>
</div>
</section>


<!-- Trainers Section -->
<section class="container my-5 text-center" id="hCoach">
<h2 class="text-center text-primary mb-4">Meet Our Trainers</h2>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">

    <div class="col">
        <div class="card trainer-card h-100 shadow-lg border-0">
            <img src="images/trainer3.jpg" class="card-img-top" alt="Alex Carter" style="height: 250px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title text-dark">Alex Carter</h5>
                <p class="fw-bold text-primary text-decoration-underline">Strength & Conditioning Coach</p>
                <p class="card-text">
                    <strong>Experience:</strong> 8+ years<br>
                    <strong>Specialties:</strong> Strength training, weightlifting<br>
                    <strong>Certifications:</strong> CSCS, ISSA Certified Trainer<br>
                    <strong>Approach:</strong> Personalized weightlifting & functional strength training.<br>
                    <strong>Fun Fact:</strong> Competes in amateur powerlifting competitions.
                </p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card trainer-card h-100 shadow-lg border-0">
            <img src="images/trainer1.jpg" class="card-img-top" alt="Sophia Martinez" style="height: 250px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title text-dark">Sophia Martinez</h5>
                <p class="fw-bold text-primary text-decoration-underline">Yoga & Flexibility Coach</p>
                <p class="card-text">
                    <strong>Experience:</strong> 6+ years<br>
                    <strong>Specialties:</strong> Yoga, pilates, flexibility<br>
                    <strong>Certifications:</strong> RYT-500, Certified Pilates Instructor<br>
                    <strong>Approach:</strong> Holistic training to improve flexibility and reduce stress.<br>
                    <strong>Fun Fact:</strong> Traveled to India for advanced yoga training.
                </p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card trainer-card h-100 shadow-lg border-0">
            <img src="images/trainer2.jpg" class="card-img-top" alt="Jason Lee" style="height: 250px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title text-dark">Jason Lee</h5>
                <p class="fw-bold text-primary text-decoration-underline">Cardio & Weight Loss Coach</p>
                <p class="card-text">
                    <strong>Experience:</strong> 10+ years<br>
                    <strong>Specialties:</strong> HIIT, endurance training, weight loss programs<br>
                    <strong>Certifications:</strong> NASM Certified Trainer, Certified Nutrition Specialist<br>
                    <strong>Approach:</strong> High-intensity interval training & diet plans.<br>
                    <strong>Fun Fact:</strong> Ran a full marathon in under 3 hours.
                </p>
            </div>
        </div>
    </div>
</div>
</section>


<!-- Courses Section -->
<section class="container my-5 text-center" id="hCourse">
<h2 class="text-center text-primary mb-4">Our Courses</h2>
<div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">

    <div class="col">
        <div class="card course-card h-100 shadow-lg border-0">
            <img src="images/cardio.jpg" class="card-img-top" alt="Cardio">
            <div class="card-body">
                <h5 class="card-title">Cardio</h5>
                <p class="card-text">Cardio refers to any exercise that raises your heart rate and helps improve the efficiency of your cardiovascular system.</p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card course-card h-100 shadow-lg border-0">
            <img src="images/strength.jpg" class="card-img-top" alt="Strength Training">
            <div class="card-body">
                <h5 class="card-title">Strength Training</h5>
                <p class="card-text">Strength training builds muscle mass and enhances strength using resistance exercises, weights, or bodyweight workouts.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card course-card h-100 shadow-lg border-0">
            <img src="images/yoga.jpg" class="card-img-top" alt="Yoga">
            <div class="card-body">
                <h5 class="card-title">Yoga</h5>
                <p class="card-text">Yoga combines physical postures, breathing exercises, and meditation to enhance flexibility, balance, and relaxation.</p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card course-card h-100 shadow-lg border-0">
            <img src="images/boxing.jpg" class="card-img-top" alt="Kickboxing">
            <div class="card-body">
                <h5 class="card-title">Kickboxing</h5>
                <p class="card-text">Kickboxing blends martial arts with aerobic exercise, improving strength, endurance, and coordination.</p>
            </div>
        </div>
    </div>
</div>
<div class="text-center mt-4">
    <a href="courseDetail.php" class="btn btn-info">See All Courses</a>
</div>
</section>

<!-- Package Section -->
<section class="container my-5 text-center" id="hPrice">
<h2 class="text-center text-primary mb-4">Our Packages</h2>
<div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">

    <div class="col">
        <div class="card package-card h-100 shadow-lg border-0">
            <img src="images/vip.jpg" class="card-img-top" alt="Day Package">
            <div class="card-body">
                <h5 class="card-title">Day Package</h5>
                <p class="package-price">$15 / Day</p>
                <p class="card-text">Access to all gym facilities, free consultation with trainers, and group classes.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card package-card h-100 shadow-lg border-0">
            <img src="images/vip.jpg" class="card-img-top" alt="Workout Routines">
            <div class="card-body">
                <h5 class="card-title">Month Package</h5>
                <p class="package-price">$15 / Day</p>
                <p class="card-text">Unlimited gym access, weekly training sessions, all group classes, and 1 free nutrition consultation.</p>
            </div>
        </div>
    </div>
</div>

<div class="text-center mt-4">
    <a href="coursePrice.php" class="btn btn-info" id="btn-plan">More Package Details</a>
</div>
</section>


<!-- Review Section -->
<section class="container my-5" id="hReview">
<h2 class="text-center text-primary mb-4">Reviews</h2>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/feedback.jpg" class="card-img-top review-img" alt="Review 1">
            <div class="card-body">
                <h5 class="card-title">Affordable Membership & Great Services!</h5>
                <h6 class="text-warning">⭐⭐⭐⭐⭐ (5/5)</h6>
                <p class="card-text">"FitZone offers one of the best fitness experiences at an affordable price. The trainers genuinely care about your progress, and the gym has all the necessary facilities. The online booking system for classes is also very convenient!"</p>
                <p class="review-author">— Sanduni P.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/feedback.jpg" class="card-img-top review-img" alt="Review 2">
            <div class="card-body">
                <h5 class="card-title">Good Facilities but Crowded During Peak Hours</h5>
                <h6 class="text-warning">⭐⭐⭐⭐ (4/5)</h6>
                <p class="card-text">"The gym has great facilities and a wide range of machines. However, it can get crowded in the evening, making it hard to find available equipment. Morning sessions are much better. Overall, a great place for fitness lovers!"</p>
                <p class="review-author">— Ravindu J.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/feedback.jpg" class="card-img-top review-img" alt="Review 3">
            <div class="card-body">
                <h5 class="card-title">Excellent Trainers & Friendly Atmosphere!</h5>
                <h6 class="text-warning">⭐⭐⭐⭐⭐ (5/5)</h6>
                <p class="card-text">"FitZone is the best gym in Kurunegala! The trainers are very professional and give personalized workout plans. The atmosphere is welcoming, and the staff is always ready to assist. Highly recommended for anyone looking to stay fit!"</p>
                <p class="review-author">— Dilini K.</p>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/feedback.jpg" class="card-img-top review-img" alt="Review 4">
            <div class="card-body">
                <h5 class="card-title">Great Gym with Modern Equipment!</h5>
                <h6 class="text-warning">⭐⭐⭐⭐⭐ (5/5)</h6>
                <p class="card-text">"I've been a member of FitZone for six months, and I love the variety of equipment available. The gym is always clean, and the trainers are super friendly and helpful. The group classes are my favorite—they keep me motivated and make workouts fun!"</p>
                <p class="review-author">— Amal S.</p>
            </div>
        </div>
    </div>
</div>
</section>


<!-- Blogs Section -->
<section class="container my-5 text-center" id="hBlog">
<h2 class="text-center text-primary mb-4">Latest Blogs</h2>
<div class="row row-cols-1 row-cols-md-2 g-4">

    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/routine.jpg" class="card-img-top blog-img" alt="Workout Routines" style="height: 150px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">Workout Routines</h5>
                <p class="card-text">Effective workout routines help improve strength, endurance, and flexibility.</p>
                    <a href="blog.php" class="btn btn-primary">Read More</a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/meal.jpg" class="card-img-top blog-img" alt="Healthy Recipes" style="height: 150px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">Healthy Recipes</h5>
                <p class="card-text">Healthy recipes focus on nutritious ingredients that fuel the body and support fitness goals.</p>
                <a href="blog.php" class="btn btn-primary">Read More</a>
            </div>
        </div>
    </div>
</div>
<div class="row row-cols-1 row-cols-md-2 g-4 mt-3">
    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/fplan.jpg" class="card-img-top blog-img" alt="Meal Plans" style="height: 150px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">Meal Plans</h5>
                <p class="card-text">Meal plans ensure balanced nutrition with the right mix of proteins, carbs, and fats.</p>
                <a href="blog.php" class="btn btn-primary">Read More</a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-lg border-0">
            <img src="images/success.jpg" class="card-img-top blog-img" alt="Success Stories" style="height: 150px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">Success Stories</h5>
                <p class="card-text">Success stories inspire and motivate others to achieve their fitness goals.</p>
                <a href="blog.php" class="btn btn-primary">Read More</a>
            </div>
        </div>
    </div>
</div>
</section>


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
</section>
</div>

<!-- WhatsApp Button -->
<a href="https://wa.me/94123456789" class="whatsapp-button" target="_blank">Chat on WhatsApp</a>
<a href="index.php"><button class="back">Back to Top</button></a> 

<!--Footer -->
<footer class="footer text-center py-4 text-dark">
<div class="container1">
    <div class="row">
    <div class="col-md-3">
        <h5>About Us</h5>
        <p>FitZone Fitness Center is dedicated to helping you achieve your fitness goals.</p>
    </div>
    <div class="col-md-3">
        <h5>Contact</h5>
        <p>(123) 456-7890<br>email@fitzone.com</p>
    </div>
    <div class="col-md-3">
        <h5>Location</h5>
        <p>123 Fitness Street<br>Kurunegala, Sri Lanka</p>
    </div>
    <div class="col-md-3">
        <h5>Follow Us</h5>
        <a href="#" class="btn btn-outline-light btn-sm">Facebook</a>
        <a href="#" class="btn btn-outline-light btn-sm">Instagram</a>
        <a href="#" class="btn btn-outline-light btn-sm">Twitter</a>
    </div>
    </div>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
