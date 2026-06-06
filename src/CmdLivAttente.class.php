<?php

class CmdLivAttente{

    private $gateway;
    // constructor definition
    public function __construct(CommandeGatw $gateway) {
        $this->gateway = $gateway;
    }
    // the question mark means that id can be null
    public function processRequest(string $method, ?string $id):void{
        // var_dump($method, $id);
        if($id){
            // We refresh the single ressource
            $this->processRessourceRequest($method, $id);
        }else{
            // We refresh the collection ressource
            $this->processCollectionRequest($method);
        }
    }

    private function processRessourceRequest(string $method, string $id):void{
        switch($method){                 
            // Autres fois parmi les methodes de collection            
            case "GET":
                // here we return the gateway array
                // appel de la fonction de la recuperation de l'ensemble des donnees
                $dataa = $this->gateway->get_attente_livraison();
                if(!empty($dataa)){
                    echo $dataa;
                }else{
                    http_response_code(422);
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
    private function processCollectionRequest(string $method):void{}

   
}