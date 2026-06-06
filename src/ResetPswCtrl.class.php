<?php

class ResetPswCtrl

{

    private $gateway;
    // constructor definition
    public function __construct(UtilisateursGatw $gateway)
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
    
                case "POST":
                    // this data containe the input getting like an associative array
                    $data = (array) json_decode(file_get_contents("php://input"), true);
                    $errors = $this->getValidationError($data);
    
                    if (!empty($errors)) {
                        http_response_code(422);
                        echo json_encode(["errors" => $errors]);
                        break;
                    }
                    $this->gateway->resetPassword($data);
                    http_response_code(200);
                    echo json_encode([
                        'message' => "Réunitialisation reussie!"
                    ]);
                    break;

             
            default:
                http_response_code(405);
                header("Allow: GET, POST");
        }
    }


    // This function is responsible for collecttion ressource
    private function processCollectionRequest(string $method): void
    {
    }

    // verify existence of entries values
    private function getValidationError(array $data, bool $is_new = true): array
    {
        $errors = [];
        if ($is_new && empty($data['phone'])) {
            $errors[] = "Aucun champ ne doit rester vide";
        }
        return $errors;
    }

}
