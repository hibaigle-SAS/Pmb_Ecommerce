<?php
class PolitiqueGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Politique();
    }

    public function ajouter(array $data)
    {
        if (!isset($data['titre'], $data['contenu'])) {
            return json_encode(['message' => "Champs requis manquants pour ajouter."]);
        }

        return $this->model->ajouter($data['titre'], $data['contenu']);
    }

    public function modifier(array $data)
    {
        if (!isset($data['id'], $data['titre'], $data['contenu'])) {
            return json_encode(['message' => "Champs requis manquants pour modifier."]);
        }

        return $this->model->modifier($data['id'], $data['titre'], $data['contenu']);
    }

    public function supprimer(array $data)
    {
        if (!isset($data['id'])) {
            return json_encode(['message' => "ID requis pour suppression."]);
        }

        return $this->model->supprimer($data['id']);
    }

    public function afficher()
    {
        return $this->model->liste();
    }
}
