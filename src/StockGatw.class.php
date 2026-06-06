<?php
class StockGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Stock();
    }

    public function ajouter(array $data)
    {
        if (!isset($data['id_agence'], $data['id_produit'], $data['quantite'])) {
            return json_encode(['message' => "Champs requis manquants pour ajout de stock."]);
        }

        return $this->model->ajouter_stock($data['id_agence'], $data['id_produit'], $data['quantite']);
    }

    public function modifier(array $data)
    {
        if (!isset($data['id_stock'],$data['id_agence'], $data['id_produit'],$data['quantite'])) {
            return json_encode(['message' => "Champs requis manquants pour modification de stock."]);
        }

        return $this->model->modifier_stock_par_id($data['id_stock'], $data['id_agence'],$data['id_produit'],$data['quantite']);
    }
public function supprimer(array $data)
    {
        if (!isset($data['id_stock'],$data['id_agence'], $data['id_produit'])) {
            return json_encode(['message' => "Champs requis manquants pour modification de stock."]);
        }

        return $this->model->supprimer_stock($data['id_stock'], $data['id_agence'],$data['id_produit']);
    }
    public function afficher_stock_agence(array $data)
    {
        if (!isset($data['id_agence'])) {
            return json_encode(['message' => "ID agence requis pour afficher le stock."]);
        }

        return $this->model->stock_par_agence($data['id_agence']);
    }

      public function afficher():array
    {
      
        return $this->model->afficher_stock() ?? [];
    }

   
}
