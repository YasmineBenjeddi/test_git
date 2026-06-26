<?php
include_once 'connbd.php';

$database = new Database();
$db = $database->getConnection();

// Vérifier que tous les champs sont envoyés
if (isset($_POST["nom"], $_POST["email"], $_POST["produit_id"], $_POST["quantite"])) {
    
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $produit_id = $_POST["produit_id"];
    $quantite = $_POST["quantite"];

    // Requête d'insertion
    $sql = "INSERT INTO commandes (nom_client, email, produit_id, quantite) 
            VALUES (:nom, :email, :produit_id, :quantite)";
    
    $stm = $db->prepare($sql);
    $stm->bindParam(":nom", $nom);
    $stm->bindParam(":email", $email);
    $stm->bindParam(":produit_id", $produit_id);
    $stm->bindParam(":quantite", $quantite);

    if ($stm->execute()) {
        echo "<h2> Commande validée !</h2>";
        echo "<p>Merci $nom, votre commande a bien été enregistrée.</p>";
    } else {
        echo "<h2>Erreur lors de l'enregistrement de la commande.</h2>";
    }
} else {
    echo "<h2>Formulaire incomplet.</h2>";
}
?>
