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
                <i class="bi bi-people-fill me-2" style="color: var(--primary-color); font-size: 1.15rem;"></i>
                Liste des adhérents
            </span>
            <a href="<?= App::url('/adherents/create') ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="bi bi-person-plus me-1"></i>Nouvel adhérent
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($adherents)): ?>
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun adhérent inscrit.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table dash-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Salle</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($adherents as $adherent): ?>
                                <tr>
                                    <td class="ps-4"><span class="session-id"><?= htmlspecialchars($adherent->getIdAdherent()) ?></span></td>
                                    <td><strong><?= htmlspecialchars($adherent->getNomComplet()) ?></strong></td>
                                    <td><?= htmlspecialchars($adherent->getEmail()) ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($salles[$adherent->getIdSalle()] ?? $adherent->getIdSalle()) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= App::url('/adherents/edit/' . urlencode($adherent->getIdAdherent())) ?>"
                                           class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= App::url('/adherents/delete/' . urlencode($adherent->getIdAdherent())) ?>"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Supprimer cet adhérent ?');">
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