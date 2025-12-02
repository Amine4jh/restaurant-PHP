<?php
require("../layouts/header.php");
require("../database.php");

$id = $_GET["id"];
$apiUrl = "https://www.themealdb.com/api/json/v1/1/lookup.php?i=$id";
$response = file_get_contents($apiUrl);

if ($response) {
  $data = json_decode($response, true);
  foreach ($data["meals"] as $item) {
    
?>
  <div class="container mt-5">
    <div class="card shadow-lg" style="max-width: 800px; margin: 2rem auto;">
      <img src="<?= $item["strMealThumb"] ?>" class="card-img-top" />
      <div class="card-body">
        <h3 class="card-title text-center mb-3"><?= $item["strMeal"] ?></h3>
        <p class="text-muted text-center mb-4">
          <strong>Category:</strong> <?= $item["strCategory"] ?> |
          <strong>Area:</strong> <?= $item["strArea"] ?>
        </p>

        <h5>Ingredients:</h5>
        <ul class="list-group mb-3">
          <li class="list-group-item"><?= $item["strIngredient1"] ?> - <?= $item["strMeasure1"] ?></li>
          <li class="list-group-item"><?= $item["strIngredient2"] ?> - <?= $item["strMeasure2"] ?></li>
          <li class="list-group-item"><?= $item["strIngredient3"] ?> - <?= $item["strMeasure3"] ?></li>
          <li class="list-group-item"><?= $item["strIngredient4"] ?> - <?= $item["strMeasure4"] ?></li>
          <li class="list-group-item"><?= $item["strIngredient5"] ?> - <?= $item["strMeasure5"] ?></li>
        </ul>

        <h5>Instructions:</h5>
        <p><?= $item["strInstructions"] ?></p>

        <div class="text-center mt-4">
          <a href="<?= $item["strYoutube"] ?>" target="_blank" class="btn btn-danger">
            Watch on YouTube
          </a>
        </div>
      </div>
    </div>
  </div>
<?php
  }
}
?>
