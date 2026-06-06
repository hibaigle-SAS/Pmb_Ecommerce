<?php
class PromotionCtrl
{
    private $gateway;

    public function __construct(PromotionGatw $gateway)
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
            case "POST": // Ajouter une promotion
                $result = $this->gateway->ajouter($data);
                http_response_code(isset($result["error"]) ? 422 : 201);
                echo json_encode($result);
                break;

            case "GET": // Afficher toutes les promotions
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $result = $this->gateway->afficher($page);
                http_response_code(200);
                echo json_encode($result);
                break;
//    if ($method === "GET") {
//             $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
//             $result = $this->gateway->pag_prod($page);

//             header("Content-Type: application/json");
//             echo json_encode($result);
//         } else {
//             http_response_code(405);
//             echo json_encode(["error" => "Méthode non autorisée"]);
//         }
            case "PATCH": // Modifier une promotion
                $result = $this->gateway->modifier($data);
                http_response_code(isset($result["error"]) ? 422 : 200);
                echo json_encode($result);
                break;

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
        switch ($method) {
            case "GET":
                $result = $this->gateway->afficher();
                http_response_code(200);
                echo json_encode($result);
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Méthode non autorisée"]);
                break;
        }
    }
}
