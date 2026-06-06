<?php

class LivreurCtrl
{
    private $gateway;

    public function __construct(LivreurGatw $gateway)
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
                $data = $this->gateway->getAll();
                if (!empty($data)) {
                    http_response_code(200);
                    echo $data;
                } else {
                    http_response_code(400);
                    echo json_encode(["message" => "Aucune information ne correspond à votre demande"]);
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

    private function processCollectionRequest(string $method): void
    {
        // Ici tu peux gérer les requêtes sur la collection sans ID si nécessaire
    }

    // Validation ajout
    private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['nom']) || empty($data['prenom']) || empty($data['email']) || empty($data['psw'])) {
            $errors[] = "Champs manquants pour ajout.";
        }
        return $errors;
    }

    // Validation modification
    private function getValidationUpdateError(array $data): array
    {
        $errors = [];
        if (empty($data['id_livreur']) || empty($data['nom']) || empty($data['prenom']) || empty($data['email'])) {
            $errors[] = "Tous les champs sont requis pour la modification.";
        }
        return $errors;
    }

    // Validation suppression
    private function getValidationDeleteError(array $data): array
    {
        $errors = [];
        if (empty($data['id_livreur'])) {
            $errors[] = "ID du livreur requis pour la suppression.";
        }
        return $errors;
    }
}
