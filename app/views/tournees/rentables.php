<table>
    <thead><tr><th>Jour</th><th>ID Tournee</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th>Benefice (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($plusRentables as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['jour']) ?></td>
            <td>#<?= (int)$r['tournee_id'] ?></td>
            <td><?= htmlspecialchars($r['immatriculation']) ?></td>
            <td><?= htmlspecialchars($r['livreur']) ?></td>
            <td><?= htmlspecialchars($r['depot'] . ' -> ' . $r['zone']) ?></td>
            <td><?= number_format((float)$r['benefice'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
