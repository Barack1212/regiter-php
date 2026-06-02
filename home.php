<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php'); exit;
}
$fullname = $_SESSION['fullname'];
$email = $_SESSION['email'];
$address = $_SESSION['address'];
$password = $_SESSION['password'] ?? '';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Home</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="top-right"><a class="link" href="logout.php" style = "background : red">Logout</a></div>
  <div class="container">
    <div class="header">
      <h2>Welcome, <?php echo htmlspecialchars($fullname); ?></h2>
      <p class="muted">This is your profile.</p>
    </div>
    <div class="profile-card">
      <div class="profile-row"><strong>Full name:</strong> <?php echo htmlspecialchars($fullname); ?></div>
      <div class="profile-row"><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></div>
      <div class="profile-row"><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($address)); ?></div>
      <div class="profile-row"><strong>Password:</strong> <?php echo htmlspecialchars($password); ?></div>
    </div>
  </div>
</body>
</html>