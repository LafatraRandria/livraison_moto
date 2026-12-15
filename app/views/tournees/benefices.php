<h2>Total benefice par moto</h2>
<table border="1">
    <thead><tr><th>Immatriculation</th><th>Modele</th><th>Benefice total (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($parMoto as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['immatriculation']) ?></td>
            <td><?= htmlspecialchars($r['modele']) ?></td>
            <td><?= number_format((float)$r['benefice_total'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Total benefice par jour</h2>
<table border="1">
    <thead><tr><th>Jour</th><th>Total Recette</th><th>Total Carburant</th><th>Benefice Journalier (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($parJour as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['jour']) ?></td>
            <td><?= number_format((float)$r['total_recette'], 2) ?></td>
            <td><?= number_format((float)$r['total_carburant'], 2) ?></td>
            <td><?= number_format((float)$r['benefice_journalier'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
