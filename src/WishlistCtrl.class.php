<?php
class WishlistCtrl
{
    private $gateway;

    public function __construct(WishlistGatw $gateway)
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
         case "GET": //wishlist
                $result = $this->gateway->afficher($data);
                http_response_code(200);
                echo json_encode($result);
                break;

            case "POST": // ajouter
                $result = $this->gateway->ajouter($data);
                http_response_code(isset($result["error"]) ? 422 : 201);
                echo json_encode($result);
                break;


        case "DELETE": // Supprimer 
                $result = $this->gateway->supprimer($data);
                http_response_code(isset($result["error"]) ? 422 : 200);
                echo json_encode($result);
                break;;

           case "PATCH": // modification
                $result = $this->gateway->modifier($data);
                http_response_code(isset($result["error"]) ? 422 : 201);
                echo json_encode($result);
                break;
            default:
                http_response_code(405);
        }
    }

    private function processCollectionRequest(string $method): void {}

      private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id_wish'])|| empty($data['id_user']) || empty($data['id_produit'])) {
            $errors[] = "Champs obligatoires manquants.";
        }
        return $errors;
    }
       private function getValidationRech(array $data): array
    {
        $errors = [];
        if (empty($data['id_user'])) {
            $errors[] = "Champs obligatoires manquants.";
        }
        return $errors;
    }
}
