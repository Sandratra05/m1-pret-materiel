<a href="<?= e(url('/equipements')) ?>" class="link-body-emphasis" >← Retour à la liste</a>

<div class="card mb-3" style="width: 18rem;">
    <div class="card-body">
        <h5 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            <p style="color: <?= classe_etat($equipement['etat'], 'text') ?>"> <?= $equipement['etat'] ?></p>
        </h5>
        <h6 class="card-subtitle mb-2 text-body-secondary">Salle B12 · acheté en 2023</h6>
        <?php if ($equipement['etat'] == 'Disponible') { ?>
            <a class="btn btn-primary"
                href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>">Emprunter</a>
        <?php } ?>
        <p>Historique des prêts</p>
        <ul>
            <?php if (count($historique) === 0) { ?>
                <p>Aucun prêt pour cet équipement.</p>
            <?php } else { ?>
                <?php foreach ($historique as $histo) { ?>
                    <li><?= e($histo['emprunteur']) ?> · <?= e($histo['date_sortie']) ?> →
                        <?= ($histo['date_retour_effective'] != NULL) ? e($histo['date_retour_effective']) : 'Non retourné' ?>
                        <?php if (empty($histo['date_retour_effective'])) { ?>
                            <form method="post" action="<?= e(url('/prets/' . (int) $histo['id'] . '/retour')) ?>" class="d-inline">
                                <button class="btn btn-sm btn-success" type="submit">Enregistrer le retour</button>
                            </form>
                        <?php } ?>
                    </li>
                <?php } ?>
            <?php } ?>
        </ul>
    </div>
</div>