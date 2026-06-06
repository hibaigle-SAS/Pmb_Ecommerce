<?php

class Paiement extends Config
{
    protected $res = null;

    // ================================================================= VARIABLES PROPOSEES PAR MAISHAPAY
    protected $publicApiKey = 'MP-LIVEPK-Y5wCrgMPOyF$$ZRFoy8gDe5Oo25d5q1M6w0ST08St$$DDFmQ.yODMsS22QtNjIR7gk$Uy$a/5Gjb.0BkRIrL92tGtV0zSwHOJrl1E3yRmWJzeeBvb8bIuSH1';
    protected $secretApiKey = 'MP-LIVEPK-xvh17vYioKbb$UEthq$ZjgUgjLH$7f/cbazNNGVy559g2uPRbr1sO$Jnt0f$455qlyw0Jp26fiyUd182$.8Z2Ds1ubibT0ECC8Fc0xifjdwaH4f4Ap/Piz3o';
    protected $endpointAPI = 'https://marchand.maishapay.online/api/payment/rest/vers1.0/merchant';

    // ================================================================= TRANSACTIONS
    public function all_transact()
    {
        $sql = $this->con()->query('SELECT * FROM paiement p LEFT JOIN abonnement a ON a.id_ab = p.id_ab LEFT JOIN commande c ON c.id_cmd= p.id_cmd 
        LEFT JOIN maintenances m ON m.id_mt = p.id_mt');
        $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
        if(empty($data)){
            echo json_encode(['message' => 'Aucune information disponible']);
        }else{
            return json_encode($data);
        }
    }

    public function all_transact_id($id)
    {
        if (!empty($id)) {
            $sql = $this->con()->prepare('SELECT * FROM paiement p INNER JOIN abonnement a ON a.id_ab = p.id_ab LEFT JOIN produit pr ON pr.id_p = p.id_p 
            LEFT JOIN maintenances m ON m.id_mt = p.id_mt WHERE montant = ?');
            $sql->execute(array($id));
            $data = $sql->fetchAll(PDO::FETCH_ASSOC);
            if (empty($data)) {
                echo json_encode(['message' => 'Aucune information ne correspond à votre recherche !']);
            } else {
                return json_encode($data);
            }
        } else {
            echo json_encode(['message' => 'Erreur ! Aucun champ ne doit rester vide !']);
        }
    }

    // ================================================================= TRANSACTION POUR LA COMMANDE DES PRODUITS
    public function save_commande_trasanct($longitude, $latitute, $id_cmd, $id_user, $nom_user, $phone_user, $email_user, $type_chanel, $provider_transc, $walletID)
    {
        $res = '';
        $longitude = trim($longitude);
        $latitute = trim($latitute);
        $id_cmd = trim($id_cmd);
        $id_user = trim($id_user);
        $nom_user = trim($nom_user);
        $phone_user = trim($phone_user);
        $email_user = trim($email_user);
        $type_chanel = trim($type_chanel);
        $provider_transc = trim($provider_transc);  
        $walletID = trim($walletID);                

        $transactionReference = "Ref".substr($nom_user, -2).'/'.rand().'@'.substr($walletID, -2);

        $sql = $this->con()->prepare('SELECT * FROM commande c INNER JOIN produit p ON p.id_p = c.id_p INNER JOIN devise d ON d.id_dev = p.id_dev WHERE c.status = 0 AND c.id_cmd = ?');
        $sql->execute(array($id_cmd));
        $exist = $sql->rowCount();

        $sqc = $this->con()->prepare('SELECT * FROM client WHERE id_c=? OR email=? OR phone=?');
        $sqc->execute(array($id_user, $id_user, $id_user));
        $exc = $sqc->rowCount();

        if ($exist == 1 && $exc == 1) {
            $data = $sql->fetch();
            $d_client = $sqc->fetch();

            if (isset($transactionReference)) {
                $sqp = $this->con()->prepare('SELECT * FROM paiement WHERE id_cmd=?');
                $sqp->execute(array($id_cmd));
                $exp = $sqp->rowCount();

                if ($exp < 1) {
                    $datas = json_encode([
                        "gatewayMode"=> 1,
                        "publicApiKey" => $this->publicApiKey,
                        "secretApiKey" => $this->secretApiKey,
                        "transactionReference"=> $transactionReference,
                        "amount"=> $data['prix'],
                        "currency" => $data['designation'],
                        "customerFullName" => $nom_user,
                        "customerPhoneNumber" => $phone_user,
                        "customerEmailAddress" => $email_user,
                        "chanel" => $type_chanel,
                        "provider" => $provider_transc,
                        "walletID" => $walletID
                    ]);

                    $ch = curl_init($this->endpointAPI);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                        'Content-Type: application/json',
                        'Content-Length: ' . strlen($datas)
                    ));
                    $response = curl_exec($ch);
                    if (curl_errno($ch)) {
                        throw new Exception(curl_error($ch));
                    }
                    curl_close($ch);
                    $obj = json_decode($response, true);

                    if (!isset($obj) || is_null($obj)) {
                        $this->res = json_encode(["message" => "Erreur système ! Veuillez réessayer plus tard..."]);
                    } else if (isset($obj["status"]) && $obj["status"] == 200) {
                        $sql1 = $this->con()->prepare('INSERT INTO paiement(id_cmd,id_user,transact_ref,nom_user,phone_user,email_user,type_chanel,provider_transc,walletID,montant,devise) 
                        VALUES(?,?,?,?,?,?,?,?,?,?,?)');
                        $sql1->execute(array($data['id_cmd'],$d_client['id_c'],$transactionReference,$nom_user,$phone_user,$email_user,$type_chanel,$provider_transc,$walletID,$data['prix'],$data['designation']));

                        $sql2 = $this->con()->prepare('INSERT INTO localisation_cmd(id_cmd,longitude_cli_x,latitude_cli_y) VALUES(?,?,?)');
                        $sql2->execute(array($data['id_cmd'],$longitude,$latitute));

                        $sql_r = $this->con()->prepare('UPDATE produit SET status_valid = 6 WHERE id_p = ?');
                        $sql_r->execute(array($data['id_p']));

                        $sql_r = $this->con()->prepare('UPDATE commande SET status = 1 WHERE id_p = ?');
                        $sql_r->execute(array($data['id_p']));

                        $this->res = json_encode(["message" => "Commande Effectué avec succès. Merci pour votre confiance"]);
                    } else {
                        $this->res = json_encode(["message" => $obj['description']]);
                    }
                } else {
                    $dat = $sqp->fetch();
                    $this->res = json_encode([
                        "message" => "Attention ! Votre commande a déjà été payée à la référence : ". $dat['transact_ref']
                    ]);
                }
            }
        } else {
            $this->res = json_encode(["message" => "Erreur système ! La commande n'existe pas."]);
        }
        return $this->res;
    }

    // ================================================================= TRANSACTIONS POUR ABONNEMENTS, MAINTENANCES, ENCHERS, ACTIONS, CROWDFUNDING
    // Structure identique : enregistrement paiement + appel API MaishaPay
    private function process_payment($id_prod, $id_user, $nom_user, $phone_user, $email_user, $type_chanel, $provider_transc, $walletID, $montant, $devise)
    {
        $transactionReference = "Ref".substr($nom_user, -2).'/'.rand().'@'.substr($walletID, -2);

        $sql = $this->con()->prepare('SELECT * FROM produit WHERE id_p = ?');
        $sql->execute(array($id_prod));
        $exist = $sql->rowCount();

        if ($exist == 1) {
            $data = $sql->fetch();

            $sql1 = $this->con()->prepare('INSERT INTO paiement(id_p,id_user,transact_ref,nom_user,phone_user,email_user,type_chanel,provider_transc,walletID,montant,devise) 
            VALUES(?,?,?,?,?,?,?,?,?,?,?)');
            $sql1->execute(array($data['id_p'],$id_user,$transactionReference,$nom_user,$phone_user,$email_user,$type_chanel,$provider_transc,$walletID,$montant,$devise));

            $datas = json_encode([
                "gatewayMode"=> 0,
                "publicApiKey" => $this->publicApiKey,
                "secretApiKey" => $this->secretApiKey,
                "transactionReference"=> $transactionReference,
                "amount"=> $montant,
                "currency" => $devise,
                "customerFullName" => $nom_user,
                "customerPhoneNumber" => $phone_user,
                "customerEmailAddress" => $email_user,
                "chanel" => $type_chanel,
                "provider" => $provider_transc,
                "walletID" => $walletID
            ]);

            $ch = curl_init($this->endpointAPI);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($datas)
            ));
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                throw new Exception(curl_error($ch));
            }
            curl_close($ch);

            return $response;
        } else {
            return json_encode(["message" => "Erreur système ! Produit inexistant"]);
        }
    }

    public function save_abonnement_trasanct(...$args){ return $this->process_payment(...$args); }
    public function save_maintenance_trasanct(...$args){ return $this->process_payment(...$args); }
    public function save_enchers_trasanct(...$args){ return $this->process_payment(...$args); }
    public function save_actions_trasanct(...$args){ return $this->process_payment(...$args); }
    public function save_crowdfund_trasanct(...$args){ return $this->process_payment(...$args); }

    // MIGRATION DES DONNES PLUS TARD
    public function migration_data()
    {
    }
}
