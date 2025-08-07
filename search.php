<?php
include 'config.php';
session_start();

$query = mysqli_real_escape_string($conn, $_GET['query']);

$results = mysqli_query($conn, "SELECT * FROM products WHERE name LIKE '%$query%'") or die('query failed');
?>

<!DOCTYPE html>
<html>
<head>
   <title>Search Results</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<div style="padding: 30px;">
   <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>

   <?php if (mysqli_num_rows($results) > 0): ?>
      <div class="products">
         <?php while ($row = mysqli_fetch_assoc($results)): ?>
            <div class="product">
               <img src="images/<?php echo $row['image']; ?>" width="150"><br>
               <strong><?php echo $row['name']; ?></strong><br>
               ₹<?php echo $row['price']; ?>
            </div>
         <?php endwhile; ?>
      </div>
   <?php else: ?>
      <p>No products found.</p>
   <?php endif; ?>
</div>
</body>
</html>
