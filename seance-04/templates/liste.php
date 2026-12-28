<h1>Équipements</h1>

<form method="get" action="<?= e(url('/equipements')) ?>" class="mb-3">
    <input class="form-control mb-2" type="text" name="q" placeholder="Rechercher une désignation..." value="<?= e($q) ?>">
    <select class="form-select mb-2" name="etat">
        <option value="">Tous les états</option>
        <option value="Disponible" <?= $etat === 'Disponible' ? 'selected' : '' ?> >Disponible</option>
        <option value="Prêté" <?= $etat === 'Prêté' ? 'selected' : '' ?> >Prêté</option>
        <option value="En panne" <?= $etat === 'En panne' ? 'selected' : '' ?> >En panne</option>
    </select>
    <button class="btn btn-primary" type="submit">Rechercher</button>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($equipements as $equipement): ?>
            <tr>
                <td><?= e($equipement['reference']) ?></td>
                <td><?= e($equipement['designation']) ?></td>
                <td class="<?= e(classe_etat($equipement['etat'], 'table')) ?>"><?= e($equipement['etat']) ?></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $equipement['id'])) ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>

        <?php if (count($equipements) === 0): ?>
            <tr>
                <td colspan="4">Aucun équipement trouvé.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>