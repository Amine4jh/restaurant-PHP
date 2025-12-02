<?php
require("../layouts/header.php");
require("../database.php");

$statement = $connect->query("SELECT * FROM serveur");
$data = $statement->fetchAll(PDO::FETCH_OBJ);

?>
  <section id="appContainer">
    <h1>Serveurs</h1>
    <div id="appContent">
      <table>
        <thead>
          <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>CIN</th>
          </tr>
          </tr>
        </thead>
          <?php foreach ($data as $row) : ?>
          <tr>
            <td><?= $row->first_name ?></td>
            <td><?= $row->last_name ?></td>
            <td><?= $row->cin ?></td>
          </tr>
          <?php endforeach; ?>
      </table>
    </div>
    <button id="addBtn"><a class="text-light text-decoration-none" href="addServeur.php">Add Serveur</a></button> 
  </section>

</body>
</html>