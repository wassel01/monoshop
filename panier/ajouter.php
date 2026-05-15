<?php
session_start();

$id = $_GET['id'];

if(!isset($_SESSION['panier'])){
    $_SESSION['panier'] = [];
}

// vérifier si produit existe déjà
$found = false;

foreach($_SESSION['panier'] as &$item){
    if($item['id'] == $id){
        $item['qty']++;
        $found = true;
        break;
    }
}

if(!$found){
    $_SESSION['panier'][] = [
        "id" => $id,
        "qty" => 1
    ];
}

header("Location: ../panier/panier.php");
exit;
?>