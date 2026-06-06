<?php
spl_autoload_register(function ($class) {
    require __DIR__."./$class.class.php";
});

class Config{
    private $db;
    public function __construct(){
        $db = new Db_Connect();
        $this->db = $db->getCon();
    }
    public function con(){
        return $this->db;
    }
}

