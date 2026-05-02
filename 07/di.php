<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🔥 PHP Digital Clock</title>
  <style>
    body {
      background-color: #0f0f0f;
      color: #00ffea;
      font-family: 'Orbitron', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .clock-container {
      font-size: 80px;
      text-shadow: 0 0 20px #00f7ff, 0 0 40px #00f7ff, 0 0 60px #00f7ff;
      background: rgba(255, 255, 255, 0.05);
      padding: 40px 60px;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0,255,255,0.2);
      border: 2px solid rgba(0,255,255,0.3);
    }

    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap');
  </style>
</head>
<body>

  <?php
    date_default_timezone_set("Asia/Kolkata"); // Set to your timezone
    $serverTime = date("H:i:s");
  ?>

  <div class="clock-container" id="clock"><?= $serverTime ?></div>

  <script>
    // Keep syncing with server time
    let timeParts = "<?= $serverTime ?>".split(":");
    let hours = parseInt(timeParts[0]);
    let minutes = parseInt(timeParts[1]);
    let seconds = parseInt(timeParts[2]);

    function pad(n) {
      return n < 10 ? '0' + n : n;
    }

    function updateClock() {
      seconds++;
      if (seconds >= 60) {
        seconds = 0;
        minutes++;
      }
      if (minutes >= 60) {
        minutes = 0;
        hours++;
      }
      if (hours >= 24) {
        hours = 0;
      }

      document.getElementById("clock").textContent =
        pad(hours) + ":" + pad(minutes) + ":" + pad(seconds);
    }

    setInterval(updateClock, 1000);
  </script>

</body>
</html>
