<?php
class StockCtrl_r
{
    private $gateway;

    public function __construct(StockGatw $gateway)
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
    $data = (array) json_decode(file_get_contents("php://input"), true);

    switch (strtoupper($method)) {
        case "GET":
            $errors = $this->getValidationError($data);

            if (!empty($errors)) {
                http_response_code(422);
                echo json_encode(["errors" => $errors]);
                break;
            }

            $result = $this->gateway->afficher_stock_agence($data);
            
            if ($result) {
                http_response_code(200);
                echo json_encode($result);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Aucune donnée trouvée"]);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
            break;
    }
}

    private function processCollectionRequest(string $method): void
    {
        http_response_code(405);
    }

    private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id_agence'])) {
            $errors[] = "Champs manquants pour ajout.";
        }
        return $errors;
    }

}
