<?php
include_once 'connbd.php';   // fichier de connexion
include_once 'fonction.php'; 

$database = new Database();
$db = $database->getconnection();

// Vérifier que tous les champs sont envoyés
if (isset($_POST["marque"], $_POST["modele"], $_POST["type"], $_POST["couleur"], $_POST["prix"], $_POST["disponibilite"])) {
    
    // Requête d'insertion
    $rq = "INSERT INTO lunettes (marque, modele, type, couleur, prix, disponibilite) 
           VALUES (:marque, :modele, :type, :couleur, :prix, :disponibilite)";
    
    $stm = $db->prepare($rq);
    
    // Paramètres
    $param = array(
        ":marque" => $_POST["marque"],
        ":modele" => $_POST["modele"],
        ":type" => $_POST["type"],
        ":couleur" => $_POST["couleur"],
        ":prix" => $_POST["prix"],
        ":disponibilite" => $_POST["disponibilite"]
    );
    
    // Exécution
    $r = $stm->execute($param);
    
    if ($r) {
        echo "Insertion validée ";
    } else {
        echo "Échec d'insertion ";
    }
}
?>
