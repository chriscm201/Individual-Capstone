<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("db.luddy.indiana.edu", "i494f25_martichc", "chili6085flite", "i494f25_martichc");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_POST['item_id']) || !is_numeric($_POST['item_id'])) {
        die("Invalid item ID.");
    }

    $item_id = intval($_POST['item_id']);

    $conn->query("DELETE FROM menu_item_categories WHERE item_id = $item_id");

    if ($conn->query("DELETE FROM menu_items WHERE item_id = $item_id") === TRUE) {
        header("Location: public.php?deleted=1");
        exit();
    } else {
        echo "Error deleting item: " . $conn->error;
    }
}
?>
