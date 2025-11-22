<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("db.luddy.indiana.edu", "i494f25_martichc", "chili6085flite", "i494f25_martichc");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid item ID.");
}

$item_id = intval($_GET['id']);

$sql = "
SELECT m.item_id, m.item_name, m.description, m.price, 
       GROUP_CONCAT(c.category_name SEPARATOR ', ') AS categories
FROM menu_items m
LEFT JOIN menu_item_categories mic ON m.item_id = mic.item_id
LEFT JOIN categories c ON mic.category_id = c.category_id
WHERE m.item_id = $item_id
GROUP BY m.item_id, m.item_name, m.description, m.price
";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Menu item not found.");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Menu Item Deletion</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="navbar">
  <a href="home.php">Home</a>
  <a href="public.php">Public</a>
  <a href="private.php">Private</a>
  <button class="discount-button" type="button" onclick="checkDiscount()">Check Discount</button>
  <script src="js/site.js"></script>
</div>

<h1>Confirm Deletion</h1>

<p><strong>Dish Name:</strong> <?= htmlspecialchars($row['item_name']) ?></p>
<p><strong>Price:</strong> $<?= number_format($row['price'], 2) ?></p>
<p><strong>Categories:</strong> <?= htmlspecialchars($row['categories']) ?></p>
<p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>

<h3 style="color:red;">Are you sure you want to delete this menu item?</h3>

<form method="post" action="delete_confirm.php">
    <input type="hidden" name="item_id" value="<?= $item_id ?>">
    <button type="submit" style="background:red;color:white;padding:8px 12px;">Yes, Delete</button>
    <a href="public.php" style="margin-left:10px;">Cancel</a>
</form>

</body>
</html>
