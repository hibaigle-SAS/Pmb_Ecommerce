<?php
class Wishlist extends Config
{
  // Ajouter un produit à la wishlist
  public function ajouter_wishist($id_user, $id_produit)
  {
       // 1. Vérifier si l'utilisateur existe
        $verifUser = $this->con()->prepare("SELECT id FROM utilisateurs WHERE id = ?");
        $verifUser->execute([$id_user]);
        if ($verifUser->rowCount() === 0) {
            throw new Exception("Utilisateur introuvable.");
        }

           // 1. Vérifier si l'utilisateur existe
        $verifProd = $this->con()->prepare("SELECT id FROM produit WHERE id = ?");
        $verifProd->execute([$id_produit]);
        if ($verifProd->rowCount() === 0 and $verifProd)  {
            throw new Exception("Produit introuvable.");
        }
    $stmt = $this->con()->prepare("INSERT INTO wishlist (id_user, id_produit) VALUES (?, ?)");
    if ($stmt->execute([$id_user, $id_produit])) {
      echo json_encode(['message' => "Ajouté à la wishlist"]);
    }
  }

  // Supprimer de la wishlist
  public function supprimer_wishlist($id_wish)
  {
    $stmt = $this->con()->prepare("DELETE FROM wishlist WHERE id= ?");
    $stmt->execute([$id_wish]);
    echo json_encode(['message' => "Supprimé de la wishlist"]);
  }
// Modification de la wishlist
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
  // Afficher la wishlist
  public function afficher($id_user)
  {
    $sql="SELECT w.id_produit,
    p.nomProduit, p.prixVente FROM wishlist w JOIN produit
    p ON w.id_produit = p.id WHERE w.id_user = ?";
   $stmt = $this->con()->prepare($sql);
    $stmt->execute([$id_user]);
    $wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
     return $wishlist ?: [];
  }

}
