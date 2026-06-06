<?php

class UtilisateursCtrl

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
    // Récupérer les données du client
    $data = (array) json_decode(file_get_contents("php://input"), true);

    // Validation côté contrôleur
    $errors = $this->getValidationError($data);
    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode(["errors" => $errors]);
        break;
    }

    // Appel du modèle pour créer le compte
    $result = $this->gateway->create($data);

    // Vérifier le message renvoyé par le modèle
    if (isset($result['message']) && strpos($result['message'], 'Erreur') === 0) {
        // Si c'est une erreur, renvoyer le code 400 et le message du modèle
        http_response_code(400);
        echo json_encode($result);
    } else {
        // Sinon succès
        http_response_code(200);
        echo json_encode($result);
    }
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
