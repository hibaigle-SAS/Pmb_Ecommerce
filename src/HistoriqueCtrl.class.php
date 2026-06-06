<?php

class HistoriqueCtrl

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
                $dataa = $this->gateway->hist_compte();
                if (!empty($dataa)) {
                    http_response_code(200);
                    echo $dataa;
                } else {
                    http_response_code(400);
                    echo json_encode(["message" => "Aucune information ne correspond à votre demande"]);
                    return;
                }
                break;


             
            default:
                http_response_code(405);
                header("Allow: GET");
        }
    }


    // This function is responsible for collecttion ressource
    private function processCollectionRequest(string $method): void
    {
    }


}
