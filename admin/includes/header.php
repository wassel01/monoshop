<div class="top-header">

    <!-- LEFT -->
    <div class="header-title">

        <h4>
            Dashboard
        </h4>

        <p>
            Gestion des produits MonoShop
        </p>

    </div>

    <!-- RIGHT -->
    <div class="header-right">

        <!-- BOUTIQUE -->
        <a href="../index.php"
           class="btn-shop">

            🏠 Boutique

        </a>

        <!-- ADMIN -->
        <div class="admin-profile">

            <div class="avatar">

                <?= strtoupper(substr($_SESSION['admin']['pseudo'],0,1)) ?>

            </div>

            <div class="profile-info">

                <strong>
                    <?= $_SESSION['admin']['pseudo'] ?>
                </strong>

                <br>

                <small>
                    Admin
                </small>

            </div>

        </div>

    </div>

</div>