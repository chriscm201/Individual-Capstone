<?php
$conn = new mysqli("db.luddy.indiana.edu", "i494f25_martichc", "chili6085flite", "i494f25_martichc");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category_sql = "SELECT category_id, category_name FROM categories";
$category_result = $conn->query($category_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Private</title>
  <link rel="stylesheet" href="css/styles.css">
  <script src="js/site.js"></script>
</head>
<body>
  <div class="navbar">
    <a href="home.php">Home</a>
    <a href="public.php">Public</a>
    <a href="private.php">Private</a>
    <button class="discount-button" type="button" onclick="checkDiscount()">Check Discount</button>
    <script src="js/site.js"></script>
  </div>

  <h1>Add New Menu Item</h1>
  <form method="post" action="private.php">
    <label for="dish_name">Dish name:</label><br>
    <input type="text" name="dish_name" id="dish_name" required><br><br>

    <label for="dish_price">Dish price:</label><br>
    <input type="number" step="0.01" name="dish_price" id="dish_price" required><br><br>

    <label for="dish_description">Dish description:</label><br>
    <textarea name="dish_description" id="dish_description" rows="4" cols="50" required></textarea><br><br>

    <label>Dish attributes:</label><br>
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
