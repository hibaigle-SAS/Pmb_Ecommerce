<?php

class AdminCtrl

{

    private $gateway;
    // constructor definition
    public function __construct(AdminGatw $gateway)
    {
        $this->gateway = $gateway;
    }
    // the question mark means that id can be null
    public function processRequest(string $method, ?string $id): void
    {
        // var_dump($method, $id);
        if ($id) {
            // We refresh the single ressource
            $this->processRessourceRequest($method, $id);
        } else {
            // We refresh the collection ressource
            $this->processCollectionRequest($method);
        }
    }

    private function processRessourceRequest(string $method, string $id): void
    {
        switch ($method) {
            case "GET":
                // here we return the gateway array
                // appel de la fonction de la recuperation de l'ensemble des donnees
                $dataa = $this->gateway->getAll();
                if (!empty($dataa)) {
                    http_response_code(200);
                    echo $dataa;
                } else {
                    http_response_code(400);
                    echo json_encode(["message" => "Aucune information ne correspond à votre demande"]);
                    return;
                }
                break;
    

              case "POST":
    $data = (array) json_decode(file_get_contents("php://input"), true);

    // Validation côté contrôleur (champs manquants ou invalides)
    $errors = $this->getValidationError($data);
    if (!empty($errors)) {
        http_response_code(422); // Unprocessable Entity
        echo json_encode(["errors" => $errors]);
        break;
    }

    // Création du compte via le gateway
    $result = $this->gateway->create($data);

    if ($result !== null) {
        if ($result['status'] === 200) {
            http_response_code(201); // Created
            echo json_encode(['message' => $result['message']]);
        } else {
            http_response_code($result['status']);
            echo json_encode(['message' => $result['message']]);
        }
    } else {
        http_response_code(500);
        echo json_encode(['message' => "Une erreur serveur est survenue"]);
    }
    break;

                   case "PATCH":
                $data = (array) json_decode(file_get_contents("php://input"), true);

    // Validation côté contrôleur (champs manquants ou invalides)
    $errors = $this->getValidationError($data);
    if (!empty($errors)) {
        http_response_code(422); // Unprocessable Entity
        echo json_encode(["errors" => $errors]);
        break;
    }

    // Création du compte via le gateway
    $result = $this->gateway->update($data);

    if ($result !== null) {
        if ($result['status'] === 200) {
            http_response_code(201); // Created
            echo json_encode(['message' => $result['message']]);
        } else {
            http_response_code($result['status']);
            echo json_encode(['message' => $result['message']]);
        }
    } else {
        http_response_code(500);
        echo json_encode(['message' => "Une erreur serveur est survenue"]);
    }
                    break;
             case "DELETE":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }

                echo $this->gateway->delete($data);
                break;
            default:
                http_response_code(405);
                header("Allow: GET, POST,PATCH,DELETE");
        }
    }


    // This function is responsible for collecttion ressource
    private function processCollectionRequest(string $method): void
    {
    }

    // verify existence of entries values

       private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['nom']) || empty($data['prenom']) || 
        empty($data['email']) || empty($data['psw'])) {
            $errors[] = "Champs manquants pour ajout.";
        }
        return $errors;
    }
    private function getValidationRech(array $data, bool $is_new = true): array
    {
        $errors = [];
        if ($is_new && empty($data['id_admin'])) {
            $errors[] = "Aucun champ ne doit rester vide";
        }
        return $errors;
    }
}
