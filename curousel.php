<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .carousel-item {
          background-color: #007bff;
          color: white;
          height: 200px;
          display: flex;
          justify-content: center;
          align-items: center;
          text-align: center;
          width: 100px;
      }


  </style>

</head>
<body>

<div id="textCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <div class="d-flex justify-content-center align-items-center text-center" style="height: 300px;">
        <p class="w-75">This is the first paragraph. You can add any text here and style it as needed.</p>
      </div>
    </div>

    <div class="carousel-item">
      <div class="d-flex justify-content-center align-items-center text-center" style="height: 300px;">
        <p class="w-75">This is the second paragraph. The carousel smoothly transitions between text slides.</p>
      </div>
    </div>

    <div class="carousel-item">
      <div class="d-flex justify-content-center align-items-center text-center" style="height: 300px;">
        <p class="w-75">This is the third paragraph. You can add as many slides as you want.</p>
      </div>
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#textCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  
  <button class="carousel-control-next" type="button" data-bs-target="#textCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
