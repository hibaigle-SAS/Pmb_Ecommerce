<?php
class PagesPubliquesCtrl
{
    private $gateway;

    public function __construct(PagesPubliquesGatw $gateway)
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
        if ($method === "GET") {
            $data = (array) json_decode(file_get_contents("php://input"), true);

            if (empty($data['slug'])) {
                http_response_code(422);
                echo json_encode(["errors" => ["Slug requis."]]);
                return;
            }

            echo $this->gateway->afficher($data);
        } else {
            http_response_code(405);
        }
    }

    private function processCollectionRequest(string $method): void
    {
        if ($method === "GET") {
            echo $this->gateway->afficher_toutes();
        } else {
            http_response_code(405);
        }
    }
}
