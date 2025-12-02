<?php
require("../layouts/header.php");
require("../layouts/database.php");

$clientErr = "";
$dateErr = "";
$serveurErr = "";
$tableErr = "";
$foodErr = "";
$taxErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $client = $_POST["client"];
  $date = $_POST["date"];
  $serveur = $_POST["serveur"];
  $table = $_POST["table"];
  $food = $_POST["food"];
  $tax = $_POST["tax"];
  $valid = true;

  if (empty($client)) {
    $clientErr = "This field is required";
    $valid = false;
  }
  if (empty($date)) {
    $dateErr = "This field is required";
    $valid = false;
  }
  if (empty($serveur)) {
    $serveurErr = "This field is required";
    $valid = false;
  }
  if (empty($table)) {
    $tableErr = "This field is required";
    $valid = false;
  }
  if (empty($food)) {
    $foodErr = "This field is required";
    $valid = false;
  }
  if (empty($tax)) {
    $taxErr = "This field is required";
    $valid = false;
  }

  if ($valid) {
    // add infos to database
  }
}


?>

  <section id="appContainer">
    <h1>Add new Commande</h1>
    <div id="appContent">
      <form action="" id="form" method="post">
        <div id="client">
          <label for="client">Client:</label>
          <input type="text" name="client" placeholder="Enter client name..." />
          <small><?= $clientErr ?></small>
        </div>
        <div id="date">
          <label for="date">Date:</label>
          <input type="date" name="date" />
          <small><?= $dateErr ?></small>
        </div>
        <div id="serveur">
          <label for="serveurInput">Serveur:</label>
          <select name="serveur">
            <option value="">...</option>
          </select>
          <small><?= $serveurErr ?></small>
        </div>
        <div id="food">
          <label for="food">Food:</label>
          <select name="food">
            <option value="">...</option>
          </select>
          <small><?= $foodErr ?></small>
        </div>
        <div id="table">
          <label for="">Table:</label>
          <input type="text" name="table" placeholder="Enter table number..." />
          <small><?= $tableErr ?></small>
        </div>
        <div id="tax">
          <label for="">Tax (%):</label>
          <input type="text" name="tax" />
          <small><?= $taxErr ?></small>
        </div>
        <div id="total">
          <h5>Total:</h5>
          <h5><span>00.00</span> DH</h5>
        </div>
        <button type="submit">Submit</button>
      </form>
    </div>
  </section>

</body>
</html>