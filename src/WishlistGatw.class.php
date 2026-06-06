<?php
class WishlistGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Wishlist();
    }

    public function ajouter(array $data)
    {
        if (!isset($data['id_user'], $data['id_produit'])) {
            return json_encode(['message' => "Champs manquants pour ajout à la wishlist."]);
        }

        return $this->model->ajouter_wishist($data['id_user'], $data['id_produit']);
    }

    public function supprimer(array $data)
    {
        if (!isset($data['id_user'], $data['id_produit'])) {
            return json_encode(['message' => "Champs manquants pour suppression de la wishlist."]);
        }

        return $this->model->supprimer_wishlist($data['id_user'], $data['id_produit']);
    }
 public function modifier(array $data)
    {
        if (!isset($data['id_wish'],$data['id_user'], $data['id_produit'])) {
            return json_encode(['message' => "Champs manquants pour modification de la wishlist."]);
        }

        return $this->model->modifier_wishlist($data['id_wish'],$data['id_user'], $data['id_produit']);
    }
    public function afficher(array $data)
    {
        if (!isset($data['id_user'])) {
            return json_encode(['message' => "ID utilisateur requis pour voir la wishlist."]);
        }

        return $this->model->afficher($data['id_user']);
    }
}
