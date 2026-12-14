<h2>Versement minimum par moto</h2>
<table>
    <thead><tr><th>Moto</th><th>Modele</th><th>Versement minimum (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($motos as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['immatriculation']) ?></td>
            <td><?= htmlspecialchars($m['modele']) ?></td>
            <td>
                <form method="POST" action="motos/<?= (int)$m['id'] ?>/versement-min" style="display:flex; gap:8px;">
                    <input type="number" step="0.01" name="versement_minimum" value="<?= htmlspecialchars($m['versement_minimum']) ?>">
                    <button type="submit" style="margin:0;">Mettre a jour</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Modifier les pourcentages de commission (sans alterer l'historique)</h2>
<form class="card" method="POST" action="salaires/regles">
    <label>Pourcentage si versement &gt;= minimum (%)</label>
    <input type="number" step="0.1" name="taux_haut" value="25" required>
    <label>Pourcentage si versement &lt; minimum (%)</label>
    <input type="number" step="0.1" name="taux_bas" value="8" required>
    <label>Date d'effet</label>
    <input type="date" name="date_effet" value="<?= date('Y-m-d') ?>" required>
    <button type="submit">Ajouter la nouvelle regle</button>
</form>

<h3>Historique des regles de taux</h3>
<table>
    <thead><tr><th>Date d'effet</th><th>Taux Haut</th><th>Taux Bas</th></tr></thead>
    <tbody>
    <?php foreach ($regles as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['date_effet']) ?></td>
            <td><?= number_format((float)$r['taux_haut'] * 100, 1) ?> %</td>
            <td><?= number_format((float)$r['taux_bas'] * 100, 1) ?> %</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
