<table border=1>
    <thead>
        <tr>
            <th>Jour</th>
            <th>Moto</th>
            <th>Livreur</th>
            <th>Kilometres effectues</th>
            <th>Montant recette (Ar)</th>
            <th>Montant carburant (Ar)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($liste as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['jour']) ?></td>
            <td><?= htmlspecialchars($row['immatriculation']) ?></td>
            <td><?= htmlspecialchars($row['livreur']) ?></td>
            <td><?= number_format((float)$row['km_effectues'], 1) ?> km</td>
            <td><?= number_format((float)$row['montant_recette'], 2) ?></td>
            <td><?= number_format((float)$row['montant_carburant'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
