<form class="card" method="GET" action="pannes/taux">
    <label>Mois (YYYY-MM) :</label>
    <input type="month" name="mois" value="<?= htmlspecialchars($mois) ?>">
    <button type="submit">Calculer</button>
</form>

<table>
    <thead><tr><th>Moto</th><th>Modele</th><th>Jours en panne</th><th>Taux de panne (% sur 25 jours)</th></tr></thead>
    <tbody>
    <?php foreach ($stats as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['immatriculation']) ?></td>
            <td><?= htmlspecialchars($s['modele']) ?></td>
            <td><?= (int)$s['jours_panne'] ?></td>
            <td><?= number_format((float)$s['taux_panne_pct'], 2) ?> %</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
