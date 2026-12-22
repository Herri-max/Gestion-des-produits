<?php
if(!isset($_GET['action'])){
    header('location:');
    exit();
}
require_once '../controller/produitController.php';
$prodCtr = new ProduitController();

if(!isset($_COOKIE["done"])){
    $prodCtr->updateProduits();
}

$action = $_GET['action'];

switch($action){
    case "add":        
        $prodCtr->addProduit();
        break;
    case "delete":
        if(!isset($_GET['id'])){
            header('location:index.php?action=show');
            exit();
        }
        $prodCtr->deleteProduit();
        break;
    case "edit":
        if(!isset($_GET['id'])){
            header('location:index.php?action=show');
            exit();
        }
        $prodCtr->editProduit();
        break;
    case "update":
        if(!isset($_GET['id'])){
            header('location:index.php?action=show');
            exit();
        }
        $prodCtr->updateProduit();
        break;
    default:        
        $prodCtr->showProduits();
        break;
}