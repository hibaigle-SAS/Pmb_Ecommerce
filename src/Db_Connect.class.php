<?php

class Db_Connect
{
    private $host;
    private $dbname;
    private $user;
    private $password;

    public function __construct()
    {
        $this->host = "localhost";
        $this->dbname = "projetpmb";
        $this->user = "root";
        $this->password = "";
    }

    public function getCon(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8";

        try {
            $pdo = new PDO($dsn, $this->user, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // Gestion d'erreur
                PDO::ATTR_EMULATE_PREPARES => false,               // Meilleure sécurité
                PDO::ATTR_STRINGIFY_FETCHES => false               // Évite les fetch en chaînes
            ]);
            return $pdo;
        } catch (PDOException $e) {
            // Message d’erreur explicite
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }
}