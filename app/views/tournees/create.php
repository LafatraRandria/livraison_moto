<form class="card" method="POST" action="tournees">
    <label>Moto</label>
    <select name="moto_id" required>
        <?php foreach ($motos as $m): ?>
            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation'] . ' - ' . $m['modele']) ?></option>
        <?php endforeach; ?>
    </select>
    <br>

    <label>Livreur</label>
    <select name="livreur_id" required>
        <?php foreach ($livreurs as $l): ?>
            <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nom'] . ' ' . $l['prenom']) ?></option>
        <?php endforeach; ?>
    </select>
<br>
    <label>Trajet (Depot -> Zone)</label>
    <select name="trajet_id" required>
        <?php foreach ($trajets as $tr): ?>
            <option value="<?= $tr['id'] ?>"><?= htmlspecialchars($tr['depot'] . ' -> ' . $tr['zone'] . ' (' . $tr['distance_km'] . ' km)') ?></option>
        <?php endforeach; ?>
    </select>
<br>
    <label>Date et heure de debut</label>
    <input type="datetime-local" name="date_debut" required>
<br>
    <label>Date et heure de fin</label>
    <input type="datetime-local" name="date_fin" required>
<br>
    <label>Montant recette (Ar)</label>
    <input type="number" step="0.01" name="montant_recette" required>
<br>
    <label>Montant carburant (Ar)</label>
    <input type="number" step="0.01" name="montant_carburant" required>
<br>
    <button type="submit">Enregistrer la tournee</button>
</form>
