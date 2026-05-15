<?php
session_start();
require_once "config/commandes.php";

$error = "";

if(isset($_POST['login'])){

    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    $admin = getAdmin($email);

    if($admin && password_verify($password, $admin['motdepasse'])){

        $_SESSION['admin'] = $admin;

        header("Location: admin/afficher.php");
        exit;

    }else{

        $error = "❌ Email ou mot de passe incorrect";

    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Connexion Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#eff6ff,#dbeafe);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
}

/* CARD */

.login-container{
    width:420px;
    background:#fff;
    border-radius:25px;
    padding:40px;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
}

/* LOGO */

.logo{
    width:80px;
    height:80px;
    background:#2563eb;
    color:white;
    border-radius:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:35px;
    margin:auto;
    margin-bottom:20px;
    box-shadow:0 10px 20px rgba(37,99,235,0.3);
}

/* TITLES */

.title{
    text-align:center;
    font-size:28px;
    font-weight:700;
    color:#111827;
}

.subtitle{
    text-align:center;
    color:#6b7280;
    margin-bottom:30px;
}

/* INPUT */

.form-control{
    height:50px;
    border-radius:14px;
    border:1px solid #dbe3f0;
    background:#f9fbff;
    padding-left:15px;
    transition:0.3s;
}

.form-control:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 0.15rem rgba(37,99,235,0.2);
    background:#fff;
}

/* BUTTON */

.btn-login{
    height:50px;
    border:none;
    border-radius:14px;
    background:#2563eb;
    color:white;
    font-size:16px;
    font-weight:600;
    transition:0.3s;
}

.btn-login:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
    color:white;
}

/* LINK */

.register-link{
    text-align:center;
    margin-top:20px;
    color:#6b7280;
}

.register-link a{
    color:#2563eb;
    text-decoration:none;
    font-weight:600;
}

.register-link a:hover{
    text-decoration:underline;
}

/* ALERT */

.alert{
    border-radius:12px;
}

/* MOBILE */

@media(max-width:500px){

    .login-container{
        width:90%;
        padding:30px 20px;
    }

}

</style>

</head>

<body>

<div class="login-container">

    <!-- LOGO -->
    <div class="logo">
        <i class="bi bi-bag-fill"></i>
    </div>

    <!-- TITLE -->
    <h2 class="title">
        Connexion
    </h2>

    <p class="subtitle">
        Connectez-vous à votre espace administrateur
    </p>

    <!-- ERROR -->
    <?php if($error): ?>

        <div class="alert alert-danger text-center">
            <?= $error ?>
        </div>

    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

        <div class="mb-3">

            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Adresse email"
                   required>

        </div>

        <div class="mb-4">

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Mot de passe"
                   required>

        </div>

        <button type="submit"
                name="login"
                class="btn btn-login w-100">

            <i class="bi bi-box-arrow-in-right"></i>
            Se connecter

        </button>

    </form>

    <!-- REGISTER -->
    <div class="register-link">

        Vous n'avez pas de compte ?

        <a href="register.php">
            S'inscrire
        </a>

    </div>

</div>

</body>
</html>