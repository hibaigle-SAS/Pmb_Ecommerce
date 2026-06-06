<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once('vendor/autoload.php');

// Une methode de creation de plusieurs tokens pourra etre necessaire a la longue
class TokenClean extends Config
{
  public function token_clean($id_user)
  {
    // Mise a jour du token de l'utilisateur
    $sql = $this->con()->prepare("UPDATE users SET token='', token_expires='' WHERE id = ?");
    $sql->execute(array($id_user));
    // Suppression des tokens
    $sql = $this->con()->prepare("DELETE FROM refresh_token WHERE user_id =?");
    $sql->execute(array($id_user));
        // let's destroy the sesssion
        session_unset();
      return json_encode([
        'msg' => 'Token supprimé avec succes'
      ]);
  } 
}
