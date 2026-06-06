<?php
// the gateway is used to create different methodes (query) for requesting the database
class AdminGatw
{

    // intantiation de la classe client
    private $model;
    // private $pdo;
    // Define the constructor if the method execution depends on the database connection
    public function __construct()
    {
        
        $this->model = new Admin();
    }
    // Collection methods
    public function getAll()
    {
        $data = $this->model->allAdmin();
        return $data;
    }
    // Enregistrement d'un Administrateur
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
    // Modification d'un Administrateur
public function update(array $data)
{
    // Vérification des champs requis
    if (!isset($data['id_admin'],$data['nom'], $data['prenom'], $data['email'])) {
        return json_encode(['message' => "Erreur ! Tous les champs sont obligatoires."]);
    }

    // Appel de la méthode du modèle pour ajouter l'Administrateur
    $stmt = $this->model->modifier_admin(
        $data['id_admin'],
        $data['nom'],
        $data['prenom'],
        $data['email']
    );

    return $stmt;
}
    // suppression d'un Administrateur
public function delete(array $data)
{
    // Vérification des champs requis
    if (!isset($data['id_admin'])) {
        return json_encode(['message' => "Erreur ! Tous les champs sont obligatoires."]);
    }
    // Appel de la méthode du modèle pour ajouter l'Administrateur
    $stmt = $this->model->supprimer_admin(
        $data['id_admin'],
      
    );

    return $stmt;
}
  public function login(array $data)
{
    if (!isset($data['email'], $data['psw'])) {
        return json_encode(['message' => "Email et mot de passe requis."]);
    }

    return $this->model->connexion_admin($data['email'], $data['psw']);
}

}