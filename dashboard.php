<?php
// dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body style="font-family:Arial,sans-serif;padding:30px;">
  <h2>স্বাগতম, <?= htmlentities($_SESSION['user_name']) ?> 🎉</h2>
  <p>তুমি সফলভাবে লগইন করেছো।</p>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>
