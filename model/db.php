<?php
class DB{
    private $db;

    public function __construct(){
        $host = "localhost";
        $dbname = "gestion_produits";
        $user = "root";
        $pdw = "";

        $this->db = new PDO(
            "mysql:host=$host;dbname=$dbname",
            $user,
            $pdw
        );
        $this->db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    }

    public function connecte(){
        return $this->db;
    }
}
