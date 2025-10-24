<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("db.luddy.indiana.edu", "i494f25_martichc", "chili6085flite", "i494f25_martichc");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category_sql = "SELECT category_id, category_name FROM categories";
$category_result = $conn->query($category_sql);

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["dish_name"])) {
        $errors[] = "The dish name is required.";
    }

    if (empty($_POST["dish_price"]) || !is_numeric($_POST["dish_price"])) {
        $errors[] = "The dish price must be a valid number.";
    }

    if (empty($_POST["dish_description"])) {
        $errors[] = "The dish description is required.";
    }

    if (empty($_POST["dish_attributes"])) {
        $errors[] = "Please select at least one attribute.";
    }

    if (empty($errors)) {
        $dish_name = $conn->real_escape_string(trim($_POST["dish_name"]));
        $dish_price = $conn->real_escape_string(trim($_POST["dish_price"]));
        $dish_description = $conn->real_escape_string(trim($_POST["dish_description"]));
        $dish_attributes = array_map('intval', $_POST["dish_attributes"]);
        $sql = "INSERT INTO menu_items (item_name, price, description)
                VALUES ('$dish_name', $dish_price, '$dish_description')";

        if ($conn->query($sql) === TRUE) {
            $item_id = $conn->insert_id;
            foreach ($dish_attributes as $category_id) {
                $sql_link = "INSERT INTO menu_item_categories (item_id, category_id) VALUES ($item_id, $category_id)";
                $conn->query($sql_link);
            }

            echo "<p style='color:green;'>Dish added successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error adding dish: " . $conn->error . "</p>";
        }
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

  <h1>Add New Menu Item</h1>

  <?php
  if (!empty($errors)) {
      foreach ($errors as $error) {
          echo "<p style='color:red;'>$error</p>";
      }
  }
  ?>

  <form method="post" action="private.php">
    <label for="dish_name">Dish Name:</label><br>
    <input type="text" name="dish_name" id="dish_name" required><br><br>

    <label for="dish_price">Dish Price:</label><br>
    <input type="number" step="0.01" name="dish_price" id="dish_price" required><br><br>

    <label for="dish_description">Dish Description:</label><br>
    <textarea name="dish_description" id="dish_description" rows="4" cols="50" required></textarea><br><br>

    <label>Dish Categories:</label><br>
    <?php
    if ($category_result->num_rows > 0) {
        while($row = $category_result->fetch_assoc()) {
            echo '<input type="checkbox" name="dish_attributes[]" value="' . $row['category_id'] . '"> ' . htmlspecialchars($row['category_name']) . '<br>';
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
