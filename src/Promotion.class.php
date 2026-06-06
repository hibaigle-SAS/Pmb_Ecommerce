<?php


class Promotion extends Config
{
    // Ajouter une promotion
    public function ajouter_promotion($id_produit, $reduction, $date_debut, $date_fin): array
    {
        // Vérifier que le produit existe
        $checkProduit = $this->con()->prepare("SELECT id FROM produit WHERE id = ?");
        $checkProduit->execute([$id_produit]);
        $produit = $checkProduit->fetch(PDO::FETCH_ASSOC);

        if (!$produit) {
            return ["error" => "Produit ID $id_produit introuvable."];
        }

        $stmt = $this->con()->prepare("
            INSERT INTO promotions (produit_id, pourcentage_reduction, date_debut, date_fin) 
            VALUES (?, ?, ?, ?)
        ");

        if ($stmt->execute([$id_produit, $reduction, $date_debut, $date_fin])) {
            return ["message" => "Promotion ajoutée avec succès"];
        }

        return ["error" => "Échec de l'ajout de la promotion"];
    }

    // Récupérer les produits en promotion
   // Récupérer les produits en promotion
public function produits_en_promotion(int $page = 1): array
{
    $limit = 50;
    $offset = ($page - 1) * $limit;

    try {
        // Compter le nombre total de promotions
        $countSql = "SELECT COUNT(*) AS total FROM promotions";
        $countStmt = $this->con()->query($countSql);
        $totalRows = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // Calcul du nombre total de pages
        $totalPages = ($totalRows > 0) ? ceil($totalRows / $limit) : 1;

        // Forcer la page à rester dans les bornes
        if ($page < 1) $page = 1;
        if ($page > $totalPages) $page = $totalPages;

        // Requête paginée
        $sql = "
            SELECT 
                p.id,
                p.nomProduit AS produit,
                p.marque,
                c.nom AS categorie,
                a.nom AS agence,
                p.prixVente,
                p.quantite,
                p.description_produit,
                p.image1,
                p.image2,
                p.image3,
                p.poid,
                p.nombre_pieces,
                p.kits,
                promo.pourcentage_reduction,
                promo.date_debut,
                promo.date_fin
            FROM produit AS p
            JOIN categorie AS c ON p.id_categorie = c.id
            JOIN agences AS a ON p.id_agence = a.id_agence
            JOIN promotions AS promo ON promo.produit_id = p.id
            ORDER BY p.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->con()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        return [
            'data'         => $data,
            'current_page' => $page,
            'total_pages'  => $totalPages,
            'total_items'  => $totalRows,
            'has_next'     => $page < $totalPages,
            'has_prev'     => $page > 1,
            'next_page'    => ($page < $totalPages) ? $page + 1 : null,
            'prev_page'    => ($page > 1) ? $page - 1 : null
        ];
    } catch (PDOException $e) {
        return [
            'status'  => 500,
            'message' => "Erreur serveur : " . $e->getMessage()
        ];
    }
}

    // Supprimer un produit en promotion
    public function supprimer_prod_prom($id_prom): array
    {
        $stmt = $this->con()->prepare("DELETE FROM promotions WHERE id = ?");
        if ($stmt->execute([$id_prom])) {
            return ["message" => "Promotion supprimée avec succès"];
        }

        return ["error" => "Erreur lors de la suppression"];
    }

    // Modifier un produit en promotion
    public function modifier_prod_prom($id_produit, $reduction, $date_debut, $date_fin, $id_prom): array
    {
        if (empty($id_produit) || empty($reduction) || empty($date_debut) || empty($date_fin) || empty($id_prom)) {
            return ["error" => "Tous les champs sont requis"];
        }

        $sql = $this->con()->prepare("
            UPDATE promotions 
            SET produit_id = ?, pourcentage_reduction = ?, date_debut = ?, date_fin = ? 
            WHERE id = ?
        ");

        if ($sql->execute([$id_produit, $reduction, $date_debut, $date_fin, $id_prom])) {
            return ["message" => "Promotion mise à jour avec succès"];
        }

        return ["error" => "Erreur lors de la mise à jour"];
    }
}
