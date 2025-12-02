<?php
require("../layouts/header.php");
require("../layouts/database.php");

$category = $_GET["category"];
$apiUrl = "https://www.themealdb.com/api/json/v1/1/filter.php?c=$category";
$response = file_get_contents($apiUrl);
?>

<div class="container mt-5" id="foodContainer">
<div class="row row-cols-4 row-gap-3">
<?php
if ($response) {
  $data = json_decode($response, true);
  foreach ($data["meals"] as $item) {
?>
  <div class="col">
    <div class="card" style="width: 18rem;">
      <img src="<?= $item["strMealThumb"] ?>" alt="" class="card-img-top" />
      <div class="card-body">
        <h5 class="card-title"><?= $item["strMeal"] ?></h5>
        <h5 class="card-text">$0.99</h5>
        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
      </div>
    </div>
  </div>
<?php
  }
} else {
  die("Something went wrong with the API");
  // $message = "Something went wrong with the API";
}
?>
</div>

