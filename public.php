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

    <tr>
      <td>3 Enchiladas</td>
      <td>$14</td>
      <td>Entree</td>
      <td>Flour tortillas topped with red sauce and melted cheese, with your choice of ground beef or chicken. Served with rice and beans.</td>
    </tr>
    <tr>
      <td>Chimichanga</td>
      <td>$13</td>
      <td>Entree</td>
      <td>Chimichanga topped with queso with guacamole, sour cream, and pico on the side. Your choice of ground beef or chicken. Served with rice and beans.</td>
    </tr>
    <tr>
      <td>Chips and Queso</td>
      <td>$7</td>
      <td>Appetizer</td>
      <td>Homemade tortilla chips and queso</td>
    </tr>
    <tr>
      <td>Chips and Salsa</td>
      <td>$5</td>
      <td>Appetizer</td>
      <td>Homemade tortilla chips and mild salsa</td>
    </tr>
  </table>

  <div class="food_pics">
    <img src="img/Enchiladas.jpg" alt="Enchiladas">
    <img src="img/Chimichanga.jpg" alt="Chimichanga">
    <img src="img/Chips and Queso.jpg" alt="Chips and Queso">
    <img src="img/Chips and Salsa.jpg" alt="Chips and Salsa">
  </div>
</body>
</html>

