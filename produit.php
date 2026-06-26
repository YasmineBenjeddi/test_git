<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chic Eyes - Ajout Lunettes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1> Ajouter une paire de lunettes</h1>

    <form action="ajoutprod.php" method="post">
        <label>Marque :</label><br>
        <input type="text" name="marque" required><br><br>

        <label>Modèle :</label><br>
        <input type="text" name="modele" required><br><br>

        <label>Type :</label><br>
        <input type="text" name="type" required><br><br>

        <label>Couleur :</label><br>
        <input type="text" name="couleur" required><br><br>

        <label>Prix (€) :</label><br>
        <input type="number" name="prix" step="0.01" required><br><br>

        <label>Disponibilité :</label><br>
        <input type="text" name="disponibilite" required><br><br>

        <input type="submit" name="ajout" value="Ajouter">
    </form>
</body>
</html>
