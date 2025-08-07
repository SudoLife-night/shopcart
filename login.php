<?php
include 'config.php';
session_start();

$message = [];

if (isset($_POST['submit'])) {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user_form WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: index.php');
            exit();
        }
    }

    $message[] = 'Incorrect email or password!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Login</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
<?php if (!empty($message)): ?>
   <?php foreach ($message as $msg): ?>
      <div class="message" onclick="this.remove();"><?= htmlspecialchars($msg); ?></div>
   <?php endforeach; ?>
<?php endif; ?>

<div class="form-container">
   <form action="" method="post">
      <h3>Login Now</h3>
      <input type="email" name="email" required placeholder="Enter email" class="box">
      <input type="password" name="password" required placeholder="Enter password" class="box">
      <input type="submit" name="submit" class="btn" value="Login now">
      <p>Don't have an account? <a href="register.php">Register now</a></p>
   </form>
</div>
</body>
</html>
