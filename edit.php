<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="css/grid.css">
</head>


<body>
<div class="navbar">
  <a href="home.php">Home</a>
  <a href="public.php">Public</a>
  <a href="private.php">Private</a>
  <button class="discount-button" type="button" onclick="checkDiscount()">Check Discount</button>
  <script src="js/site.js"></script>
</div>

<?php
$servername = "db.luddy.indiana.edu";
$username = "i494f25_martichc";
$password = "chili6085flite";
$dbname = "i494f25_martichc";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $new_name = trim($_POST['item_name']);
    $new_price = floatval($_POST['price']);
    $new_description = trim($_POST['description']);

    if ($new_name && $new_price && $new_description) {
    if ($new_price < 0) {
        echo "<p style='color:red;'>Price cannot be negative.</p>";
    } else {
        $update = $conn->prepare("UPDATE menu_items SET item_name=?, price=?, description=? WHERE item_id=?");
        $update->bind_param("sdsi", $new_name, $new_price, $new_description, $id);
        if ($update->execute()) {
            echo "<p style='color:green;'>Item updated successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error updating item: " . $conn->error . "</p>";
        }
        $update->close();
    }
} else {
    echo "<p style='color:red;'>All fields are required.</p>";
}

}

$stmt = $conn->prepare("SELECT item_name, price, description FROM menu_items WHERE item_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
?>


  <h1>Edit Menu Item</h1>

  <?php if ($item): ?>
  <form method="post" action="edit.php?id=<?php echo $id; ?>">
    <label>Dish Name:</label><br>
    <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required><br><br>

    <label>Price:</label><br>
    <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($item['price']); ?>" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required><?php echo htmlspecialchars($item['description']); ?></textarea><br><br>

    <input type="submit" name="update" value="Update Item">
  </form>
  <?php else: ?>
    <p>Item not found.</p>
  <?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
