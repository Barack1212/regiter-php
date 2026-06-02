<?php
session_start();
require_once __DIR__ . '/db.php';
$errors = [];
if (isset($_SESSION['user_id'])) {
    header('Location: home.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        if ($email !== strtolower($email)) {
            $errors[] = 'Email must be lowercase.';
        } else {
            $stmt = $mysqli->prepare('SELECT id, fullname, email, address, password_hash FROM users WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if (password_verify($password, $row['password_hash'])) {
                    // Set session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['fullname'] = $row['fullname'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['address'] = $row['address'];
                    $_SESSION['password'] = $password;
                    header('Location: home.php'); exit;
                } else {
                    $errors[] = 'Invalid email or password.';
                }
            } else {
                $errors[] = 'Invalid email or password.';
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Login</h2>
      <p class="muted">Sign in with your email and password</p>
    </div>
    <?php if ($errors): ?>
      <div class="error"><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" value="<?php echo htmlspecialchars($_POST['email']??''); ?>" />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required />
      </div>
      <button type="submit">Login</button>
    </form>
    <p class="footer-link">Don't have an account? <a class="link" href="register.php">Create account</a></p>
  </div>
</body>
</html>