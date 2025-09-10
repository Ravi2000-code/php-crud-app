<?php
include 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// If POST -> update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $error = "Please provide both name and email.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $email, $id);
        $stmt->execute();
        $stmt->close();

        header('Location: index.php');
        exit;
    }
}

// Get existing data
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $email);
if (!$stmt->fetch()) {
    $stmt->close();
    header('Location: index.php');
    exit;
}
$stmt->close();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit User</title></head>
<body>
  <h1>Edit User</h1>
  <?php if (!empty($error)) echo "<p style='color:red;'>".htmlspecialchars($error)."</p>"; ?>
  <form method="post" action="">
    <label>Name: <br><input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required></label><br><br>
    <label>Email: <br><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required></label><br><br>
    <button type="submit">Update</button>
    <a href="index.php">Cancel</a>
  </form>
</body>
</html>
