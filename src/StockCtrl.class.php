<?php
class StockCtrl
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

        switch ($method) {
            case "POST":
                //$errors = $this->getValidationError($data);
                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }
                echo $this->gateway->ajouter($data);
                break;


               $data = (array) json_decode(file_get_contents("php://input"), true);

                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }
                echo $this->gateway->afficher($data);
              
                break;
                 break;
                case "GET": // Afficher toutes les promotions
                $result = $this->gateway->afficher();
                http_response_code(200);
                echo json_encode($result);
                break;
                case "PATCH":
                    // this data containe the input getting like an associative array
                    $data = (array) json_decode(file_get_contents("php://input"), true);
                    $errors = $this->getValidationError($data);
    
                    if (!empty($errors)) {
                        http_response_code(422);
                        echo json_encode(["errors" => $errors]);
                        break;
                    }
                    $this->gateway->modifier($data);
                    http_response_code(201);
                    echo json_encode([
                        'message' => "Stock modifié",
                    ]);
                    break;
                     case "DELETE":
                    // this data containe the input getting like an associative array
                    $data = (array) json_decode(file_get_contents("php://input"), true);
                    $errors = $this->getValidationError($data);
    
                    if (!empty($errors)) {
                        http_response_code(422);
                        echo json_encode(["errors" => $errors]);
                        break;
                    }
                    $this->gateway->supprimer($data);
                    http_response_code(201);
                    echo json_encode([
                        'message' => "Produit en promtion supprimé",
                    ]);
                    break;
            default:
                http_response_code(405);
        }
    }

    private function processCollectionRequest(string $method): void
    {
        http_response_code(405);
    }

    private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id_stock']) || empty($data['id_agence']) || empty($data['id_produit']) || empty($data['quantite'])) {
            $errors[] = "Champs manquants pour ajout.";
        }
        return $errors;
    }

}
