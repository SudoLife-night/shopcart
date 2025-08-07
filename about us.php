<?php
session_start();
$user_id = $_SESSION['user_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>About Us - MyShop</title>
   <link rel="stylesheet" href="style.css">

</head>
<body>

<!-- Header -->
<header>
   <h1>MyShop</h1>
</header>

<!-- About Section -->
<div class="about-section">
   <h1>About Us</h1>
   <p>Welcome to <strong>MyShop</strong> — your one-stop destination for affordable, high-quality products with fast delivery and secure checkout.</p>
   <p>We started MyShop with a simple mission: to make online shopping easier, more enjoyable, and more reliable for everyone. From gadgets and electronics to daily essentials, we carefully select our offerings to bring you the best deals without compromising on quality.</p>
   <p>Our passionate team works behind the scenes to ensure your orders arrive on time, your questions are answered promptly, and your shopping experience exceeds expectations.</p>

   

<!-- Team Section -->
<div class="team-section">
   <h2>Meet Our Team</h2>
   <div class="team-grid">
      <div class="team-member">
         <img src="https://via.placeholder.com/150" alt="Payal - Project Lead">
         <h3>Payal</h3>
         <p>Project Lead & Product Manager</p>
      </div>
      <div class="team-member">
         <img src="https://via.placeholder.com/150" alt="Nikita - Frontend Dev">
         <h3>Nikita</h3>
         <p>Frontend Developer & UI Designer</p>
      </div>
      <div class="team-member">
         <img src="https://via.placeholder.com/150" alt="Nandani - Backend Dev">
         <h3>Nandani</h3>
         <p>Backend Developer & Database Manager</p>
      </div>
      <div class="team-member">
         <img src="https://via.placeholder.com/150" alt="Manisha - QA Specialist">
         <h3>Manisha meena</h3>
         <p>Quality Assurance & Customer Support</p>
      </div>
   </div>
</div>

<!-- Footer -->
<footer>
   <p>&copy; 2025 MyShop. All rights reserved.</p>
</footer>

</body>
</html>
