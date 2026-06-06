<?php
class PaiementCtrl
{
    private $gateway;

    public function __construct(PaiementGatw $gateway)
    {
        $this->gateway = $gateway;
    }

    public function processRequest(string $method, ?string $id): void
    {
        if ($id) {
            $this->processRessourceRequest($method, $id);
        } else {
            $this->processCollectionRequest($method);
        }
    }

    private function processRessourceRequest(string $method, string $id): void
    {
        switch ($method) {
               case "POST":
    $data = (array) json_decode(file_get_contents("php://input"), true);

    // Vérifier les erreurs de validation
    $errors = $this->getValidationError($data);
    if (!empty($errors)) {
        http_response_code(422); // Unprocessable Entity
        echo json_encode(["errors" => $errors]);
        break;
    }

    // Appel du paiement
    $response = json_decode($this->gateway->initier($data), true);

    // Définir le code HTTP selon le status
    if (isset($response['status'])) {
        if ($response['status'] == 200) {
            http_response_code(200); // Succès
        } else {
            http_response_code(400); // Erreur
        }
    } else {
        http_response_code(500); // Erreur serveur si status absent
    }

    echo json_encode($response);
    break;


            default:
                http_response_code(405);
                header("Allow: POST");
        }
    }

    private function processCollectionRequest(string $method): void {}

     private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id_commande']) || empty($data['montant'])) {
            $errors[] = "Champs obligatoires manquants.";
        }
        return $errors;
    }
}
