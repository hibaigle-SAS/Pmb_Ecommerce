<?php
class Stock extends Config
{
public function ajouter_stock($id_agence, $id_produit, $quantite)
{
    try {
        // Vérification si le produit appartient à cette agence dans la table produit
        $verifProduit = $this->con()->prepare("SELECT COUNT(*) FROM produit WHERE id = ? AND id_agence = ?");
        $verifProduit->execute([$id_produit, $id_agence]);
        $produitExiste = $verifProduit->fetchColumn() > 0;

        if (!$produitExiste) {
            echo json_encode([
                'message' => "Erreur : Ce produit n'appartient pas à cette agence ou n'existe pas."
            ]);
            return;
        }

        // Démarrer la transaction
         $this->con()->beginTransaction();
            $insertStock = $this->con()->prepare("INSERT INTO stock_agence (id_agence, id_produit, quantite, date_ajout)
                                                  VALUES (?, ?, ?, NOW())");
            $insertStock->execute([$id_agence, $id_produit, $quantite]);
        //}

        // Mise à jour du stock global dans produit
        $updateProduit = $this->con()->prepare("UPDATE produit SET quantite = quantite + ? WHERE id = ?");
        $updateProduit->execute([$quantite, $id_produit]);

        // Commit
        $this->con()->commit();

        echo json_encode(['message' => "Stock ajouté ou mis à jour avec succès"]);
    } catch (PDOException $e) {
        $this->con()->rollBack();
        echo json_encode([
            'message' => "Erreur lors de l'ajout de stock",
            'erreur' => $e->getMessage()
        ]);
    }
}
public function modifier_stock_par_id($id_stock, $id_produit, $id_agence, $quantite_correcte)
{
    try {
        // Récupérer la quantité actuelle du stock et vérifier l'existence
        $stmt = $this->con()->prepare("SELECT quantite FROM stock_agence 
                                       WHERE id_stock = ? AND id_produit = ? AND id_agence = ?");
        $stmt->execute([$id_stock, $id_produit, $id_agence]);
        $ancienne_quantite = $stmt->fetchColumn();

        if ($ancienne_quantite === false) {
            echo json_encode([
                'message' => "Erreur : Aucun stock trouvé avec ces identifiants (id_stock, id_produit, id_agence)."
            ]);
            return;
        }

        // Calcul de la différence pour corriger la table produit
        $difference = $quantite_correcte - $ancienne_quantite;

        // Mise à jour de la ligne stock_agence
        $updateStock = $this->con()->prepare("UPDATE stock_agence SET quantite = ?, date_ajout = NOW()
                                              WHERE id_stock = ? AND id_produit = ? AND id_agence = ?");
        $updateStock->execute([$quantite_correcte, $id_stock, $id_produit, $id_agence]);

        // Mise à jour de la quantité dans produit
        $updateProduit = $this->con()->prepare("UPDATE produit SET quantite = quantite + ? WHERE id = ?");
        $updateProduit->execute([$difference, $id_produit]);

        echo json_encode(['message' => "Stock corrigé avec succès."]);
    } catch (PDOException $e) {
        echo json_encode([
            'message' => "Erreur lors de la modification du stock.",
            'erreur' => $e->getMessage()
        ]);
    }
}
public function supprimer_stock($id_stock, $id_produit, $id_agence)
{
    try {
        // Récupérer la quantité actuelle du stock avant suppression
        $stmt = $this->con()->prepare("SELECT quantite FROM stock_agence 
                                       WHERE id_stock = ? AND id_produit = ? AND id_agence = ?");
        $stmt->execute([$id_stock, $id_produit, $id_agence]);
        $quantiteStock = $stmt->fetchColumn();

        if ($quantiteStock === false) {
            echo json_encode([
                'message' => "Erreur : Aucun stock trouvé avec ces identifiants."
            ]);
            return;
        }

        // Démarrer la transaction
        $this->con()->beginTransaction();

        // Supprimer le stock de stock_agence
        $deleteStmt = $this->con()->prepare("DELETE FROM stock_agence 
                                             WHERE id_stock = ? AND id_produit = ? AND id_agence = ?");
        $deleteStmt->execute([$id_stock, $id_produit, $id_agence]);

        // Diminuer la quantité dans la table produit
        $updateProduit = $this->con()->prepare("UPDATE produit 
                                                SET quantite = quantite - ? 
                                                WHERE id = ?");
        $updateProduit->execute([$quantiteStock, $id_produit]);

        // Commit
        $this->con()->commit();

        echo json_encode(['message' => "Stock supprimé avec succès."]);
    } catch (PDOException $e) {
        $this->con()->rollBack();
        echo json_encode([
            'message' => "Erreur lors de la suppression du stock.",
            'erreur' => $e->getMessage()
        ]);
    }
}


 public function afficher_stock()
{
    $sql = "SELECT produit.id, produit.nomProduit,
            agences.nom, stock_agence.quantite, stock_agence.date_ajout
            FROM produit
            JOIN stock_agence ON produit.id = stock_agence.id_produit
            JOIN agences ON agences.id_agence = stock_agence.id_agence";

    $stmt = $this->con()->query($sql);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

   public function stock_par_agence($id_agence)
{
    try {
        $sql = "SELECT produit.id, produit.nomProduit AS produit,
                       agences.nom AS agence,
                       stock_agence.quantite, stock_agence.date_ajout
                FROM stock_agence
                JOIN produit ON stock_agence.id_produit = produit.id
                JOIN agences ON stock_agence.id_agence = agences.id_agence
                WHERE stock_agence.id_agence = ?";

        $stmt = $this->con()->prepare($sql);
        $stmt->execute([$id_agence]);
        $agence = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $agence ?: [];
    } catch (PDOException $e) {
        echo json_encode([
            'message' => "Erreur lors de la récupération du stock par agence",
            'erreur' => $e->getMessage()
        ]);
        return [];
    }
}

}

