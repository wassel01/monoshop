<?php
$nbPanier = isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0;
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

.ecommerce-navbar{
    background: white;
    padding: 12px 0;
    border-bottom: 1px solid #e5e7eb;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

/* LOGO */
.navbar-brand{
    font-size: 1.6rem;
    font-weight: 700;
    color: #111827 !important;
}

/* MENU */
.navbar-nav{
    gap: 18px;
}

.nav-link{
    color: #374151 !important;
    font-weight: 500;
    position: relative;
    transition: 0.3s;
}

.nav-link:hover{
    color: #2563eb !important;
}

.nav-link::after{
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background: #2563eb;
    left: 0;
    bottom: -5px;
    transition: 0.3s;
}

.nav-link:hover::after{
    width: 100%;
}

/* SEARCH */
.search-box{
    width: 220px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: 6px 12px;
    font-size: 14px;
    outline: none;
    transition: 0.3s;
}

.search-box:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 2px rgba(37,99,235,0.15);
}

/* ICON BUTTONS */
.icon-btn{
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f3f4f6;
    color:#111827;
    text-decoration:none;
    transition:0.3s;
    position: relative;
}

.icon-btn:hover{
    background:#2563eb;
    color:white;
}

/* ADMIN BUTTON */
.admin-btn{
    background:#111827;
    color:white;
    padding:8px 16px;
    border-radius:10px;
    font-weight:500;
    text-decoration:none;
    transition:0.3s;
}

.admin-btn:hover{
    background:#000;
    color:white;
}

</style>

<nav class="navbar navbar-expand-lg ecommerce-navbar sticky-top">

<div class="container">

    <!-- LOGO -->
    <a href="/monoshop/index.php" class="navbar-brand">
        🛒 MonoShop
    </a>

    <!-- MENU CENTER -->
    <div class="collapse navbar-collapse justify-content-center">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link" href="/monoshop/index.php">Accueil</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/monoshop/boutique.php">Produits</a>
            </li>

        </ul>

    </div>

    <!-- RIGHT SIDE -->
    <div class="d-flex align-items-center gap-3">

        <!-- SEARCH -->
        <form action="/monoshop/recherche.php" method="GET">
            <input type="text"
                   name="q"
                   class="search-box"
                   placeholder="Rechercher...">
        </form>

        <!-- CART -->
        <a href="/monoshop/panier/panier.php" class="icon-btn">
            <i class="bi bi-cart3"></i>

            <?php if($nbPanier > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $nbPanier ?>
                </span>
            <?php endif; ?>

        </a>

        <!-- ADMIN -->
        <a href="/monoshop/login.php" class="admin-btn">
            Admin
        </a>

    </div>

</div>

</nav>