<form class="card" method="GET" action="pannes/disponibilite">
    <label>Verifier la disponibilite a la date :</label>
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
    <button type="submit">Rechercher</button>
</form>

<h2>Motos disponibles le <?= htmlspecialchars($date) ?></h2>
<table>
    <thead><tr><th>ID</th><th>Immatriculation</th><th>Modele</th></tr></thead>
    <tbody>
    <?php foreach ($disponibles as $m): ?>
        <tr>
            <td><?= (int)$m['id'] ?></td>
            <td><?= htmlspecialchars($m['immatriculation']) ?></td>
            <td><?= htmlspecialchars($m['modele']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Declarer une periode de panne</h2>
<form class="card" method="POST" action="pannes">
    <label>Moto</label>
    <select name="moto_id" required>
        <?php foreach ($motos as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
        <?php endforeach; ?>
    </select>
    <label>Date debut panne</label>
    <input type="date" name="date_debut" required>
    <label>Date fin panne</label>
    <input type="date" name="date_fin" required>
    <label>Motif</label>
    <input type="text" name="motif">
    <button type="submit">Enregistrer la panne</button>
</form>
