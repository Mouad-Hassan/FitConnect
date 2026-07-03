<?php declare(strict_types=1);
use FitConnect\Config\App;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/nav.php'; ?>

<div class="container py-4">
    <?php require __DIR__ . '/../partials/flash.php'; ?>

    <div class="card panel-card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <span class="panel-title mb-0 d-flex align-items-center">
                <i class="bi bi-lightning-charge-fill me-2" style="color: var(--primary-color); font-size: 1.15rem;"></i>
                Liste des séances
            </span>
            <a href="<?= App::url('/seances/create') ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="bi bi-plus-circle me-1"></i>Nouvelle séance
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($seances)): ?>
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucune séance enregistrée.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table dash-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Adhérent</th>
                                <th>Activité</th>
                                <th>Durée</th>
                                <th>Équipement</th>
                                <th>Salle</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($seances as $seance): ?>
                                <tr>
                                    <td class="ps-4"><span class="session-id"><?= htmlspecialchars($seance->getIdSeance()) ?></span></td>
                                    <td>
                                        <?php $a = $adherentsMap[$seance->getIdAdherent()] ?? null; ?>
                                        <strong><?= htmlspecialchars($a?->getNomComplet() ?? $seance->getIdAdherent()) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($seance->getTypeActivite()) ?></td>
                                    <td><span class="duration-badge"><?= htmlspecialchars($seance->getDureeFormatee()) ?></span></td>
                                    <td><?= htmlspecialchars($seance->getEquipement() ?? '—') ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($salles[$seance->getIdSalle()] ?? $seance->getIdSalle()) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= App::url('/seances/edit/' . urlencode($seance->getIdSeance())) ?>"
                                           class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= App::url('/seances/delete/' . urlencode($seance->getIdSeance())) ?>"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Supprimer cette séance ?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
