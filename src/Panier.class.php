<?php
class Panier extends Config
{
    // Ajouter un produit au panier
    public function ajouter_panier($id_user, $id_produit, $quantite)
    {
        try {
            // Vérifier utilisateur
            $verifUser = $this->con()->prepare("SELECT id FROM utilisateurs WHERE id = ?");
            $verifUser->execute([$id_user]);
            if ($verifUser->rowCount() === 0) {
                return ['error' => "Utilisateur introuvable."];
            }

            // Vérifier produit
            $checkProduit = $this->con()->prepare("SELECT quantite FROM produit WHERE id = ?");
            $checkProduit->execute([$id_produit]);
            $produit = $checkProduit->fetch(PDO::FETCH_ASSOC);

            if (!$produit) {
                return ['error' => "Produit ID $id_produit introuvable."];
            }

            if ($quantite <= 0) {
                return ['error' => "Quantité invalide pour le produit ID $id_produit."];
            }

            // Ajouter au panier
            $stmt = $this->con()->prepare("INSERT INTO panier_tmp (id_user, id_produit, quantite) VALUES (?, ?, ?)");
            if ($stmt->execute([$id_user, $id_produit, $quantite])) {
                return ['message' => "Produit ajouté au panier"];
            }

            return ['error' => "Échec de l'ajout au panier"];

        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Supprimer un produit du panier
    public function supprimer_du_panier($id_user, $id_produit)
    {
        $stmt = $this->con()->prepare("DELETE FROM panier_tmp WHERE id_user = ? AND id_produit = ?");
        if ($stmt->execute([$id_user, $id_produit])) {
            return ['message' => "Produit supprimé du panier"];
        }
        return ['error' => "Erreur lors de la suppression"];
    }

    // Lister le panier
    public function afficher_panier($id_user)
    {
        $stmt = $this->con()->prepare("
            SELECT pr.id, pr.nomProduit, pr.prixVente, pt.quantite,pr.image1,pr.image2,pr.image3
            FROM panier_tmp pt 
            JOIN produit pr ON pt.id_produit = pr.id 
            WHERE pt.id_user = ?
        ");
        $stmt->execute([$id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // Total panier
    public function total_panier($id_user)
    {
        $stmt = $this->con()->prepare("
            SELECT SUM(pr.prixVente * pt.quantite) as total 
            FROM panier_tmp pt 
            JOIN produit pr ON pt.id_produit = pr.id 
            WHERE pt.id_user = ?
        ");
        $stmt->execute([$id_user]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0];
    }
}
