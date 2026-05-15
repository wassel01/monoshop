<?php
session_start();
require_once "../config/connexion.php";

$panier = $_SESSION['panier'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panier - MonoShop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body{
    background:#f6f7fb;
    font-family:'Segoe UI', sans-serif;
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

/* NAV */
.navbar{
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* MAIN */
main{
    flex:1;
}

/* CART CARD */
.cart-card{
    border:none;
    border-radius:18px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

/* IMAGE */
.cart-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;
}

/* QUANTITY */
.qty-box{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

.qty-btn{
    width:30px;
    height:30px;
    border-radius:8px;
    border:none;
    background:black;
    color:white;
    font-weight:bold;
}

.qty-btn:hover{
    background:#1d4ed8;
}

/* FOOTER */
footer{
    margin-top:auto;
}
</style>
</head>

<body>

<!-- MENU -->
<?php include "../includes/menu.php"; ?>

<!-- CONTENT -->
<main class="container mt-4">

<h2 class="fw-bold mb-4">🛒 Mon Panier</h2>

<div class="card cart-card p-3">

<?php if(empty($panier)): ?>

    <div class="alert alert-info text-center">
        Votre panier est vide
    </div>

<?php else: ?>

<table class="table align-middle text-center">

<thead class="table-dark">
<tr>
    <th>Produit</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Total</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php
foreach($panier as $key => $item):

    $id = is_array($item) ? $item['id'] : $item;
    $qty = is_array($item) ? $item['qty'] : 1;
    $qty = $item['qty'];

    $req = $pdo->prepare("SELECT * FROM produits WHERE id=?");
    $req->execute([$id]);
    $p = $req->fetch();

    if(!$p) continue;

    $subTotal = $p['prix'] * $qty;
    $total += $subTotal;
?>

<tr>

    <td class="text-start">
        <img src="../<?= $p['image'] ?>" class="cart-img me-2">
        <?= htmlspecialchars($p['nom']) ?>
    </td>

    <td><?= $p['prix'] ?> DT</td>

    <td>
        <div class="qty-box">

            <a href="qty_minus.php?key=<?= $key ?>" class="qty-btn">-</a>

            <strong><?= $qty ?></strong>

            <a href="qty_plus.php?key=<?= $key ?>" class="qty-btn">+</a>

        </div>
    </td>

    <td>
        <strong class="text-success">
            <?= $subTotal ?> DT
        </strong>
    </td>

    <td>
        <a href="supprimer.php?key=<?= $key ?>" class="btn btn-danger btn-sm">
            🗑
        </a>
    </td>

</tr>

<?php endforeach; ?>

</tbody>

<tfoot>
<tr class="table-light">
    <td colspan="3"><strong>Total</strong></td>
    <td colspan="2">
        <strong class="text-primary"><?= $total ?> DT</strong>
    </td>
</tr>
</tfoot>

</table>

<!-- ACTIONS -->
<div class="d-flex justify-content-between mt-4">

    <a href="../index.php" class="btn btn-primary">
        🛍 Continuer achats
    </a>

    <a href="valider.php" class="btn btn-success">
        ✅ Valider commande
    </a>

</div>

<?php endif; ?>

</div>

</main>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-4 mt-5">
    © <?= date("Y") ?> MonoShop
</footer>

</body>
</html>