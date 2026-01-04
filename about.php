<?php
// about.php
// Basic About Us page for SwiftWash / LaundryTech
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - SwiftWash</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CSS Styling -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
      color: #333;
    }

    header {
      background: #2a9d8f;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h1, h2 {
      color: #264653;
    }

    p {
      line-height: 1.6;
    }

    .team {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 30px;
    }

    .member {
      flex: 1 1 200px;
      background: #e9ecef;
      padding: 15px;
      border-radius: 6px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .member:hover {
      transform: scale(1.05);
      background: #d8f3dc;
    }

    footer {
      background: #2a9d8f;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
    }

    button {
      background: #e76f51;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 20px;
    }

    button:hover {
      background: #f4a261;
    }
  </style>
</head>
<body>

  <header>
    <h1>About SwiftWash</h1>
    <p>Making laundry simple, convenient, and eco-friendly</p>
  </header>

  <div class="container">
    <h2>Our Story</h2>
    <p>
      LaundryTech was founded to solve a common problem: busy students and professionals struggling
      to balance academics, work, and personal commitments while dealing with unreliable laundry services.
      We connect users with trusted laundromats and riders for seamless pickup, washing, and delivery.
    </p>

    <h2>Our Mission</h2>
    <p>
      To make laundry stress-free by combining technology, convenience, and eco-friendly practices.
      We aim to empower local laundromats and create jobs while giving customers peace of mind.
    </p>

    <h2>Meet the Team</h2>
    <div class="team">
      <div class="member">
        <h3>Eyra Inez Anne-Marie Agbenu </h3>
        <p>Founder & Visionary</p>
      </div>
      <div class="member">
        <h3>Fannareme Aboubacar Abdou</h3>
        <p>Tech Lead</p>
      </div>
      <div class="member">
        <h3>Jessica Doesi Tetteh-Yumu</h3>
        <p>Finance Lead</p>
      </div>
      <div class="member">
        <h3> Ester Michael Mkuya</h3>
        <p>Operations Lead</p>
      </div>
      <div class="member">
        <h3>PraiseGod Ukwuoma Osiagor </h3>
        <p>Marketing Lead</p>
      </div>
    </div>

    <button onclick="showMessage()">Click to Learn More</button>
    <p id="extraMessage" style="display:none; margin-top:15px; color:#2a9d8f;"></p>
  </div>

  <footer>
    <p>&copy; <?php echo date("Y"); ?> SwiftWash. All rights reserved.</p>
  </footer>

  <!-- JavaScript -->
  <script>
    function showMessage() {
      const msg = document.getElementById("extraMessage");
      msg.innerHTML = "LaundyTech is more than laundry — it's about saving time and living smarter!";
      msg.style.display = "block";
    }
  </script>

</body>
</html>