<?php
include 'config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>User List - CRUD App</title>
  <style>
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px; }
    a.button { padding: 6px 10px; background:#2d89ef; color:white; text-decoration:none; border-radius:4px; }
  </style>
</head>
<body>
  <h1>Users</h1>
  <p><a class="button" href="create.php">+ Add User</a></p>
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th><th>Action</th></tr>
    <?php
      $sql = "SELECT id, name, email, created_at FROM users ORDER BY id DESC";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              // escape output to prevent XSS
              $id = (int)$row['id'];
              $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
              $email = htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8');
              $created = $row['created_at'];
              echo "<tr>
                      <td>{$id}</td>
                      <td>{$name}</td>
                      <td>{$email}</td>
                      <td>{$created}</td>
                      <td>
                        <a href='update.php?id={$id}'>Edit</a> |
                        <a href='delete.php?id={$id}' onclick=\"return confirm('Delete this user?')\">Delete</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='5'>No users found.</td></tr>";
      }
    ?>
  </table>
</body>
</html>
