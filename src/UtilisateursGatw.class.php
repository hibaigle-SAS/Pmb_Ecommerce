<?php
// the gateway is used to create different methodes (query) for requesting the database
class UtilisateursGatw
{

    // intantiation de la classe client
    private $model;
    // private $pdo;
    // Define the constructor if the method execution depends on the database connection
    public function __construct()
    {
        // $db = new Connection_func();
        // $this->pdo = $db->con();
        // instation de la classe categorie geree par l'qdministrateur
        $this->model = new Utilisateurs();
    }
    // Collection methods
    public function getAll()
    {
        $data = $this->model->allUser();
        return $data;
    }
    public function hist_compte()
    {
        $data = $this->model->historique();
        return $data;
    }
    // Enregistrement d'un utilisateur
public function create(array $data)
{
    // Vérification des champs requis
    if (!isset($data['nom'], $data['prenom'], $data['email'], $data['phone'],$data['psw'])) {
        return json_encode(['message' => "Erreur ! Tous les champs sont obligatoires."]);
    }

    // Appel de la méthode du modèle pour ajouter l'utilisateur
    $stmt = $this->model->creation_compte(
        $data['nom'],
        $data['prenom'],
        $data['email'],
        $data['phone'],
        $data['psw'],
    );

    return $stmt;
}
  public function login(array $data)
{
    if (!isset($data['email'], $data['psw'])) {
        return json_encode(['message' => "Email et mot de passe requis."]);
    }

    return $this->model->connexion_utilisateur($data['email'], $data['psw']);
}

public function resetPassword(array $data)
{
    if (!isset($data['email'], $data['new_psw'])) {
        return json_encode(['message' => "Email et nouveau mot de passe requis."]);
    }

    return $this->model->reinitialisation_mot_de_passe($data['email'], $data['new_psw']);
}
 
public function getProfile(array $data)
{
    if (!isset($data['id'])) {
        return json_encode(['message' => "ID utilisateur requis."]);
    }

    return $this->model->afficher_profil($data['id']);
}

public function updateProfile(array $data)
{
    if (!isset($data['id'], $data['nom'], $data['prenom'], $data['email'], $data['phone'])) {
        return json_encode(['message' => "Tous les champs sont requis pour la modification."]);
    }

    return $this->model->modifier_profil(
        $data['id'],
        $data['nom'],
        $data['prenom'],
        $data['email'],
        $data['phone']
    );
}


public function changePassword(array $data): array
{
    if (empty($data['id']) || empty($data['ancien_psw']) || empty($data['nouveau_psw'])) {
        return [
            'success' => false,
            'message' => "Tous les champs sont requis pour changer le mot de passe."
        ];
    }

    try {
        $result = $this->model->changement_mot_de_passe(
            $data['id'],
            $data['ancien_psw'],
            $data['nouveau_psw']
        );

        if (is_array($result)) {
            return $result;
        }

        return [
            'success' => false,
            'message' => "Erreur inattendue lors du changement du mot de passe."
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => "Erreur interne : " . $e->getMessage()
        ];
    }
}

}
