<?php
require_once "connexion.php";

function ajouter($nom, $image, $prix, $desc){
    global $pdo;

    $req = $pdo->prepare("INSERT INTO produits(nom,image,prix,description) VALUES(?,?,?,?)");
    $req->execute([$nom, $image, $prix, $desc]);
}

function afficher(){
    global $pdo;

    $req = $pdo->query("SELECT * FROM produits ORDER BY id DESC");
    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function supprimer($id){
    global $pdo;

    $req = $pdo->prepare("DELETE FROM produits WHERE id=?");
    $req->execute([$id]);
}

function getProduit($id){
    global $pdo;

    $req = $pdo->prepare("SELECT * FROM produits WHERE id=?");
    $req->execute([$id]);
    return $req->fetch();
}

function modifier($id,$nom,$image,$prix,$desc){
    global $pdo;

    $req = $pdo->prepare("UPDATE produits SET nom=?, image=?, prix=?, description=? WHERE id=?");
    $req->execute([$nom,$image,$prix,$desc,$id]);
}

function getAdmin($email){
    global $pdo;

    $req = $pdo->prepare("SELECT * FROM admin WHERE email=?");
    $req->execute([$email]);

    return $req->fetch(PDO::FETCH_ASSOC);
}
?>