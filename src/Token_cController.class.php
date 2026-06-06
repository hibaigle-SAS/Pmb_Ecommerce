<?php
class Token_cController{
    
    private $gateway;
    // constructor definition
    public function __construct(Token_cGateway $gateway) {
        $this->gateway = $gateway;
    }
    // the question mark means that id can be null
    public function processRequest(string $method):void{
            $this->processCollectionRequest($method);
    }
    // This function is responsible for collecttion ressource
    private function processCollectionRequest(string $method):void{
        if($method != "POST"){
            http_response_code(404);
            echo json_encode([
                'message' => "Erreur ! Méthode non-autorisée..."
            ]);
        }else{
            // this data contain the input getting like an associative array
            $data = (array) json_decode(file_get_contents("php://input"), true);
                
            $errors = $this->getValidationError($data);
                
            if(!empty($errors)){
                http_response_code(422);
                echo json_encode(["errors" => $errors]);
            }
            $this->gateway->create($data);   
            http_response_code(201);
        }
    }
    // private function getValidationError(array $data, bool $is_new = true): array
    private function getValidationError($data, $is_new=true): array
    {
        $errors = [];
        if ($is_new && empty($data)){                        
            foreach ($data as $key => $value) {
                if(!isset($key) || !isset($value)){
                    $errors[] = "Aucun champ ne doit rester vide";
                }
            }
        }
        return $errors;
    }
}