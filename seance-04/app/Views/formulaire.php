<h1>Nouveau prêt</h1>

<?php if (count($erreurs) > 0): ?>
    <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul>
            <?php foreach ($erreurs as $message): ?>
                <li><?= e($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('/prets/nouveau')) ?>">
    <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input class="form-control" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input class="form-control" id="email" name="email" type="email" value="<?= e($valeurs['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
            <option value="">Choisir un équipement</option>
            <?php foreach ($equipements as $equipement): ?>
                <option value="<?= (int) $equipement['id'] ?>" <?= (string) $equipement['id'] === (string) $valeurs['equipement'] ? 'selected' : '' ?> >
                    <?= e($equipement['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row mb-3">
        <div class="col">    
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input class="form-control" id="date_sortie" name="date_sortie" type="date" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input class="form-control" id="date_retour" name="date_retour" type="date" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <button class="btn btn-primary mb-3" type="submit">Enregistrer le prêt</button>
</form>