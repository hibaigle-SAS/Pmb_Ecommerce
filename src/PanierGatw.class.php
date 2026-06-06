<?php
class PanierGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Panier();
    }

    public function ajouter(array $data)
    {
        if (!isset($data['id_user'], $data['id_produit'], $data['quantite'])) {
            return json_encode(['message' => "Champs manquants pour ajouter au panier."]);
        }

        return $this->model->ajouter_panier($data['id_user'], $data['id_produit'], $data['quantite']);
    }

    public function supprimer(array $data)
    {
        if (!isset($data['id_user'], $data['id_produit'])) {
            return json_encode(['message' => "ID utilisateur et produit requis pour suppression."]);
        }

        return $this->model->supprimer_du_panier($data['id_user'], $data['id_produit']);
    }

    public function afficher(array $data)
    {
        if (!isset($data['id_user'])) {
            return json_encode(['message' => "ID utilisateur requis pour afficher le panier."]);
        }

        return $this->model->afficher_panier($data['id_user']);
    }

    public function total(array $data)
    {
        if (!isset($data['id_user'])) {
            return json_encode(['message' => "ID utilisateur requis pour le total."]);
        }

        return $this->model->total_panier($data['id_user']);
    }
}
