<?php
class CommandeGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Commande();
    }

  public function getAll()
    {
        $data = $this->model->toutes_cmd();
        return $data;
    }
      public function get_attente_livraison()
    {
        $data = $this->model->cmd_attente_livraison();
        return $data;
    }
      public function get_livree()
    {
        $data = $this->model->cmd_livrees();
        return $data;
    }
      public function get_livreur_assigne()
    {
        $data = $this->model->livreur_assigne();
        return $data;
    }
    // Créer une commande avec vérification des produits et utilisateur
    public function create(array $data)
    {
        if (!isset($data['id_user'], $data['panier'])) {
            return json_encode(['message' => "Champs requis : id_user et panier"]);
        }

        $id_user = $data['id_user'];
        $panier = $data['panier'];
        //$total = $data['total'] ?? 0; // peut être ignoré ou utilisé pour comparaison

        // Appel de la méthode du modèle
        return $this->model->creer_commande($id_user, $panier);
    }


    public function historique(array $data)
    {
        if (!isset($data['id_user'])) {
            return json_encode(['message' => "ID utilisateur requis pour l'historique."]);
        }

        return $this->model->historique_commandes($data['id_user']);
    }

    
    public function valider(array $new)
     {
         $sql = $this->model->valider_cmd($new['id_cmd']);
         return $sql;
     }
   
       // valider la livraison par l'administrateur
       public function valider_liv(array $new)
       {
           $sql = $this->model->valider_livraison($new['id_liv'],$new['id_cmd']);
           return $sql;
       }
        public function attente()
    {
        $data = $this->model->cmd_attente();
        return $data;
    }
    public function affecter_liv(array $new): array
{
    // Vérifier que les clés nécessaires existent dans le tableau
    if (!isset($new['id_liv']) || !isset($new['id_cmd'])) {
        return [
            'success' => false,
            'error'   => "Les paramètres 'id_liv' et 'id_cmd' sont requis."
        ];
    }

    // Nettoyage des entrées
    $id_liv = htmlspecialchars(trim($new['id_liv']));
    $id_cmd = htmlspecialchars(trim($new['id_cmd']));

    // Appel du modèle
    $result = $this->model->affecter_livreur($id_liv, $id_cmd);

    // Retourner directement la réponse du modèle (succès ou erreur)
    return $result;
}

}
