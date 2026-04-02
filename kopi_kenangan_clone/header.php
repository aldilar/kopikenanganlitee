<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rasa Kenangan</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #FAFAFA; color: #333; }
        .navbar-brand { font-weight: 800; font-size: 1.5rem; color: #d35400 !important; }
        .nav-link { font-weight: 600; color: #555 !important; transition: color 0.3s ease; }
        .nav-link:hover { color: #d35400 !important; }
        .btn-primary-custom { background-color: #d35400; color: white; border: none; border-radius: 50px; padding: 10px 24px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary-custom:hover { background-color: #e67e22; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(211,84,0,0.3); color: white; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><i class="ph-fill ph-coffee"></i> Rasa Kenangan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto gap-3">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">Tentang Tim</a></li>
            </ul>
            <div class="d-flex gap-3 align-items-center">
                <a href="menu.php" class="btn btn-primary-custom"><i class="ph-bold ph-shopping-cart"></i> Pesan Sekarang</a>
            </div>
        </div>
    </div>
</nav>
