<?php

// =====================
// CORS (TOUTES ORIGINES)
// =====================
// On récupère l'origine de la requête si elle existe
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
    header("Access-Control-Allow-Credentials: true");
} else {
    header("Access-Control-Allow-Origin: *");
}

header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Gestion du preflight (requête préliminaire du navigateur)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// =====================
// CLASSE CONTROLLER
// =====================

class LoginCtrl
{
    private $gateway;

    public function __construct(UtilisateursGatw $gateway)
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
            case "POST":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }

                // Délégation de la logique de connexion
                $result = $this->gateway->login($data);

                if ($result['success']) {
                    http_response_code(200);

                    if (!empty($result['user']['roles'])) {
                        $roleMessage = match ($result['role'] ?? '') {
                            'client'  => "Connexion client réussie !",
                            'livreur' => "Connexion livreur réussie !",
                            default   => "Connexion réussie !"
                        };
                    } else {
                        $roleMessage = "Aucun rôle attribué à cet utilisateur";
                    }

                    echo json_encode([
                        'message' => $roleMessage,
                        'user'    => $result['user'],
                        'token'   => $result['token'] ?? null
                    ]);
                } else {
                    http_response_code(401);
                    echo json_encode([
                        'message' => $result['error']
                    ]);
                }
                break;

            default:
                http_response_code(405);
                header("Allow: POST");
        }
    }

    private function processCollectionRequest(string $method): void
    {
        // Pas de logique collection pour le moment
    }

    private function getValidationError(array $data, bool $is_new = true): array
    {
        $errors = [];
        if ($is_new && (empty($data['email']) || empty($data['psw']))) {
            $errors[] = "Aucun champ ne doit rester vide";
        }
        return $errors;
    }
}