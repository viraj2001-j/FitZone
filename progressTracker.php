<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
  .circle-progress {
    position: relative;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin: 0 auto;
    background: conic-gradient(#28a745 0%, #ddd 0%);
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background 1s ease;
  }

  .circle-progress span {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
  }

  .btn-update, .btn-clear {
    font-size: 15px;
    padding: 10px 20px;
    margin: 8px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: black;
  }

  .btn-update {
    background-color: #ffcc00;
  }

  .btn-clear {
    background-color: #ffcc00;
  }

  .btn-update:hover {
    background-color: #ffaa00;
    color: white;
  }

  .btn-clear:hover {
    background-color: #ffaa00;
    color: white;
  }
</style>


</head>
<body>
<div class="circle-progress" id="circleProgress">
  <span id="progressText">0%</span>
</div>
<button id="updateProgress" class="btn-update">Update</button>
<button id="clearProgress" class="btn-clear">Clear</button>


<script>
  let progress = 0;
  const progressText = document.getElementById('progressText');
  const circleProgress = document.getElementById('circleProgress');

  document.getElementById('updateProgress').addEventListener('click', function () {
    if (progress < 100) {
      progress += 10;
      updateProgress(progress);
    }
  });

  document.getElementById('clearProgress').addEventListener('click', function () {
    progress = 0;
    updateProgress(progress);
  });

  function updateProgress(value) {
    const angle = (value / 100) * 360;
    const color = getColor(value);
    circleProgress.style.background = `conic-gradient(${color} ${angle}deg, #ddd ${angle}deg)`;
    progressText.textContent = `${value}%`;
    progressText.style.color = color;
  }

  function getColor(value) {
    if (value < 30) return '#dc3545'; 
    if (value < 70) return '#ffc107'; 
    return '#28a745';
  }
</script>


</body>
</html>






