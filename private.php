<?php
$servername = "db.luddy.indiana.edu";
$username = "i494f25_martichc";
$password = "chili6085flite";
$dbname = "i494f25_martichc";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$attributes = [];
$sql = "SELECT attribute_id, attribute_name FROM attributes";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $attributes[] = $row;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Private</title>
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

  <h2>Add a New Dish</h2>
  <form action="insert_dish.php" method="POST">
    <label for="dish_name">Dish name:</label><br>
    <input type="text" id="dish_name" name="dish_name" required><br><br>

    <label for="dish_price">Dish price:</label><br>
    <input type="number" id="dish_price" name="dish_price" step="0.01" required><br><br>

    <label for="dish_description">Dish description:</label><br>
    <textarea id="dish_description" name="dish_description" rows="4" cols="50" required></textarea><br><br>

    <label>Dish attributes:</label><br>
    <?php foreach ($attributes as $attribute): ?>
      <input type="checkbox" name="attributes[]" value="<?php echo $attribute['attribute_id']; ?>">
      <?php echo htmlspecialchars($attribute['attribute_name']); ?><br>
    <?php endforeach; ?>

    <br>
    <input type="submit" value="Submit">
  </form>
</body>
</html>