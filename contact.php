<?php
// contact.php
// Basic Contact Us page for SwiftWash / LaundryTech
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - LaundryTech</title>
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
      max-width: 700px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    h1, h2 {
      color: #264653;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, textarea {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      width: 100%;
    }

    button {
      background: #e76f51;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background: #f4a261;
    }

    .success {
      color: #2a9d8f;
      margin-top: 10px;
      font-weight: bold;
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
    <h1>Contact SwiftWash</h1>
    <p>We’d love to hear from you!</p>
  </header>

  <div class="container">
    <h2>Get in Touch</h2>
    <p>Have questions, feedback, or need support? Fill out the form below and we’ll respond quickly.</p>

    <form id="contactForm">
      <input type="text" id="name" name="name" placeholder="Your Name" required>
      <input type="email" id="email" name="email" placeholder="Your Email" required>
      <textarea id="message" name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>

    <p id="formResponse" class="success" style="display:none;"></p>
  </div>

  <footer>
    <p>&copy; <?php echo date("Y"); ?> SwiftWash. All rights reserved.</p>
  </footer>

  <!-- JavaScript -->
  <script>
    document.getElementById("contactForm").addEventListener("submit", function(event) {
      event.preventDefault(); // Prevent page reload

      const name = document.getElementById("name").value;
      const email = document.getElementById("email").value;
      const message = document.getElementById("message").value;

      // Simple validation
      if(name && email && message) {
        document.getElementById("formResponse").innerHTML =
          "Thank you, " + name + "! Your message has been received. We'll get back to you soon.";
        document.getElementById("formResponse").style.display = "block";

        // Reset form
        document.getElementById("contactForm").reset();
      }
    });
  </script>

</body>
</html>