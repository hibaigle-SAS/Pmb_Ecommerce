<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// for generating and refreshing access token
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
require_once('vendor/autoload.php');

class Tokens_u extends Config
{
  public function token_auth($login, $psw)
  {
    // Utilisation des attributs dans lesquels sont stokés les valeurs des paramètres
    if (!empty($login) and !empty($psw)) {
      // controle de securite
      $login = isset($login) ? $login = htmlspecialchars($login) : $login = trim($login);
      $psw = isset($psw) ? $psw = htmlspecialchars($psw) : $psw = trim($psw);
      // hashage du mot de passe avant stockage dans la base de donnees
      $pswd = sha1($psw);
        // recuperation de la date actuelle
        $now = new \DateTime('now', new \DateTimeZone('Australia/Melbourne'));
        // Utilisation des donnees de la base
        $sql = $this->con()->prepare("SELECT * FROM users_tokens WHERE logins LIKE ? and pswd = ?");
        $sql->execute(array('%'.$login.'%', $pswd));
        $exist = $sql->rowCount();
        if($exist == 1){
            // Hide in the .env and never push in github repo
            $secretKey = '7f41153e66ac0ccc62e8415a73d71c0a9d6f1ef0';
            $serverName = 'localhost';
            $issuedRefresh = new \DateTime('now +10 minutes', new \DateTimeZone('Australia/Melbourne'));

            $expireRefresh = $issuedRefresh->format('d-m-Y h:i:s');

            $expire = $now->modify('+5')->format('d-m-Y h:i:s');

            $payload = [
                'iat' => $now->format('d-m-Y h:i:s'), // Issued at
                'iss' => $serverName, //Issuer 
                'exp' => $expire,
                'logins' => $login,
                'password' => $pswd
            ];
            // Parcourir les donnees
            while($row = $sql->fetch()){
                $userId = $row['id'];
                if((int) $row['token_expires'] == 0){

                    // Generate the access token
                    $accessToken = JWT::encode($payload, $secretKey, 'HS512');

                    // Generate the refresh token 
                    $payloadRefresh = [
                        'iat' => $now->format('d-m-Y h:i:s'), // Issued at
                        'iss' => $serverName, //Issuer 
                        'exp' => $expireRefresh,
                        'userName' => $login
                    ];
                    // Generation du token
                    $refreshToken = JWT::encode($payloadRefresh, $secretKey, 'HS512');

                    // enregistrement du token par la mise a jour des donnes de  l'utilisateur
                    $req = $this->con()->prepare("UPDATE users_tokens SET token=?, token_expires=?");
                    $req->execute(array($accessToken, $expire));

                    // enregistrement du nouveau token
                    $sql = $this->con()->prepare("INSERT INTO refresh_token(user_id,refresh_token,expiry) VALUES (?,?,?)");
                    $sql->execute(array($userId, $refreshToken, $expireRefresh));

                    // using access token if availlable
                    if ($accessToken){
                        // Gestion de la reponse
                        echo json_encode([
                            "access_token" => $accessToken,
                            "access_token_expires" => $expire,
                            "refresh_token_expires" => $expireRefresh,
                            "message_t" => 'Le token d\'accès vient d\être généré avec succès'
                        ]);
                    }

                    }else{
                        // Dans le cas ou le token existe deja dans base de donnnes
                        $currentTime = new \DateTime('now', new \DateTimeZone('Australia/Melbourne'));
                        // Verification du temps actuel
                        if($expire < $currentTime->format('d-m-Y h:i:s')){
                            // Si oui ce que le token est deja expire
                            $sql = $this->con()->prepare("SELECT * FROM refresh_token WHERE user_id = ?");
                            $sql->execute(array($userId));

                            while($resRow = $sql->fetch()){
                                if(isset($resRow['refresh_token'])){
                                    if($resRow['expiry'] < $currentTime->format('d-m-Y h:i:s')){
                                        // Si le token  d'accès a expiré
                                        unset($accessToken);
                                        unset($expire);
                                        // Gestion de la reponse
                                        echo json_encode([
                                            "msg_t" => 'Le token rafraichi devra expiré à '.$resRow['expiry']
                                        ]);
                                    }
                                }else{
                                    // Généré un nouveau token Si le token rafraichi a expiré   
                                    $accessToken = JWT::encode($payload, $secretKey, 'HS512');
                                    // Mise à jour du token d'accès
                                    $sql = $this->con()->prepare("UPDATE users SET token=?, token_expires=?");
                                    $sql->execute(array($accessToken,$expire));
                                    // Gestion de la reponse et mise a jour de la session
                                    $_SESSION['test_token'] = $accessToken;
                                    echo json_encode([
                                        "access_token" => $accessToken,
                                        "access_token_expires" => $expire
                                    ]);
                                }
                            }
                        }else{
                            $sql = $this->con()->prepare("SELECT * FROM refresh_token WHERE user_id = ?");
                            $sql->execute(array($userId));
                            while($rows = $sql->fetch()){
                                $_SESSION['test_token'] = $rows['refresh_token'];
                            }
                        }
                    }
                }
            }else{
                return 0;
            }
        }else{
            return 0;
        }
        //La fonction retourne le token d'acces velide
        return 1;
    } 
}
