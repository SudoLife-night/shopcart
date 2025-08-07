<?php
include 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$user_id = $_SESSION['user_id'] ?? null;
$cart_count = 0;

if ($user_id) {
   $cart_items = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
   $cart_count = mysqli_num_rows($cart_items);
}
?>

<header style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background-color: #03045E;">
   <!-- Logo / Title -->
   <div style="font-size: 24px;">
      <a href="index.php" style="text-decoration: none; color: black;">🛍 MyShop</a>
   </div>

   <!-- Navigation and Search -->
   <nav style="font-size: 18px; display: flex; align-items: center; color:black;">
      <a href="index.php" style="margin-right: 20px; color: black; text-decoration: none;">Home</a>
      

      <!-- Search Form -->
      <form action="search.php" method="GET" style="margin-right: 20px;">
         <input type="text" name="query" placeholder="Search products..." 
                style="padding: 5px; border-radius: 4px; border: none;">
         <button type="submit" 
                 style="padding: 5px 10px; border: none; border-radius: 4px; background:blue; color: black;">
            Search
         </button>
      </form>
            <a href="about us.php" style="margin-right: 20px; color: black; text-decoration: none;">About Us</a>
            



      <!-- Cart -->
      <a href="cart.php" style="margin-right: 20px; color: black; text-decoration: none;">
         🛒 Cart (<?php echo $cart_count; ?>)
      </a>
      


      <!-- Logout -->
      <a href="index.php?logout=<?php echo $user_id; ?>" 
         onclick="return confirm('Are you sure you want to logout?');"
         style="color: black; text-decoration: none;">
         Logout
      </a>
   </nav>
</header>
