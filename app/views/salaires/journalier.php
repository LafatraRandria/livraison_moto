<table>
    <thead>
        <tr>
            <th>Jour</th>
            <th>Livreur</th>
            <th>Moto</th>
            <th>Versement (Ar)</th>
            <th>Versement Min (Ar)</th>
            <th>Taux applique</th>
            <th>Salaire journalier (Ar)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($salaires as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['jour']) ?></td>
            <td><?= htmlspecialchars($s['livreur']) ?></td>
            <td><?= htmlspecialchars($s['immatriculation']) ?></td>
            <td><?= number_format((float)$s['versement'], 2) ?></td>
            <td><?= number_format((float)$s['minimum'], 2) ?></td>
            <td><?= number_format((float)$s['taux'] * 100, 1) ?> %</td>
            <td><?= number_format((float)$s['salaire'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
