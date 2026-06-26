<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chic Eyes - Supprimer Lunettes</title>
</head>
<body>
    <h1>Supprimer une paire de lunettes</h1>

    <form action="deleteprod.php" method="post">
        <label>ID du produit à supprimer :</label><br>
        <input type="number" name="id" required><br><br>
        <input type="submit" name="supprimer" value="Supprimer">
    </form>
</body>
</html>