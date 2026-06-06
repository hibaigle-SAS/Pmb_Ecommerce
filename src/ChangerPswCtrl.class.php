<?php

class ChangerPswCtrl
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
            $this->sendResponse(405, "Méthode non autorisée sur la collection");
        }
    }

    private function processRessourceRequest(string $method, string $id): void
    {
        if ($method !== "POST") {
            $this->sendResponse(405, "Méthode non autorisée. Utilisez POST pour changer le mot de passe.");
            return;
        }

        $data = (array) json_decode(file_get_contents("php://input"), true);

        // Validation
        $errors = $this->getValidationError($data);
        if (!empty($errors)) {
            $this->sendResponse(422, implode(", ", $errors));
            return;
        }

        // Appel au gateway
        $result = $this->gateway->changePassword($data);

        // Retour d’un seul message clair
        if (is_array($result) && isset($result['message'])) {
            $code = (!empty($result['success']) && $result['success'] === true) ? 200 : 400;
            $this->sendResponse($code, $result['message']);
        } else {
            $this->sendResponse(500, "Erreur inattendue lors du changement du mot de passe.");
        }
    }

    private function getValidationError(array $data): array
    {
        $errors = [];
        if (empty($data['id']) || empty($data['ancien_psw']) || empty($data['nouveau_psw'])) {
            $errors[] = "Tous les champs sont obligatoires";
        } elseif (strlen($data['nouveau_psw']) < 8) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 8 caractères";
        }
        return $errors;
    }

    private function sendResponse(int $code, string $message): void
    {
        http_response_code($code);
        echo json_encode(["message" => $message]);
    }
}
