<?php
// Connexion à la base
$c = new PDO("mysql:host=localhost;dbname=fsegnbi3","root","");

// Récupération de tous les produits
$sql = "SELECT * FROM lunettes";
$stm = $c->prepare($sql);
$stm->execute();
$lunettes = $stm->fetchAll();

// Vérifier si un produit a été envoyé depuis la boutique
$produitChoisi = null;
if (isset($_POST["produit_id"])) {
    $id = $_POST["produit_id"];
    $sqlChoix = "SELECT * FROM lunettes WHERE id = :id";
    $stmChoix = $c->prepare($sqlChoix);
    $stmChoix->execute([":id" => $id]);
    $produitChoisi = $stmChoix->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chic Eyes - Panier</title>
</head>
<body>
    <h1>🛒 Panier Chic Eyes</h1>

    <!-- Liste des lunettes -->
    <h2>Nos Lunettes</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Marque</th><th>Modèle</th><th>Type</th><th>Couleur</th><th>Prix</th><th>Disponibilité</th>
        </tr>
        <?php foreach($lunettes as $l): ?>
        <tr>
            <td><?= $l["id"] ?></td>
            <td><?= $l["marque"] ?></td>
            <td><?= $l["modele"] ?></td>
            <td><?= $l["type"] ?></td>
            <td><?= $l["couleur"] ?></td>
            <td><?= $l["prix"] ?> €</td>
            <td><?= $l["disponibilite"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- Produit choisi -->
    <?php if ($produitChoisi): ?>
        <h2>Produit ajouté au panier :</h2>
        <p><strong><?= $produitChoisi["marque"] ?> <?= $produitChoisi["modele"] ?></strong></p>
        <p>Type : <?= $produitChoisi["type"] ?> | Couleur : <?= $produitChoisi["couleur"] ?> | Prix : <?= $produitChoisi["prix"] ?> €</p>
    <?php endif; ?>

    <!-- Formulaire de commande -->
    <h2>Formulaire de commande</h2>
    <form method="post" action="valider_commande.php">
        <label>Nom :</label>
        <input type="text" name="nom" required><br><br>

        <label>Email :</label>
        <input type="email" name="email" required><br><br>

        <label>ID du produit choisi :</label>
        <input type="number" name="produit_id" value="<?= $produitChoisi ? $produitChoisi["id"] : "" ?>" required><br><br>

        <label>Quantité :</label>
        <input type="number" name="quantite" min="1" required><br><br>

        <button type="submit">Valider la commande</button>
    </form>
</body>
</html>
