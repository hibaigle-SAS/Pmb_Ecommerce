<?php
class PaginationCtrl
{
    private $gateway;

    public function __construct(ProduitGatw $gateway)
    {
        $this->gateway = $gateway;
    }

    public function processRequest(string $method): void
    {
        if ($method === "GET") {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $result = $this->gateway->pag_prod($page);

            header("Content-Type: application/json");
            echo json_encode($result);
        } else {
            http_response_code(405);
            echo json_encode(["error" => "Méthode non autorisée"]);
        }
    }
}
