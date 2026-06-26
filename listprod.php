<?php
include_once 'connbd.php';
include_once 'fonction.php';

$database = new Database();
$db = $database->getconnection();
$produit = new Produit($db);

// Récupération de tous les produits (lunettes)
$products = $produit->getAll();

echo "<h1>Liste des lunettes Chic Eyes</h1>";
echo "<table border='1' cellpadding='8' cellspacing='0'>
    <tr>
      <th>ID</th>
      <th>Marque</th>
      <th>Modèle</th>
      <th>Type</th>
      <th>Couleur</th>
      <th>Prix </th>
      <th>Disponibilité</th>
    </tr>";

foreach($products as $prod){
    echo "<tr>";
    echo "<td>" . $prod['id'] . "</td>";
    echo "<td>" . $prod['marque'] . "</td>";
    echo "<td>" . $prod['modele'] . "</td>";
    echo "<td>" . $prod['type'] . "</td>";
    echo "<td>" . $prod['couleur'] . "</td>";
    echo "<td>" . $prod['prix'] . "</td>";
    echo "<td>" . $prod['disponibilite'] . "</td>";
    echo "</tr>";
} 

echo "</table>";
?>
