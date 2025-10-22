<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$conn = new mysqli("db.luddy.indiana.edu", "i494f25_martichc", "chili6085flite", "i494f25_martichc");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully<br>";


$category_sql = "SELECT category_id, category_name FROM categories";
$category_result = $conn->query($category_sql);
if (!$category_result) {
    die("Query failed: " . $conn->error);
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
  </div>

  <h1>Add New Menu Item</h1>
  <form method="post" action="private.php">
    <label for="dish_name">Dish Name:</label><br>
    <input type="text" name="dish_name" id="dish_name" required><br><br>

    <label for="dish_price">Dish Price:</label><br>
    <input type="number" step="0.01" name="dish_price" id="dish_price" required><br><br>

    <label for="dish_description">Dish Description:</label><br>
    <textarea name="dish_description" id="dish_description" rows="4" cols="50" required></textarea><br><br>

    <label>Dish Attributes:</label><br>
    <?php
    if ($category_result->num_rows > 0) {
        while($row = $category_result->fetch_assoc()) {
            echo '<input type="checkbox" name="dish_attributes[]" value="' . $row['category_id'] . '"> ' . $row['category_name'] . '<br>';
        }
    } else {
        echo "No categories found.";
    }
    ?>
    <br>
    <input type="submit" value="Add Dish">
  </form>
</body>
</html>
