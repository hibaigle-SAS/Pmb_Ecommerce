<?php


class ProduitGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Produit();
    }

    public function afficher_tous(): array
    {
        return $this->model->tous_les_produits() ?? [];
    }
public function rechercher(array $data): array
{
    try {
        // 🔹 Vérifier le mot clé
        if (empty($data['mot_cle'] ?? '')) {
            return [
                'error'   => true,
                'message' => 'Veuillez entrer un mot clé pour la recherche.'
            ];
        }

        $mot_cle = trim($data['mot_cle']);

        // 🔹 Récupérer la page (par défaut = 1)
        $page = (isset($data['page']) && is_numeric($data['page']) && $data['page'] > 0)
            ? (int)$data['page']
            : 1;

        // 🔹 Appel du modèle avec pagination
        $result = $this->model->recherche_produits($mot_cle, $page);

        // 🔹 Gestion des erreurs éventuelles du modèle
        if (!empty($result['error'] ?? false)) {
            return [
                'error'   => true,
                'message' => $result['message'] ?? 'Erreur lors de la recherche.'
            ];
        }

        // 🔹 Retour structuré avec pagination
        return [
            'error'        => false,
            'message'      => empty($result['data']) 
                ? 'Aucun produit trouvé pour cette recherche.' 
                : 'Produits trouvés avec succès.',
            'mot_cle'      => $mot_cle,
            'resultats'    => $result['data'],
            'current_page' => $result['current_page'],
            'total_pages'  => $result['total_pages'],
            'total_items'  => $result['total_items'],
            'has_next'     => $result['has_next'],
            'has_prev'     => $result['has_prev'],
            'next_page'    => $result['next_page'],
            'prev_page'    => $result['prev_page']
        ];

    } catch (Exception $e) {
        return [
            'error'   => true,
            'message' => 'Erreur lors de la recherche : ' . $e->getMessage()
        ];
    }
}



   public function pag_prod(int $page = 1): array
    {
        try {
            return $this->model->pagination($page);
        } catch (Exception $e) {
            return [
                'error'   => true,
                'message' => 'Erreur lors de la pagination : ' . $e->getMessage()
            ];
        }
    }

  public function getAll()
    {
        $data = $this->model->categories();
        return $data;
    }
public function afficher_par_categorie(array $data): array
{
    try {
        // Vérifier la présence de l'ID de catégorie
        if (!isset($data['id_categorie']) || empty($data['id_categorie'])) {
            return [
                'error'   => true,
                'message' => "ID de catégorie requis."
            ];
        }

        $id_categorie = (int)$data['id_categorie'];

        // Récupérer la page, valeur par défaut = 1
        $page = (isset($data['page']) && is_numeric($data['page']) && $data['page'] > 0)
            ? (int)$data['page']
            : 1;

        // Appel au modèle
        $result = $this->model->produit_par_categorie($id_categorie, $page);

        // Structuration de la réponse
        return [
            // 'error'        => false,
            // 'message'      => empty($result['data']) 
            //                     ? "Aucun produit trouvé pour cette catégorie." 
            //                     : "Produits récupérés avec succès.",
            'produits'     => $result['data'],
            'id_categorie' => $result['id_categorie'],
            'page'         => $result['current_page'],
            'totalPages'   => $result['total_pages'],
            'prevPage'     => $result['prev_page'],
            'nextPage'     => $result['next_page'],
            'total'        => $result['total_items']
        ];

    } catch (Exception $e) {
        return [
            'error'   => true,
            'message' => "Erreur lors de la récupération des produits : " . $e->getMessage()
        ];
    }
}
    public function afficher_par_agence(array $data): array
    {
       try {
        // Vérifier la présence de l'ID de catégorie
        if (!isset($data['id_agence']) || empty($data['id_agence'])) {
            return [
                'error'   => true,
                'message' => "ID de catégorie requis."
            ];
        }

        $id_agence = (int)$data['id_agence'];

        // Récupérer la page, valeur par défaut = 1
        $page = (isset($data['page']) && is_numeric($data['page']) && $data['page'] > 0)
            ? (int)$data['page']
            : 1;

        // Appel au modèle
        $result = $this->model->produit_par_agence($id_agence, $page);

        // Structuration de la réponse
        return [
            // 'error'        => false,
            // 'message'      => empty($result['data']) 
            //                     ? "Aucun produit trouvé pour cette catégorie." 
            //                     : "Produits récupérés avec succès.",
            'produits'     => $result['data'],
            'id_agence' => $result['id_agence'],
            'page'         => $result['current_page'],
            'totalPages'   => $result['total_pages'],
            'prevPage'     => $result['prev_page'],
            'nextPage'     => $result['next_page'],
            'total'        => $result['total_items']
        ];

    } catch (Exception $e) {
        return [
            'error'   => true,
            'message' => "Erreur lors de la récupération des produits : " . $e->getMessage()
        ];
    }
}

    public function filtrer(array $data): array
    {
        return $this->model->filtrer($data) ?? [];
    }
}
