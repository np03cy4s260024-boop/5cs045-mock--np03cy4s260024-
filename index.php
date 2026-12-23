<?php
require __DIR__ . '/connect.php';

$snacks = $pdo->query("SELECT * FROM exam_snacks ORDER BY snackID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Snack Bar</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Snack Bar</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="name" placeholder="Snack Name" required>
  <input type="number" name="price" placeholder="Price" min="0" step="0.01" required>
  <input type="submit" value="Add snack">
</form>
<table>
  <tr>
    <th>snackID</th>
    <th>snackName</th>
    <th>price</th>
  </tr>
  <?php foreach ($snacks as $snack): ?>
  <tr>
    <td><?= htmlspecialchars($snack['snackID']) ?></td>
    <td><?= htmlspecialchars($snack['snackName']) ?></td>
    <td><?= htmlspecialchars($snack['price']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($snack['snackID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this snack?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($snack['snackID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>
