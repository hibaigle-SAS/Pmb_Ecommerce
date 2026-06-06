<?php
class Token_cGateway{

    private $model;
    // Define the constructor if the method execution depends on the database connection
    public function __construct(){
        // instation de la classe pour suppression de token
        $this->model = new TokenClean();
        
    }
    // authetification de l'utilisateur
    public function create(array $data): string{
        if(!empty($data)){
            $this->model->token_clean($data['user_id']);
        }else{
            echo json_encode([
                'error'=> 'Aucune information produite. Envoyser l\'id du client svp !'
            ]);
        }
        return 'Sawa';
    }
}