<?php
require("../layouts/header.php");
require("../layouts/database.php");

$message = "";
$data = "";
$apiUrl = "https://www.themealdb.com/api/json/v1/1/categories.php";
$response = file_get_contents($apiUrl);
if ($response) {
  $data = json_decode($response, true);
} else {
  $message = "Something went wrong with the API";
}
?>
  <section id="appContainer">
    <h1>Categories</h1>
    <?php
      if ($data) {
        echo "<div id='menuContainer'>";
        foreach ($data["categories"] as $category) {
          if ($category["strCategory"] == "Pork") {
            continue;
          }
          echo "<div id='menuItem'>";
          echo "<a href='http://localhost/lab1/menu/category.php?category=$category[strCategory]'><h4>";
          echo $category["strCategory"];
          echo "</h4>";
          echo "<img src='$category[strCategoryThumb]' width=300 />";
          echo "</a></div>";
        }
      echo "</div>";
      } else {
        echo "<h3 id='emptyMsg'>$message</h3>";
      }
      ?>
  </section>
</body>
</html>
