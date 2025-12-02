<?php
require("../layouts/header.php");
require("../database.php");

$fnErr = "";
$lnErr = "";
$cinErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $firstName = $_POST["first_name"];
  $lastName = $_POST["last_name"];
  $cin = $_POST["cin"];
  $valid = true;

  if (empty($firstName)) {
    $fnErr = "This field is required";
    $valid = false;
  }

  if (empty($lastName)) {
    $lnErr = "This field is required";
    $valid = false;
  }

  if (empty($cin)) {
    $cinErr = "This field is required";
    $valid = false;
  }

  if ($valid) {
    $statement = $connect->prepare("INSERT INTO serveur (first_name,last_name,cin) VALUES (:fn,:ln,:cin)");
    $statement->bindParam("fn", $firstName);
    $statement->bindParam("ln", $lastName);
    $statement->bindParam("cin", $cin);
    $statement->execute();
    header("Location:serveurs.php");
  }
}

?>

  <section id="appContainer">
    <h1>Add new serveur</h1>
    <div id="appContent">
      <form action="" id="form" method="post">
        <div>
          <label for="first_name">First Name:</label>
          <input type="text" name="first_name" id="first_name" placeholder="Enter first name..." value="<?= $firstName ?? '' ?>" />
          <small><?= $fnErr ?></small>
        </div>
        <div>
          <label for="last_name">Last Name:</label>
          <input type="text" name="last_name" id="last_name" placeholder="Enter last name..." value="<?= $lastName ?? '' ?>" />
          <small><?= $lnErr ?></small>
        </div>
        <div>
          <label for="cin">CIN:</label>
          <input type="text" name="cin" id="cin" placeholder="Enter cin..." value="<?= $cin ?? '' ?>" />
          <small><?= $cinErr ?></small>
        </div>
        <button type="submit">Add</button>
      </form>
    </div>
  </section>

</body>
</html>
