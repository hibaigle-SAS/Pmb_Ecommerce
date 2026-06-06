<?php
class CategorieCtrl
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
                // this data containe the input getting like an associative array
                $data = (array) json_decode(file_get_contents("php://input"), true);


                if (!empty($errors)) {
                    http_response_code(422);
                    echo json_encode(["errors" => $errors]);
                    break;
                }
                echo $this->gateway->getAll($data);
              
         
            default:
                http_response_code(200);
        }
    }

    private function processCollectionRequest(string $method): void {}


}
