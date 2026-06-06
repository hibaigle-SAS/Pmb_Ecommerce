<?php
class AgenceGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Agence();
    }

    public function ajouter(array $data)
    {
        if (!isset($data['nom'])) {
            return json_encode(['message' => "Champs manquants pour ajout."]);
        }

        return $this->model->ajouter_agence($data['nom']);
    }

    public function supprimer(array $data)
    {
        if (!isset($data['id_agence'])) {
            return json_encode(['message' => "Champs manquants pour suppression."]);
        }

        return $this->model->supprimer_agence($data['id_agence']);
    }
 public function modifier(array $data)
    {
        if (!isset($data['id_agence'],$data['nom'])) {
            return json_encode(['message' => "Champs manquants pour modificaton."]);
        }

        return $this->model->modifier_agence($data['id_agence'],$data['nom']);
    }

    
    public function afficher()
    {

        return $this->model->afficher_agence();
    }
}
