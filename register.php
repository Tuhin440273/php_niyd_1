<?php
require_once 'config.php';

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = "Name is required.";
    } elseif (mb_strlen($name) > 150) {
        $errors[] = "Name is too long (max 150 chars).";
    }

    if ($email === '') {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if ($password === '') {
        $errors[] = "Password is required.";
    } elseif (mb_strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }


    if (empty($errors)) {
        try {
            
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            if ($stmt->fetch()) {
                $errors[] = "Email is already registered.";
            } else {
                // Hash the password
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // Insert user
                $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
                $insert->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => $hash
                ]);

              
                header('Location: success.php');
                exit;
            }
        } catch (PDOException $e) {
           
            $errors[] = "Server error. Please try again later.";
        }
    }
}
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Registration</title>
  <style>
    
    body { font-family: Arial, sans-serif; background:#f5f7fb; padding:30px; }
    .card { max-width:420px; margin:30px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
    h2 { margin-top:0; }
    .field { margin-bottom:12px; }
    label { display:block; margin-bottom:6px; font-weight:600; }
    input[type="text"], input[type="email"], input[type="password"] { width:100%; padding:10px; border:1px solid #d6dbe6; border-radius:6px; box-sizing:border-box; }
    .btn { display:inline-block; padding:10px 16px; border:none; background:#2563eb; color:#fff; border-radius:6px; cursor:pointer; }
    .errors { background:#fff3f3; border:1px solid #ffd2d2; color:#8b0000; padding:10px; border-radius:6px; margin-bottom:12px; }
    .note { font-size:13px; color:#555; margin-top:8px; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Registration </h2>

    <?php if (!empty($errors)): ?>
      <div class="errors">
        <ul style="margin:0; padding-left:18px;">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlentities($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="<?= htmlentities($name) ?>" required>
      </div>

      <div class="field">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" value="<?= htmlentities($email) ?>" required>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
      </div>

      <div class="field">
        <label for="confirm_password">Confirm your password</label>
        <input id="confirm_password" name="confirm_password" type="password" required>
      </div>

      <button class="btn" type="submit">Register</button>

      <p class="note">Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
</body>
</html>
