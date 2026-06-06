<?php
class PolitiqueCtrl
{
    private $gateway;

    public function __construct(PolitiqueGatw $gateway)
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
                $errors = $this->getValidationError($data);
                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }
                echo $this->gateway->ajouter($data);
                break;

            case "PATCH":
                $errors = $this->getValidationError($data, true);
                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }
                echo $this->gateway->modifier($data);
                break;

            case "DELETE":
                if (empty($data['id'])) {
                    echo json_encode(["errors" => ["ID requis pour suppression."]]);
                    break;
                }
                echo $this->gateway->supprimer($data);
                break;
                    case "GET":
                $dataa = $this->gateway->afficher();
               if (!empty($errors)) {
                    http_response_code(200);
                    echo json_encode(["errors" => $errors]);
                    echo $dataa;
               }
                break;
            default:
                http_response_code(405);
        }
    }

    private function processCollectionRequest(string $method): void
    {
         
    }

    private function getValidationError(array $data, $requireId = false): array
    {
        $errors = [];
        if ($requireId && empty($data['id'])) {
            $errors[] = "ID requis.";
        }
        if (empty($data['titre']) || empty($data['contenu'])) {
            $errors[] = "Titre et contenu requis.";
        }
        return $errors;
    }
}
