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

  <?php
  $host = "db.luddy.indiana.edu";
  $user = "i494f25_martichc";
  $pass = "chili6085flite";
  $dbname = "i494f25_martichc";

  $conn = new mysqli($host, $user, $pass, $dbname);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $attributesQuery = "SELECT category_name FROM categories";
  $result = $conn->query($attributesQuery);
  ?>

  <form action="private.php" method="post">
    <label for="dish_name">Dish Name:</label><br>
    <input type="text" id="dish_name" name="dish_name" required><br><br>

    <label for="dish_price">Dish Price:</label><br>
    <input type="number" step="0.01" id="dish_price" name="dish_price" required><br><br>

    <label for="dish_description">Dish Description:</label><br>
    <textarea id="dish_description" name="dish_description" required></textarea><br><br>

    <label>Dish Attributes:</label><br>
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '<input type="checkbox" name="attributes[]" value="' . htmlspecialchars($row["category_name"]) . '"> ' . htmlspecialchars($row["category_name"]) . '<br>';
      }
    } else {
      echo "No attributes found in database.";
    }
    $conn->close();
    ?>
    <br>
    <input type="submit" value="Submit">
  </form>

</body>
</html>
