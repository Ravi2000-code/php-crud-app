<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Basic server-side validation
    if ($name === '' || $email === '') {
        $error = "Please provide both name and email.";
    } else {
        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add User</title></head>
<body>
  <h1>Add User</h1>
  <?php if (!empty($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
  <form method="post" action="">
    <label>Name: <br><input type="text" name="name" required></label><br><br>
    <label>Email: <br><input type="email" name="email" required></label><br><br>
    <button type="submit">Save</button>
    <a href="index.php">Cancel</a>
  </form>
</body>
</html>
