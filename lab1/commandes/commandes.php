<?php
require("../layouts/header.php");
require("../layouts/database.php");

$statement = $connect->query("SELECT * FROM commande");
$data = $statement->fetchAll(PDO::FETCH_OBJ);

?>
  <section id="appContainer">
    <h1>Commandes</h1>
    <div id="appContent">
      <table class="table table-success table-striped table-borderless">
        <thead class="table-dark">
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Client</th>
            <th scope="col">Date</th>
            <th scope="col">Serveur</th>
            <th scope="col">Table</th>
            <th scope="col">TOTAL</th>
          </tr>
        </thead>
        <tbody>
          <?php // Show commandes in the table ?>
          <tr>
            <th scope="row">1</th>
            <td>Mark</td>
            <td>Otto</td>
            <td>@mdo</td>
            <td>@mdo</td>
            <td>@mdo</td>
          </tr>
          <tr>
            <th scope="row">2</th>
            <td>Jacob</td>
            <td>Thornton</td>
            <td>@fat</td>
            <td>@fat</td>
            <td>@fat</td>
          </tr>
          <tr>
            <th scope="row">3</th>
            <td>John</td>
            <td>Doe</td>
            <td>@social</td>
            <td>@social</td>
            <td>@social</td>
          </tr>
        </tbody>
      </table>
    </div>
    <button id="addCmd"><a class="text-light text-decoration-none" href="addCommande.php">Add Commande</a></button> 
  </section>

</body>
</html>