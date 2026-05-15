<?php
session_start();
require_once "config/connexion.php";

$id = $_GET['id'];

$req = $pdo->prepare("SELECT * FROM produits WHERE id=?");
$req->execute([$id]);
$p = $req->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<title><?= $p['nom'] ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body{
    background:#f6f7fb;
    font-family:'Segoe UI', sans-serif;
}

/* CARD */
.product-detail{
    max-width:800px;
    margin:50px auto;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.product-detail img{
    height:400px;
    object-fit:cover;
}

/* NAV */
.navbar{
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}
</style>
</head>

<body>

<!-- MENU -->
<?php include "includes/menu.php"; ?>

<!-- PRODUCT CARD -->
<div class="container">

<div class="card product-detail">

    <img src="<?= $p['image'] ?>" class="w-100">

    <div class="p-4">

        <h2 class="fw-bold"><?= $p['nom'] ?></h2>

        <p class="text-muted mt-3">
            <?= $p['description'] ?>
        </p>

        <h3 class="text-success mt-3">
            <?= $p['prix'] ?> DT
        </h3>

        <a href="panier/ajouter.php?id=<?= $p['id'] ?>"
           class="btn btn-success mt-3 w-100">
            Ajouter au panier
        </a>

    </div>

</div>

</div>
<!-- FOOTER -->
<footer class="bg-dark text-white text-center mt-5 p-4">
    © <?= date("Y") ?> MonoShop
</footer>

</body>
</html>