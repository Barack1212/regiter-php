<?php
session_start();
require_once __DIR__ . '/db.php';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';

    // Server-side validation
    if ($fullname === '' || !preg_match('/^[A-Za-z ]+$/', $fullname)) {
        $errors[] = 'Full name is required and may contain only letters and spaces.';
    }
    if ($email === '' || !preg_match('/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/', $email) || $email !== strtolower($email)) {
        $errors[] = 'Email is required, must be lowercase and in a valid format.';
    }
    if ($address === '' || !preg_match('/^[A-Za-z0-9\s,\.\'\-]{5,}$/', $address)) {
        $errors[] = 'Address is required and should look like a normal postal address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    } elseif (!preg_match('/(?=.*[A-Za-z])(?=.*\d)/', $password)) {
        $errors[] = 'Password must include at least one letter and one number.';
    }

    if (empty($errors)) {
        // Check if email exists
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare('INSERT INTO users (fullname, email, address, password_hash, created_at) VALUES (?, ?, ?, ?, NOW())');
            $ins->bind_param('ssss', $fullname, $email, $address, $hash);
            if ($ins->execute()) {
                $success = 'Account created successfully. Redirecting to login...';
                header('Refresh:2; url=index.php');
            } else {
                $errors[] = 'Database error while creating account.';
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Create account</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Create Account</h2>
      <p class="muted">Enter your details to create an account</p>
    </div>
    <?php if ($errors): ?>
      <div class="error">
        <?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?>
      </div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <form method="post" id="registerForm" novalidate>
      <div class="form-group">
        <label for="fullname">Full name</label>
        <input id="fullname" name="fullname" type="text" value="<?php echo htmlspecialchars($_POST['fullname']??''); ?>" required pattern="[A-Za-z ]+" />
      </div>
      <div class="form-group">
        <label for="email">Email (lowercase only)</label>
        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($_POST['email']??''); ?>" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" />
      </div>
      <div class="form-group">
        <label for="address">Address</label>
        <input id="address" name="address" type="text" value="<?php echo htmlspecialchars($_POST['address']??''); ?>" required pattern="[A-Za-z0-9\s,.'-]{5,}" />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required minlength="6" />
      </div>
      <button type="submit">Create account</button>
    </form>
    <p class="footer-link">Already have an account? <a class="link" href="index.php">Login</a></p>
  </div>
  <script>
  document.getElementById('registerForm').addEventListener('submit', function(e){
    var fullname = document.getElementById('fullname').value.trim();
    var email = document.getElementById('email').value.trim();
    var address = document.getElementById('address').value.trim();
    var password = document.getElementById('password').value;
    var errs = [];
    if (!/^[A-Za-z ]+$/.test(fullname)) errs.push('Full name may contain only letters and spaces.');
    if (!/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email)) errs.push('Email must be lowercase and valid.');
    if (!/^[A-Za-z0-9\s,.'-]{5,}$/.test(address)) errs.push('Address looks invalid.');
    if (password.length < 6) errs.push('Password must be at least 6 characters.');
    if (!/(?=.*[A-Za-z])(?=.*\d)/.test(password)) errs.push('Password must include at least one letter and one number.');
    if (errs.length) { e.preventDefault(); alert(errs.join('\n')); }
  });
  </script>
</body>
</html>