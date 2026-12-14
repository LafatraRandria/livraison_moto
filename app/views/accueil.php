<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <base href="<?= rtrim(Flight::request()->base, '/') ?>/">
    <title><?= htmlspecialchars($title ?? 'Accueil', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1>Livraison Moto</h1>
    <p><?= htmlspecialchars($message ?? '', ENT_QUOTES, 'UTF-8') ?></p>
    <ul>
        <li><a href="tournees/create">Saisir une tournée</a></li>
        <li><a href="tournees">Tournées par jour</a></li>
        <li><a href="benefices">Bénéfices</a></li>
        <li><a href="rentables">Tournées les plus rentables</a></li>
        <li><a href="pannes/disponibilite">Motos disponibles et pannes</a></li>
        <li><a href="pannes/taux">Taux de pannes</a></li>
        <li><a href="salaires">Salaires</a></li>
        <li><a href="salaires/regles">Règles de salaire</a></li>
    </ul>
</body>
</html>