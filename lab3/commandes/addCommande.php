<?php
require("../layouts/header.php");
require("../database.php");

// get serveurs
$statement = $connect->query("SELECT * FROM serveur");
$serveurs = $statement->fetchAll(PDO::FETCH_OBJ);

// get food
$statement = $connect->query("SELECT * FROM food");
$meals = $statement->fetchAll(PDO::FETCH_OBJ);

$serveur = '';
$food = '';

$clientErr = "";
$dateErr = "";
$serveurErr = "";
$tableErr = "";
$foodErr = "";
$taxErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $client = $_POST["client"];
  $date = $_POST["date"];
  $serveur = $_POST["serveurSelect"];
  $table = $_POST["table"];
  $food = $_POST["food"];
  $tax = $_POST["tax"];
  $total = 100;
  $valid = true;

  $startDate = strtotime(date('Y-m-d', strtotime($date)) );
  $currentDate = strtotime(date('Y-m-d'));

  if (empty($client)) {
    $clientErr = "This field is required";
    $valid = false;
  }

  if (empty($date)) {
    $dateErr = "This field is required";
    $valid = false;
  } elseif ($startDate < $currentDate) {
    $dateErr = "Date must be in future";
    $valid = false;
  }

  if (empty($serveur)) {
    $serveurErr = "This field is required";
    $valid = false;
  }

  if (empty($table)) {
    $tableErr = "This field is required";
    $valid = false;
  } elseif (!is_numeric($table) || $table < 0) {
    $tableErr = "Table must be a positive number";
    $valid = false;
  }

  if (empty($food)) {
    $foodErr = "This field is required";
    $valid = false;
  }

  if (empty($tax)) {
    $taxErr = "This field is required";
    $valid = false;
  } elseif (!is_numeric($tax) || $tax < 0) {
    $taxErr = "Tax must be a positive number";
    $valid = false;
  } elseif (strlen($tax) > 2) {
    $taxErr = "Tax must have just two numbers";
    $valid = false;
  }

  if ($valid) {
    $total = 0;
    $stmt = $connect->query("SELECT price FROM food WHERE id=$food");
    $get_price = $stmt->fetch(PDO::FETCH_OBJ);
    $total = $get_price->price + ($get_price->price * ($tax / 100));

    // $statement = $connect->prepare("INSERT INTO commande (client,date,serveur_id,`table`,food_id,tax,total) VALUES (:cl,:dt,:sr,:tbl,:fd,:tx,:ttc)");
    // $statement->bindParam("cl", $client);
    // $statement->bindParam("dt", $date);
    // $statement->bindParam("sr", $serveur);
    // $statement->bindParam("tbl", $table);
    // $statement->bindParam("fd", $food);
    // $statement->bindParam("tx", $tax);
    // $statement->bindParam("ttc", $total);
    // $statement->execute();


    header("Location:commandes.php");
  }
}

?>

  <section id="appContainer">
    <h1>Add new Commande</h1>
    <div id="appContent">
      <form action="" id="form" method="post">
        <div id="client">
          <label for="client">Client:</label>
          <input type="text" name="client" placeholder="Enter client name..." value="<?= $client ?? '' ?>" />
          <small><?= $clientErr ?></small>
        </div>
        <div id="date">
          <label for="date">Date:</label>
          <input type="date" name="date" value="<?= $date ?? '' ?>" />
          <small><?= $dateErr ?></small>
        </div>
        <div id="serveur">
          <label for="serveurSelect">Serveur:</label>
          <select name="serveurSelect" id="serveurSelect">
            <option value="">Choose a serveur...</option>
            <?php foreach ($serveurs as $row): ?>
              <option value="<?= $row->id ?>" <?= $serveur == $row->id ? 'selected' : '' ?>><?= $row->first_name ?></option>
            <?php endforeach; ?>
          </select>
          <small><?= $serveurErr ?></small>
        </div>
        <div id="splitInputContainer">
          <div id="">
            <label for="food">Food:</label>
            <select name="food" id="food">
              <option value="">Choose meal...</option>
              <?php foreach ($meals as $row): ?>
                <option value="<?= $row->id ?>" <?= $food == $row->id ? 'selected' : '' ?>><?= $row->name ?></option>
              <?php endforeach; ?>
            </select>
            <small><?= $foodErr ?></small>
          </div>
          <div id="">
            <label for="food">Food:</label>
            <select name="food" id="food">
              <option value="">Choose meal...</option>
              <?php foreach ($meals as $row): ?>
                <option value="<?= $row->id ?>" <?= $food == $row->id ? 'selected' : '' ?>><?= $row->name ?></option>
              <?php endforeach; ?>
            </select>
            <small><?= $foodErr ?></small>
          </div>
        </div>
        <div>
          <label for="">Table:</label>
          <input type="text" name="table" placeholder="Enter table number..." value="<?= $table ?? '' ?>" />
          <small><?= $tableErr ?></small>
        </div>
        <div id="tax">
          <label for="">Tax (%):</label>
          <input type="text" name="tax"  value="<?= $tax ?? 20 ?>" />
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
