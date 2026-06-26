<?php
class Produit {
    private $conn;
    private $table = "lunettes";

    // Constructeur
    public function __construct($db){
        $this->conn = $db;
    }

    // Ajouter une paire de lunettes
    public function ajouter($marque, $modele, $type, $couleur, $prix, $disponibilite){
        $query = "INSERT INTO " . $this->table . " (marque, modele, type, couleur, prix, disponibilite)
                  VALUES (:marque, :modele, :type, :couleur, :prix, :disponibilite)";
        $stm = $this->conn->prepare($query);
        $stm->bindParam(":marque", $marque);
        $stm->bindParam(":modele", $modele);
        $stm->bindParam(":type", $type);
        $stm->bindParam(":couleur", $couleur);
        $stm->bindParam(":prix", $prix);
        $stm->bindParam(":disponibilite", $disponibilite);
        return $stm->execute();
    }

    // Récupérer toutes les lunettes
    public function getAll(){
        $query = "SELECT * FROM " . $this->table;
        $stm = $this->conn->prepare($query);
        $stm->execute();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
