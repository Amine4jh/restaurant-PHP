<?php
require("../layouts/header.php");
require("../database.php");

$myQuery = "SELECT commande.*, serveur.first_name, food.name FROM commande JOIN serveur ON commande.serveur_id = serveur.id JOIN food ON commande.food_id = food.id";

$statement = $connect->query($myQuery);
$data = $statement->fetchAll(PDO::FETCH_OBJ);

?>
  <section id="appContainer">
    <h1>Commandes</h1>
    <div id="appContent">
      <table>
        <thead>
          <tr>
            <th>Client</th>
            <th>Date</th>
            <th>Serveur</th>
            <th>Table</th>
            <th>Food</th>
            <th>TOTAL</th>
            <th>Actions</th>
          </tr>
          </tr>
        </thead>
          <?php foreach ($data as $row) : ?>
          <tr>
            <td><?= $row->client ?></td>
            <td><?= $row->date ?></td>
            <td><?= $row->first_name ?></td>
            <td><?= $row->table ?></td>
            <td><?= $row->name ?></td>
            <td><?= $row->total ?></td>
            <td>
              <a class="btn btn-warning" href="editCommande.php?id=<?= $row->id ?>">
                Modify
              </a>
              <a 
                class="btn btn-danger" 
                href="delCommande.php?id=<?= $row->id ?>" 
                onclick="return confirm('Are you sure do you want to delete this commande?')"
                >
                Delete
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
      </table>
    </div>
    <button id="addBtn"><a class="text-light text-decoration-none" href="addCommande.php">Add Commande</a></button> 
  </section>

</body>
</html>