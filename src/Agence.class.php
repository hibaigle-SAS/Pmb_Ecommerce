<?php
class Agence extends Config
{
  // Ajouter une agence
  public function ajouter_agence($nom)
  {
    
    $stmt = $this->con()->prepare("INSERT INTO agences (nom) VALUES ( ?)");
    if ($stmt->execute([$nom])) {
      echo json_encode(['message' => "Agence Ajoutée"]);
    }
  }

  // Supprimer  agences
  public function supprimer_agence($id_agence)
  {
    $stmt = $this->con()->prepare("DELETE FROM agences WHERE id_agence = ?");
    $stmt->execute([$id_agence]);
    echo json_encode(['message' => "Agence Supprimée"]);
  }
// Modification  agences
public function modifier_agence($id_agence,$nom)
{
    if (!empty($id_agence) && !empty($nom)) {
        $sql = $this->con()->prepare("UPDATE agences SET nom=?
          WHERE id_agence = ?");
        if ($sql->execute([$id_agence, $nom])) {
            echo json_encode(['message' => "Agence mise à jour avec succès"]);
        } else {
            echo json_encode(['message' => "Erreur lors de la mise à jour"]);
        }
    } else {
        echo json_encode(['message' => "Tous les champs sont requis"]);
    }
}

public function modifier_wishlist($id_wish,$id_user, $id_produit)
{
    if (!empty($id_wish) && !empty($id_user) && !empty($id_produit)) {
        $sql = $this->con()->prepare("UPDATE wishlist SET  id_user=?,id_produit = ?
         WHERE id = ?");
        if ($sql->execute([$id_user, $id_produit,$id_wish])) {
            echo json_encode(['message' => "Wishlist mis à jour avec succès"]);
        } else {
            echo json_encode(['message' => "Erreur lors de la mise à jour"]);
        }
    } else {
        echo json_encode(['message' => "Tous les champs sont requis"]);
    }
}
  // Afficher les agences
  public function afficher_agence()
  {
    $stmt = $this->con()->prepare("SELECT * FROM agences");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
  }
}
