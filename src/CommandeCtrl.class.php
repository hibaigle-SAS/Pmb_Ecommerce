<?php
class CommandeCtrl
{
    private $gateway;

    public function __construct(CommandeGatw $gateway)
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
           case "POST": // creer commande
                $result = $this->gateway->create($data);
                http_response_code(isset($result["error"]) ? 422 : 201);
                echo json_encode($result);
                break;

            case "PATCH": // changerStatut
                $result = $this->gateway->valider($data);
                http_response_code(isset($result["error"]) ? 422 : 200);
                echo json_encode($result);
                break;


                case "GET": // historique commande
                $result = $this->gateway->historique($data);
                http_response_code(200);
                echo json_encode($result);
                break;


            default:
                http_response_code(405);
                header("Allow: GET, POST, PATCH");
                echo json_encode(['error' => true, 'message' => 'Méthode non autorisée'], JSON_UNESCAPED_UNICODE);
                break;
        }
    }

    private function processCollectionRequest(string $method): void
    {
        echo json_encode(['error' => true, 'message' => 'Méthode non supportée'], JSON_UNESCAPED_UNICODE);
    }

    private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id_user']) || empty($data['panier'])) {
            $errors[] = "Champs requis manquants";
        }
        return $errors;
    }

    private function getValidationRech(array $data, bool $is_new = true): array
    {
        $errors = [];
        if ($is_new && empty($data['id_user'])) {
            $errors[] = "Aucun champ ne doit rester vide";
        }
        return $errors;
    }
}
