<?php
$conn = new mysqli("db.luddy.indiana.edu", "i494f25_martichc", "chili6085flite", "i494f25_martichc");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$category_sql = "SELECT category_id, category_name FROM categories";
$category_result = $conn->query($category_sql);

$errors = [];
$success = "";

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
        $errors[] = "Please select at least one category.";
    }

    if (empty($errors)) {
        $dish_name = trim($_POST["dish_name"]);
        $dish_name = $conn->real_escape_string($dish_name);

        $dish_price = trim($_POST["dish_price"]);
        $dish_price = $conn->real_escape_string($dish_price);

        $dish_description = trim($_POST["dish_description"]);
        $dish_description = $conn->real_escape_string($dish_description);

        $attributes = $_POST["dish_attributes"];

        $insert_sql = "INSERT INTO menu_items (item_name, price, description) 
                       VALUES ('$dish_name', '$dish_price', '$dish_description')";

        if ($conn->query($insert_sql) === TRUE) {
            $new_item_id = $conn->insert_id;

            foreach ($attributes as $cat_id) {
                $cat_id = intval($cat_id);
                $insert_attr_sql = "INSERT INTO location_menu (item_id, category_id) 
                                    VALUES ($new_item_id, $cat_id)";
                $conn->query($insert_attr_sql);
            }

            $success = "Dish added successfully! ✔";
        } else {
            $errors[] = "Database error: " . $conn->error;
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
    <a
