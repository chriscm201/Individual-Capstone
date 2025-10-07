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
$password = "chili6085flite";

$servername = "db.luddy.indiana.edu";
$username = "i494f25_martichc";
$dbname = "i494f25_martichc";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

  <div class="navbar">
    <a href="home.php">Home</a>
    <a href="public.php">Public</a>
    <a href="private.php">Private</a>
    <button class= "discount-button" type="button" onclick="checkDiscount()">Check Discount</button>
    <script src="js/site.js"></script>
  </div>

<table class="menu">
    <tr>
      <th>Dish Name</th>
      <th>Dish Price</th>
      <th>Dish Category</th>
      <th>Dish Description</th>
    </tr>

   <?php
$sql = "
SELECT m.item_name, m.description, m.price, c.category_name
FROM menu_items m
JOIN categories c ON m.category_id = c.category_id
ORDER BY c.category_name, m.item_name
";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
        echo "<td>$" . number_format($row['price'], 2) . "</td>";
        echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['description']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No menu items found.</td></tr>";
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

