<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Public</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="css/grid.css">
</head>
<body>
<?php
$servername = "db.luddy.indiana.edu";
$username = "i494f25_martichc";
$password = "chili6085flite";
$dbname = "i494f25_martichc";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
SELECT m.item_id, m.item_name, m.description, m.price, 
       GROUP_CONCAT(c.category_name SEPARATOR ', ') AS categories
FROM menu_items m
LEFT JOIN menu_item_categories mic ON m.item_id = mic.item_id
LEFT JOIN categories c ON mic.category_id = c.category_id
GROUP BY m.item_id, m.item_name, m.description, m.price
ORDER BY m.item_name
";

$result = $conn->query($sql);
?>

<div class="navbar">
  <a href="home.php">Home</a>
  <a href="public.php">Public</a>
  <a href="private.php">Private</a>
  <button class="discount-button" type="button" onclick="checkDiscount()">Check Discount</button>
  <script src="js/site.js"></script>
</div>

<h1>Menu</h1>
<table class="menu">
    <tr>
      <th>Dish Name</th>
      <th>Dish Price</th>
      <th>Dish Categories</th>
      <th>Dish Description</th>
      <th>Action</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
        echo "<td>$" . number_format($row['price'], 2) . "</td>";
        echo "<td>" . htmlspecialchars($row['categories']) . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "<td>
                <a href='edit.php?id=" . urlencode($row['item_id']) . "' class='btn btn-primary btn-sm'>Edit</a>
                <a href='delete.php?id=" . urlencode($row['item_id']) . "' class='btn btn-danger btn-sm' style='margin-left:8px;'>Delete</a>
              </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No menu items found.</td></tr>";
}

$conn->close();
?>
</table>

<div class="food_pics">
  <img src="img/Enchiladas.jpg" alt="Enchiladas">
  <img src="img/Chimichanga.jpg" alt="Chimichanga">
  <img src="img/Chips and Queso.jpg" alt="Chips and Queso">
  <img src="img/Chips and Salsa.jpg" alt="Chips and Salsa">
</div>
</body>
</html>
