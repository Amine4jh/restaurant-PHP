<?php
$apiUrl = "https://free-food-menus-api-two.vercel.app/pagination";

// $category = "burgers";
// $apiUrl = "https://free-food-menus-api-two.vercel.app/$category";

$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

if ($data) {
  foreach ($data["pagination"] as $category => $count) {
    echo "$category => $count<br>";
  }
    // echo "<h2>Burgers</h2>";
    // foreach ($data as $item) {
    //   echo "<h3>{$item['name']}</h3>";
    //   echo "<img src='{$item['img']}' alt='{$item['name']}' width='200'>";
    // }
} else {
    echo "Error fetching $category items.";
}
?>