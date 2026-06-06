<?php
class PagesPubliquesGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new PagesPubliques();
    }

    public function afficher(array $data)
    {
        if (!isset($data['slug'])) {
            return json_encode(['message' => "Slug requis pour afficher la page."]);
        }

        return $this->model->get_page($data['slug']);
    }

    public function afficher_toutes()
    {
        return $this->model->liste_pages();
    }
}
