<?php

class ValiderLivCmdCtrl{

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
         
           case "POST":
    $data = (array) json_decode(file_get_contents("php://input"), true);

    $errors = $this->getValidationError($data, false);

    if (!empty($errors)) {
        http_response_code(422);
        echo json_encode(["errors" => $errors]);
        break;
    }

    $result = $this->gateway->valider_liv($data);

    if ($result['success']) {
        http_response_code(200);
        echo json_encode(['message' => $result['message']]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => $result['error']]);
    }
    break;



                default:
                http_response_code(405);
                header("Allow:POST");
        }
    }


    // This function is responsible for collecttion ressource
    private function processCollectionRequest(string $method):void{}

    private function getValidationError(array $data, bool $is_new = true): array
    {
        $errors = [];
        if ($is_new && empty($data['id_cmd']) && empty($data['id_liv'])){
            $errors[] = "Aucun champ ne doit rester vide";
        }

        return $errors;
    }
}