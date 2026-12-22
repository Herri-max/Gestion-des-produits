<?php
require_once "../model/produit.php" ;
class ProduitController{

    public function addProduit() {
        $nomPrd = $_POST['nomProd'];
        $date_exp = new DateTime($_POST['dateExp']);
        $daysRest = self::getDaysRest($date_exp);
        $imgFile = self::getPath($_FILES['prdImg']);
        $dateExpire = $date_exp->format('Y-m-d');
        $newProd = new Produit($nomPrd, $dateExpire, $daysRest, $imgFile);
        $newProd->insert();
        header('location:index.php?action=show');
        exit();
    }

    public function showProduits(){
        $products = Produit::getAllProduits();
        require "showProducts.php";
    }

    public function deleteProduit(){
        $id = $_GET['id'];
        Produit::delete($id);
        header('location:index.php?action=show');
        exit();
    }

    public function updateProduit(){
        $id = $_GET['id'];
        $newNom = $_POST['newNom'];
        $newDate = $_POST['newDate'];
        $date = new DateTime($newDate);
        $daysRest = self::getDaysRest($date);

        $newImg = $_POST['oldImg'];
        if($_FILES['newImg']["name"] != ""){
            $newImg = self::getPath($_FILES['newImg']);
        }
        Produit::update($id, $newNom, $newDate, $daysRest, $newImg);
        header("location:index.php?action=show");
        exit();
    }




    public function editProduit(){
        $id = $_GET['id'];
        $CurrentProd = Produit::getById($id);
        require('edit.php');
    }



    
    static private function getPath($img){
        $name = $img['name'];
        $tmp = $img['tmp_name'];
        move_uploaded_file($tmp, "public/images/".$name);
        return "public/images/".$name;
    }

    public function updateProduits(){
        Produit::updateDaysRest();
        setcookie("done","true",time()+3600*24);
    }

    static private function getDaysRest($date){
        $now = new DateTime();
        if($now>$date){
            return 0;
        }
        return $now->diff($date)->days;
    }
}