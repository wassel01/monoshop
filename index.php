<?php
session_start();
require_once "config/commandes.php";

$produits = array_slice(afficher(), 0, 6);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MonoShop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f6f7fb;
            font-family:'Segoe UI', sans-serif;
        }

        /* HERO */
        .hero{
            background:linear-gradient(135deg,#2563eb,#1e40af);
            color:white;
            padding:70px;
            border-radius:20px;
            margin-top:30px;
        }

        /* CARD */
        .product-card{
            border:none;
            border-radius:18px;
            transition:0.3s;
            background:white;
        }

        .product-card:hover{
            transform:translateY(-6px);
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        .product-card img{
            height:250px;
            object-fit:cover;
            border-radius:18px 18px 0 0;
        }

    </style>
</head>

<body>

<!-- MENU -->
<?php include "includes/menu.php"; ?>

<!-- HERO -->
<div class="container">
    <div class="hero text-center">
        <h1>Bienvenue sur MonoShop</h1>

        <p class="mt-3">
            Meilleurs produits au meilleur prix
        </p>

        <a href="boutique.php" class="btn btn-light mt-3">
            Explorer
        </a>
    </div>
</div>

<!-- PRODUCTS -->
<div class="container mt-5">

    <h2 class="mb-4">Produits populaires</h2>

    <div class="row">

        <?php foreach($produits as $p): ?>

        <div class="col-md-4 mb-4">

            <div class="card product-card h-100">

                <img src="<?= $p['image'] ?>" class="w-100">

                <div class="p-3 d-flex flex-column h-100">

                    <h5>
                        <?= htmlspecialchars($p['nom']) ?>
                    </h5>

                    <p class="text-muted">
                        <?= substr($p['description'],0,80) ?>...
                    </p>

                    <h4 class="text-success mt-auto">
                        <?= $p['prix'] ?> DT
                    </h4>

                    <!-- ACTIONS -->
                    <div class="d-flex gap-2 mt-3">

                        <a href="produit.php?id=<?= $p['id'] ?>"
                           class="btn btn-outline-dark w-50">
                            Voir produit
                        </a>

                        <a href="panier/ajouter.php?id=<?= $p['id'] ?>"
                           class="btn btn-success w-50">
                            Ajouter
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center mt-5 p-4">
    © <?= date("Y") ?> MonoShop
</footer>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>