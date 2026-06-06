<?php

class Produit extends Config
{
    // Tous les produits avec jointures correctes
    public function tous_les_produits(): array
    {
        $sql = "SELECT 
                    produit.id,
                    produit.nomProduit AS produit,
                    produit.marque,
                    categorie.nom AS categorie,
                    agences.nom AS agence,
                    produit.prixVente,
                    produit.quantite,
                    produit.description_produit,
                    produit.image1,
                    produit.image2,
                    produit.image3,
                    produit.poid,
                    produit.nombre_pieces,
                    produit.kits
                FROM produit
                JOIN categorie ON produit.id_categorie = categorie.id
                JOIN agences ON produit.id_agence = agences.id_agence
                ORDER BY produit.id DESC";

        $stmt = $this->con()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

public function recherche_produits(string $mot_cle, int $page = 1): array
{
    try {
        // 🔹 Paramètres de pagination
        $limit = 2;

        // 🔹 Sécurisation du mot clé
        $mot_cle = trim($mot_cle);
        $mot_cle_sql = "%" . htmlspecialchars($mot_cle, ENT_QUOTES, 'UTF-8') . "%";

        // 🔹 1) Compter le total de résultats
        $countSql = "
            SELECT COUNT(*) AS total
            FROM produit
            JOIN categorie ON produit.id_categorie = categorie.id
            JOIN agences ON produit.id_agence = agences.id_agence
            WHERE produit.nomProduit LIKE :m1
               OR categorie.nom LIKE :m2
               OR agences.nom LIKE :m3
               OR produit.description_produit LIKE :m4
        ";
        $countStmt = $this->con()->prepare($countSql);
        foreach ([':m1', ':m2', ':m3', ':m4'] as $param) {
            $countStmt->bindValue($param, $mot_cle_sql, PDO::PARAM_STR);
        }
        $countStmt->execute();

        $totalRows = (int) ($countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
        $totalPages = max(1, (int) ceil($totalRows / $limit));

        // 🔹 2) Corriger la page si elle dépasse les bornes
        $page = max(1, min($page, $totalPages));

        // 🔹 3) Calcul de l’offset
        $offset = ($page - 1) * $limit;

        // 🔹 4) Requête paginée
        $sql = "
            SELECT
                produit.id,
                produit.nomProduit AS produit,
                produit.marque,
                categorie.nom AS categorie,
                agences.nom AS agence,
                produit.prixVente,
                produit.quantite,
                produit.description_produit,
                produit.image1,
                produit.image2,
                produit.image3,
                produit.poid,
                produit.nombre_pieces,
                produit.kits
            FROM produit
            JOIN categorie ON produit.id_categorie = categorie.id
            JOIN agences ON produit.id_agence = agences.id_agence
            WHERE produit.nomProduit LIKE :m1
               OR categorie.nom LIKE :m2
               OR agences.nom LIKE :m3
               OR produit.description_produit LIKE :m4
            ORDER BY produit.id DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->con()->prepare($sql);
        foreach ([':m1', ':m2', ':m3', ':m4'] as $param) {
            $stmt->bindValue($param, $mot_cle_sql, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 🔹 5) Retour JSON clair et complet
        return [
            'success'       => true,
            'mot_cle'       => $mot_cle,
            'current_page'  => $page,
            'total_pages'   => $totalPages,
            'total_items'   => $totalRows,
            'limit'         => $limit,
            'has_next'      => $page < $totalPages,
            'has_prev'      => $page > 1,
            'next_page'     => ($page < $totalPages) ? $page + 1 : null,
            'prev_page'     => ($page > 1) ? $page - 1 : null,
            'data'          => $data ?: []
        ];

    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Erreur lors de la recherche : ' . $e->getMessage()
        ];
    }
}

public function pagination(int $page = 1): array
{
    $limit = 2;
    $offset = ($page - 1) * $limit;

    // Compter le nombre total de produits
    $countSql = "SELECT COUNT(*) as total FROM produit";
    $countStmt = $this->con()->query($countSql);
    $totalRows = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Calcul du nombre total de pages
    $totalPages = ($totalRows > 0) ? ceil($totalRows / $limit) : 1;

    // Forcer la page à rester dans les bornes
    if ($page < 1) $page = 1;
    if ($page > $totalPages) $page = $totalPages;

    // Requête paginée
    $sql = "SELECT 
            produit.id,
                    produit.nomProduit AS produit,
                    produit.marque,
                    categorie.nom AS categorie,
                    agences.nom AS agence,
                    produit.prixVente,
                    produit.quantite,
                    produit.description_produit,
                    produit.image1,
                    produit.image2,
                    produit.image3,
                    produit.poid,
                    produit.nombre_pieces,
                    produit.kits
            FROM produit
            JOIN categorie ON produit.id_categorie = categorie.id
            JOIN agences ON produit.id_agence = agences.id_agence
            ORDER BY produit.id DESC
            LIMIT :limit OFFSET :offset";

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
}
public function produit_par_categorie(int $id_categorie, int $page = 1): array
{
    $limit = 50; // Nombre de produits par page (modifiable)
    $offset = ($page - 1) * $limit;

    // Compter le nombre total de produits pour cette catégorie
    $countSql = "SELECT COUNT(*) as total 
                 FROM produit
                 WHERE id_categorie = :id_categorie";
    $countStmt = $this->con()->prepare($countSql);
    $countStmt->bindValue(':id_categorie', $id_categorie, PDO::PARAM_INT);
    $countStmt->execute();

    $totalRows = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Calcul du nombre total de pages
    $totalPages = ($totalRows > 0) ? ceil($totalRows / $limit) : 1;

    // Forcer la page à rester dans les bornes
    if ($page < 1) $page = 1;
    if ($page > $totalPages) $page = $totalPages;

    // Requête principale avec pagination
    $sql = "SELECT 
                produit.id,
                produit.nomProduit AS produit,
                produit.marque,
                categorie.nom AS categorie,
                agences.nom AS agence,
                produit.prixVente,
                produit.quantite,
                produit.description_produit,
                produit.image1,
                produit.image2,
                produit.image3,
                produit.poid,
                produit.nombre_pieces,
                produit.kits
            FROM produit
            JOIN categorie ON produit.id_categorie = categorie.id
            JOIN agences ON produit.id_agence = agences.id_agence
            WHERE produit.id_categorie = :id_categorie
            ORDER BY produit.id DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $this->con()->prepare($sql);
    $stmt->bindValue(':id_categorie', $id_categorie, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    return [
        'data'          => $data,
        'id_categorie'  => $id_categorie,
        'current_page'  => $page,
        'total_pages'   => $totalPages,
        'total_items'   => $totalRows,
        'has_next'      => $page < $totalPages,
        'has_prev'      => $page > 1,
        'next_page'     => ($page < $totalPages) ? $page + 1 : null,
        'prev_page'     => ($page > 1) ? $page - 1 : null
    ];
}

    // Produits par agence
public function produit_par_agence(int $id_agence, int $page = 1): array
{
    $limit = 50; // Nombre de produits par page (modifiable)
    $offset = ($page - 1) * $limit;

    // Compter le nombre total de produits pour cette agence
    $countSql = "SELECT COUNT(*) as total 
                 FROM produit
                 WHERE id_agence = :id_agence";
    $countStmt = $this->con()->prepare($countSql);
    $countStmt->bindValue(':id_agence', $id_agence, PDO::PARAM_INT);
    $countStmt->execute();

    $totalRows = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

    // Calcul du nombre total de pages
    $totalPages = ($totalRows > 0) ? ceil($totalRows / $limit) : 1;

    // Forcer la page à rester dans les bornes
    if ($page < 1) $page = 1;
    if ($page > $totalPages) $page = $totalPages;

    // Requête principale avec pagination
    $sql = "SELECT 
                produit.id,
                produit.nomProduit AS produit,
                produit.marque,
                categorie.nom AS categorie,
                agences.nom AS agence,
                produit.prixVente,
                produit.quantite,
                produit.description_produit,
                produit.image1,
                produit.image2,
                produit.image3,
                produit.poid,
                produit.nombre_pieces,
                produit.kits
            FROM produit
            JOIN categorie ON produit.id_categorie = categorie.id
            JOIN agences ON produit.id_agence = agences.id_agence
            WHERE produit.id_agence = :id_agence
            ORDER BY produit.id DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $this->con()->prepare($sql);
    $stmt->bindValue(':id_agence', $id_agence, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    return [
        'data'          => $data,
        'id_agence'     => $id_agence,
        'current_page'  => $page,
        'total_pages'   => $totalPages,
        'total_items'   => $totalRows,
        'has_next'      => $page < $totalPages,
        'has_prev'      => $page > 1,
        'next_page'     => ($page < $totalPages) ? $page + 1 : null,
        'prev_page'     => ($page > 1) ? $page - 1 : null
    ];
}

    // toutes les categories
  public function categories()
  {
    $stmt = $this->con()->prepare("SELECT * FROM categorie");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
  }

    // Filtrage dynamique
    public function filtrer(array $filtre = []): array
    {
        $sql = "SELECT * FROM produit WHERE 1=1";
        $params = [];

        if (!empty($filtre['marque'])) {
            $sql .= " AND marque = ?";
            $params[] = $filtre['marque'];
        }

        if (!empty($filtre['categorie'])) {
            $sql .= " AND id_categorie = ?";
            $params[] = $filtre['categorie'];
        }

        $stmt = $this->con()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}


