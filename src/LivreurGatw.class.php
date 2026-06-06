<?php
// Gateway pour gérer les requêtes liées aux livreurs
class LivreurGatw
{
    // Instanciation de la classe Livreur
    private $model;

    public function __construct()
    {
        $this->model = new Livreur();
    }

    // Récupérer tous les livreurs
    public function getAll()
    {
        $data = $this->model->allLivreurs();
        return $data;
    }
    public function get_livraison(array $data)
{
    if (!isset($data['id_liv'])) {
        return json_encode(['message' => "ID utilisateur requis."]);
    }

    return $this->model->afficher_livraison($data['id_liv']);
}

public function create(array $data)
{
    // Appel du modèle pour créer le compte
    $result = $this->model->creation_compte(
        $data['nom'] ?? '',
        $data['prenom'] ?? '',
        $data['email'] ?? '',
        $data['psw'] ?? ''
    );

    // Retourner le résultat du modèle directement
    return $result;
}


    // Modification d'un livreur
    public function update(array $data)
    {
        if (!isset($data['id_livreur'], $data['nom'], $data['prenom'], $data['email'])) {
            return json_encode(['message' => "Erreur ! Tous les champs sont obligatoires."]);
        }

        return $this->model->modifier_livreur(
            $data['id_livreur'],
            $data['nom'],
            $data['prenom'],
            $data['email']
        );
    }

    // Suppression d'un livreur
    public function delete(array $data)
    {
        if (!isset($data['id_livreur'])) {
            return json_encode(['message' => "Erreur ! Tous les champs sont obligatoires."]);
        }

        return $this->model->supprimer_livreur($data['id_livreur']);
    }

    // Connexion livreur
    public function login(array $data)
    {
        if (!isset($data['email'], $data['psw'])) {
            return json_encode(['message' => "Email et mot de passe requis."]);
        }

        return $this->model->connexion_livreur($data['email'], $data['psw']);
    }
}
