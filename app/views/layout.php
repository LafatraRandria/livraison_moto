<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <base href="<?= rtrim(Flight::request()->base, '/') ?>/">
    <title><?= htmlspecialchars($title ?? 'Livraison Moto') ?></title>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f8f9fa; }
        nav { background: #222; padding: 10px 15px; margin-bottom: 20px; border-radius: 6px; }
        nav a { color: #fff; text-decoration: none; margin-right: 15px; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; background: #fff; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #eee; }
        form.card { background: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 6px; max-width: 500px; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 12px; padding: 8px 14px; cursor: pointer; }
    </style>
</head>
<body>
<nav>
    <a href="./">Accueil</a>
    <a href="tournees">Tournees / Jour</a>
    <a href="tournees/create">+ Saisir Tournee</a>
    <a href="benefices">Benefices</a>
    <a href="rentables">Plus rentables</a>
    <a href="pannes/disponibilite">Motos Disponibles</a>
    <a href="pannes/taux">Taux Pannes</a>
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
