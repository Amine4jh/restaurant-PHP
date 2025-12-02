<?php
require("../layouts/header.php");
require("../database.php");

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
    <a style="text-decoration:none;" href="food.php?id=<?= $item["idMeal"] ?>">
    <div class="card" style="width: 18rem;" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="<?= $item["strMeal"] ?>">
      <img src="<?= $item["strMealThumb"] ?>" alt="" class="card-img-top" />
      <div class="card-body">
        <h5 class="card-title" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
          <?= $item["strMeal"] ?>
        </h5>
        <!-- <h5 class="card-text">$0.99</h5> -->
        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
      </div>
    </div>
    </a>
  </div>
<?php
  }
} else {
  die("Something went wrong with the API");
  // $message = "Something went wrong with the API";
}
?>
</div>

<script>
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
