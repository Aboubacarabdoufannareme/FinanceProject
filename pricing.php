<?php
// pricing.php
// Basic Pricing page for SwiftWash / LaundryTech
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pricing - SwiftWash</title>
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

    .pricing-table {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 30px;
    }

    .plan {
      flex: 1 1 250px;
      background: #e9ecef;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      transition: transform 0.3s ease, background 0.3s ease;
    }

    .plan:hover {
      transform: scale(1.05);
      background: #d8f3dc;
    }

    .price {
      font-size: 24px;
      font-weight: bold;
      color: #e76f51;
      margin: 15px 0;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    ul li {
      margin: 8px 0;
    }

    button {
      background: #2a9d8f;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 15px;
    }

    button:hover {
      background: #264653;
    }

    footer {
      background: #2a9d8f;
      color: #fff;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <header>
    <h1>SwiftWash Pricing</h1>
    <p>Transparent, affordable, and flexible plans</p>
  </header>

  <div class="container">
    <h2>Choose Your Plan</h2>
    <div class="pricing-table">
      <div class="plan">
        <h3>Standard Wash</h3>
        <div class="price">GHS 50 / order</div>
        <ul>
          <li>Wash, dry & fold</li>
          <li>Pickup & delivery</li>
          <li>2–3 day turnaround</li>
        </ul>
        <button onclick="selectPlan('Standard Wash')">Select</button>
      </div>

      <div class="plan">
        <h3>Dry Cleaning</h3>
        <div class="price">GHS 80 / order</div>
        <ul>
          <li>Delicate fabrics</li>
          <li>Professional care</li>
          <li>Stain removal</li>
        </ul>
        <button onclick="selectPlan('Dry Cleaning')">Select</button>
      </div>

      <div class="plan">
        <h3>Subscription</h3>
        <div class="price">GHS 180 / month</div>
        <ul>
          <li>8 pickups per month</li>
          <li>Priority delivery</li>
          <li>Discounted rates</li>
        </ul>
        <button onclick="selectPlan('Subscription')">Select</button>
      </div>
    </div>

    <p id="selectedPlan" style="margin-top:20px; font-weight:bold; color:#2a9d8f;"></p>
  </div>

  <footer>
    <p>&copy; <?php echo date("Y"); ?> SwiftWash. All rights reserved.</p>
  </footer>

  <!-- JavaScript -->
  <script>
    function selectPlan(planName) {
      document.getElementById("selectedPlan").innerHTML =
        "You have selected the " + planName + " plan. Proceed to checkout!";
    }
  </script>

</body>
</html>