<?php
require "../model/db.php";
class Produit {
    private $nom;
    private $dateExpire;
    private $daysRest;
    private $fileImg;

    public function __construct($nom, $expire, $daysRest, $fileImg){
        $this->nom = $nom;
        $this->dateExpire = $expire;
        $this->daysRest = $daysRest;
        $this->fileImg = $fileImg;
    }

    static private function connecte(){
        $pdo = new DB();
        return $pdo->connecte();
    }




    public function insert(){
        $db = self::connecte();
        $sql = "USE gestion_produits ;INSERT INTO produits(nom, date_exp, days_rest, img) VALUES (?,?,?,?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$this->nom,$this->dateExpire, $this->daysRest, $this->fileImg]);
    }

    static public function update($id, $newNom, $newDate, $daysRest, $newImg){
        $db = self::connecte();
        $sql = "UPDATE produits 
            SET nom=?, date_exp=?, days_rest=?, img=?
            WHERE id = ?";
        $stmt=$db->prepare($sql);
        $stmt->execute([$newNom, $newDate, $daysRest, $newImg, $id]);

    }

    static public function delete($id){
        $db = self::connecte();
        $sql = "DELETE FROM produits WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }







    static public function getAllProduits(){
        $db = self::connecte();
        $sql = "SELECT * FROM produits ORDER BY days_rest  ;";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function updateDaysRest(){
        $db = self::connecte();
        $sql = "SELECT * FROM produits";
        $stmt = $db->query($sql);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $now = new DateTime();
        foreach($produits as $prod){
            $date = new DateTime($prod['date_exp']);
            $dysRest = $now->diff($date)->days;
            if($now>$date){
                $dysRest = 0;
            }
            $sql = "UPDATE produits SET days_rest = ? Where id = ?"; 
            $stmt = $db->prepare($sql);
            $stmt->execute([$dysRest,$prod['id']]);
        }
    }

    static public function getById($id){
        $db = self::connecte();
        $sql = "SELECT * FROM produits WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   
}