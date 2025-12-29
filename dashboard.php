<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM incidents");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style2.css">
</head>
<body>

<div class="container">
  <h2>Admin Dashboard</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Type</th>
      <th>Date</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['type'] ?></td>
      <td><?= $row['date'] ?></td>
      <td><?= $row['status'] ?></td>
    </tr>
    <?php } ?>
    <td>
  <a href="status.php?id=<?= $row['id'] ?>">Resolve</a>
</td>

  </table>
</div>

</body>
</html>
