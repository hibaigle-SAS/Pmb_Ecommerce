<?php
// This is the entry point
// Using a type declaration
declare(strict_types=1);
session_start();
// la deficnition des header permet de faire une forme de configutation
// // HTTP ok status
$status = 200;
$statusCodeMessage = http_response_code($status);
header("HTTP/1.1 {$status} {$statusCodeMessage}");
header("Access-Control-Allow-Origin:*");
header("Content-Type: application/json; charset=UTF-8");
header('Access-Control-Allow-Methods:OPTIONS');
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Cross-Access-Allow-Origin:*");
//injected classes automatically, it's will be performed after
spl_autoload_register(function ($class) {
    require_once __DIR__ . "/src/$class.class.php";
});
set_error_handler("ErrorHandler::handleError");
// Using the exception class after the autoloader method
set_exception_handler("ErrorHandler::handlerException");
// Les routes
$url = explode('/', $_SERVER['REQUEST_URI']);
// recuperation du premier parametre
$url_path = $url[2];
// Gestion des parametres generiques
if (!empty($_GET['logins']) and !empty($_GET['psw'])) {
    $logins = $_GET['logins'];
    $psw = $_GET['psw'];
    // Si aucun token d'access n'est trouve
    // route authentification utilisateurs
  if($url_path === 'register') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new UtilisateursCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'hist') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new HistoriqueCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'login') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new LoginCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'reset_psw') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new ResetPswCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'profil') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new Profil_getCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'update_prof') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new ModifierProfilCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'change_psw') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new UtilisateursGatw();
        $controller = new ChangerPswCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'cmd') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new CommandeCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'cmd_all') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new CmdAllCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'cmd_at') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new CmdAttenteCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'cmd_at_liv') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new CmdLivAttente($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'cmd_liv') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new CmdLivree($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'cmd_liv_assign') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new CmdLivAssigne($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'valider_liv') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new ValiderLivCmdCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'get_liv') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new LivreurGatw();
        $controller = new LivraisonGetCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'afect_liv') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new AffecterLivCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'valider_cmd') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new CommandeGatw();
        $controller = new ValiderCmdCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'panier') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new PanierGatw();
        $controller = new PanierCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'tot_panier') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new PanierGatw();
        $controller = new TotalPanierCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'sup_panier') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new PanierGatw();
        $controller = new PanierCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'wishlist') {    
    // Récupérer l'ID de l'URL si présent
    $id = $url[2] ?? null;
    
    // Vérifier l'authentification avec un token (exemple)
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw); // $logins et $psw doivent être définis
    
    if (isset($res) && $res != 0) {
        // Inclusion de la passerelle et du contrôleur
        $gateway = new WishlistGatw();
        $controller = new WishlistCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401); // Unauthorized
        echo json_encode([
            "msg" => "Erreur d'authentification. Veuillez fournir des identifiants valides."
        ]);
    }
}elseif($url_path === 'prod_prom') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new PromotionGatw();
        $controller = new PromotionCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'prod') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new ProduitGatw();
        $controller = new ProduitCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'prod_rech') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new ProduitGatw();
        $controller = new ProduitRechercheCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'pag') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new ProduitGatw();
        $controller = new PaginationCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'cat') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new ProduitGatw();
        $controller = new CategorieCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'prod_cat') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new ProduitGatw();
        $controller = new ProduitCatCtrl_r($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'prod_agc') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new ProduitGatw();
        $controller = new ProduitAgenceCtrl_r($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'politique') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
       
        $gateway = new PolitiqueGatw();
        $controller = new PolitiqueCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'stock') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
        $gateway = new StockGatw();
        $controller = new StockCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'stock_r') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
        $gateway = new StockGatw();
        $controller = new StockCtrl_r($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'agence') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
  
        $gateway = new AgenceGatw();
        $controller = new AgenceCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'admin') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
  
        $gateway = new AdminGatw();
        $controller = new AdminCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'log_adm') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
  
        $gateway = new AdminGatw();
        $controller = new LoginAdminCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'log_liv') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
  
        $gateway = new LivreurGatw();
        $controller = new LoginLivreurCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'liv') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
  
        $gateway = new LivreurGatw();
        $controller = new LivreurCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'pym') {
    $id = $url[2] ?? null;
    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
  
        $gateway = new PaiementGatw();
        $controller = new PaiementCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}elseif($url_path === 'page_publique') {
    $id = $url[2] ?? null;

    $token = new Tokens_u();
    $res = $token->token_auth($logins, $psw);

    if (isset($res) && $res != 0) {
        require_once "gateway/PagesPubliquesGatw.php";
        require_once "controller/PagesPubliquesCtrl.php";
        $gateway = new PagesPubliquesGatw();
        $controller = new PagesPubliquesCtrl($gateway);
        $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
    } else {
        http_response_code(401);
        echo json_encode(["msg" => "Erreur d'authentification."]);
    }
}else if ($url_path === 'clearToken_adm') {
        // Route pour la suppression des tokens par l'admin
        $id = $url[2] ?? null;
        // instatiation de la classe token
        $token = new Tokens_u();
        // generer le token
        $res = $token->token_auth($logins, $psw);
        if (isset($res) and $res != 0) {
            // Inclusion de la passerelle
            $gateway = new Token_cGateway();
            // Using the controller class
            $controller = new Token_cController($gateway);
            $controller->processRequest($_SERVER['REQUEST_METHOD'], $id);
        } else {
            echo json_encode([
                "msg_t" => "Erreur. Entrez le bon login et le bon mot de passe svp !"
            ]);
        }
    } else if ($url_path === 'authTest') {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            $token = new Tokens_u();
            // generer le token
            $token->token_auth($logins, $psw);
        }
    } else {
        http_response_code(404);
        echo json_encode([
            'message' => 'Veuillez renvoyer une bonne route'
        ]);
    }
} else {
    http_response_code(404);
    echo json_encode([
        'message' => 'Vous ne pouvez pas utiliser cet API, veuillez contacter l\'equipe technique de h-mahanay svp !'
    ]);
}
