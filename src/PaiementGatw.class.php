<?php
class PaiementGatw
{
    private $model;

    public function __construct()
    {
        $this->model = new Paiement();
    }

    // public function initier(array $data)
    // {
    //     if (!isset($data['id_commande'], $data['montant'])) {
    //         return json_encode(['message' => "ID commande et montant requis."]);
    //     }

    //     $methode = $data['methode'] ?? 'placeholder';

    //     return $this->model->initier_paiement($data['id_commande'], $data['montant'], $methode);
    // }

public function initier(array $data)
{
    // Vérifier la présence des champs requis
    if (empty($data['id_commande']) || empty($data['montant']) || empty($data['telephone'])) {
        return json_encode([
            'code' => 0,
            'message' => "Les champs 'id_commande', 'montant' et 'telephone' sont requis."
        ]);
    }

    // Définir la méthode de paiement (par défaut MaishaPay)
    $methode = $data['methode'] ?? 'maishapay';

    // Définir les autres champs si disponibles
    $nom_user = $data['nom_user'] ?? 'Client';
    $type_chanel = $data['type_chanel'] ?? 'default';
    $provider_transc = $data['provider_transc'] ?? 'default';
    $walletID = $data['walletID'] ?? '';

    // Appel du modèle pour initier le paiement
    return $this->model->save_commande_trasanct(
        $data['id_commande'],
        $data['montant'],
        $data['telephone'],
        $nom_user,
        $type_chanel,
        $provider_transc,
        $walletID
    );
}


}
