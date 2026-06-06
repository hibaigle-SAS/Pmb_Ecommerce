<?php
class AgenceCtrl
{
    private $gateway;

    public function __construct(AgenceGatw $gateway)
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
         case "GET":
                // this data containe the input getting like an associative array
                $data = (array) json_decode(file_get_contents("php://input"), true);

                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }
                echo $this->gateway->afficher($data);
              
                break;

             case "POST":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }

                echo $this->gateway->ajouter($data);
                break;

            case "DELETE":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }

                echo $this->gateway->supprimer($data);
                break;
            case "PATCH":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                $errors = $this->getValidationRech($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }

                echo $this->gateway->modifier($data);
                break;
            default:
                http_response_code(405);
        }
    }

    private function processCollectionRequest(string $method): void {}

      private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['nom'])) {
            $errors[] = "Champs obligatoires manquants.";
        }
        return $errors;
    }
        private function getValidationRech(array $data): array
    {
        $errors = [];
        if (empty($data['id_agence'])||empty($data['nom'])) {
            $errors[] = "Champs obligatoires manquants.";
        }
        return $errors;
    }
}
