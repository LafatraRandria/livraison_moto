<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <base href="<?= rtrim(Flight::request()->base, '/') ?>/">
    <title><?= htmlspecialchars($title ?? 'Livraison Moto') ?></title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.5;
            margin: 20px;
            color: #111;
            background: #fff;
        }
        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 1px solid #ccc;
        }
        nav a {
            color: #0645ad;
            text-decoration: none;
        }
        nav a:hover {
            text-decoration: underline;
        }
        a {
            color: #0645ad;
        }
        a:visited {
            color: #0b0080;
        }
        h1 {
            font-size: 1.5rem;
            margin-top: 0;
        }
        .erreur {
            color: #b00;
            font-weight: bold;
        }
    </style>
</head>

<body>
<nav>
    <a href="./">Accueil</a>
    <a href="tournees">Tournees / Jour</a>
    <a href="tournees/create">Saisir Tournee</a>
    <a href="pannes/disponibilite">Motos Disponibles</a>
    <a href="pannes/taux">Taux Pannes</a>
    <a href="benefices">Benefice Journalier</a>
    <a href="salaires">Salaires Livreurs</a>
    <a href="salaires/regles">Regles &amp; Versement Min</a>
    
</nav>
<h1><?= htmlspecialchars($title ?? '') ?></h1>
<?php if (!empty($erreur)): ?>
    <p style="color:#b00"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<?php include __DIR__ . '/' . $view . '.php'; ?>
</body>
</html>
