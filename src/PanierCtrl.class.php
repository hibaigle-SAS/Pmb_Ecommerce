<?php
class PanierCtrl
{
    private $gateway;

    public function __construct(PanierGatw $gateway)
    {
        $this->gateway = $gateway;
    }

    public function processRequest(string $method, ?string $id): void
    {
        header("Content-Type: application/json; charset=UTF-8");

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
            case "POST": // Ajouter une promotion
                $result = $this->gateway->ajouter($data);
                http_response_code(isset($result["error"]) ? 422 : 201);
                echo json_encode($result);
                break;

            case "GET": // Afficher toutes les promotions
                $result = $this->gateway->afficher($data);
                http_response_code(200);
                echo json_encode($result);
                break;

            // case "PATCH": // Modifier une promotion
            //     $result = $this->gateway->modifier($data);
            //     http_response_code(isset($result["error"]) ? 422 : 200);
            //     echo json_encode($result);
            //     break;

            case "DELETE": // Supprimer une promotion
                $result = $this->gateway->supprimer($data);
                http_response_code(isset($result["error"]) ? 422 : 200);
                echo json_encode($result);
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Méthode non autorisée"]);
                break;
        }
    }
    private function processCollectionRequest(string $method): void
    {
        if ($method === "GET") {
            echo json_encode(["message" => "Veuillez spécifier un utilisateur pour voir son panier."]);
        } else {
            http_response_code(405);
            header("Allow: GET");
        }
    }

    private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id_user'])) {
            $errors[] = "ID utilisateur manquant.";
        }
        if (empty($data['id_produit'])) {
            $errors[] = "ID produit manquant.";
        }
        return $errors;
    }
}
