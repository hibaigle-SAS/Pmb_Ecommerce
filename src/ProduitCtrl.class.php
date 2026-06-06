<?php
class ProduitCtrl
{
    private $gateway;

    public function __construct(ProduitGatw $gateway)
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
                $data = $this->gateway->afficher_tous(); 

                if ($data) {
                    http_response_code(200);
                    echo json_encode($data);
                } else {
                    http_response_code(404);
                    echo json_encode(["error" => "Aucune donnée trouvée"]);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Méthode non autorisée"]);
                break;
        }
    }

    // Fonction pour gérer la collection
    private function processCollectionRequest(string $method): void
    {
        switch ($method) {
            case "GET":
                $data = $this->gateway->afficher_tous();
                http_response_code(200);
                echo json_encode($data);
                break;

            default:
                http_response_code(405);
                echo json_encode(["error" => "Méthode non autorisée"]);
                break;
        }
    }
}
