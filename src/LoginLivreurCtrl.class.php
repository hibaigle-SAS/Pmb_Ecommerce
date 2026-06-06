<?php

class LoginLivreurCtrl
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
            case "POST":
                $data = (array) json_decode(file_get_contents("php://input"), true);
                $errors = $this->getValidationError($data);

                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }

                // Délégation au gateway pour la connexion
                $result = $this->gateway->login($data);

                if (isset($result['success']) && $result['success'] === true) {
                    http_response_code(200);
                    echo json_encode([
                        'message' => "Connexion livreur réussie !",
                        'user'    => $result['user'],
                        'token'   => $result['token']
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
        // Pas de logique pour la collection pour le moment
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
