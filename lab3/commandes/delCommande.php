<?php

require("../database.php");

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $stmt = $connect->query("DELETE FROM commande WHERE id=$id");
  $stmt->execute();
  header("Location:commandes.php");
}
header("Location:commandes.php");
