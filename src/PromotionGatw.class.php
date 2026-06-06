<?php
class PromotionGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Promotion();
    }

    // Ajouter une promotion
    public function ajouter(array $data): array
    {
        if (empty($data['id_produit']) || empty($data['reduction']) || empty($data['date_debut']) || empty($data['date_fin'])) {
            return ["error" => "Champs requis manquants pour ajouter une promotion."];
        }

        return $this->model->ajouter_promotion(
            $data['id_produit'],
            $data['reduction'],
            $data['date_debut'],
            $data['date_fin']
        );
    }

    // Modifier une promotion
    public function modifier(array $data): array
    {
        if (empty($data['id_produit']) || empty($data['reduction']) || empty($data['date_debut']) || empty($data['date_fin']) || empty($data['id_prom'])) {
            return ["error" => "Champs requis manquants pour modifier une promotion."];
        }

        return $this->model->modifier_prod_prom(
            $data['id_produit'],
            $data['reduction'],
            $data['date_debut'],
            $data['date_fin'],
            $data['id_prom']
        );
    }

    // Supprimer une promotion
    public function supprimer(array $data): array
    {
        if (empty($data['id_prom'])) {
            return ["error" => "ID de la promotion requis pour suppression."];
        }

        return $this->model->supprimer_prod_prom($data['id_prom']);
    }

    // Afficher toutes les promotions
   public function afficher(int $page = 1): array
    {
        try {
            return $this->model->produits_en_promotion($page);
        } catch (Exception $e) {
            return [
                'error'   => true,
                'message' => 'Erreur lors de la pagination : ' . $e->getMessage()
            ];
        }
    }
}

// class PromotionGatw
// {
//     private $model;

//     public function __construct()
//     {
//         $this->model = new Promotion();
//     }

//     public function ajouter(array $data)
//     {
//         if (!isset($data['id_produit'], $data['reduction'], $data['date_debut'], $data['date_fin'])) {
//             return json_encode(['message' => "Champs requis manquants pour ajouter une promotion."]);
//         }

//         return $this->model->ajouter_promotion($data['id_produit'], $data['reduction'], $data['date_debut'], $data['date_fin']);
//     }
// public function modifier(array $data)
//     {
//         if (!isset($data['id_produit'], $data['reduction'], $data['date_debut'], $data['date_fin'],$data['id_prom'])) {
//             return json_encode(['message' => "Champs requis manquants pour ajouter une promotion."]);
//         }

//         return $this->model->modifier_prod_prom($data['id_produit'], $data['reduction'], $data['date_debut'],$data['date_fin'], $data['id_prom']);
//     }
//     public function supprimer(array $data)
//     {
//         if (!isset($data['id_prom'])) {
//             return json_encode(['message' => "Champs requis manquants pour ajouter une promotion."]);
//         }

//         return $this->model->supprimer_prod_prom($data['id_prom']);
//     }
//     public function afficher()
//     {
//         return $this->model->produits_en_promotion();
//     }
// }
