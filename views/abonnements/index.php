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
                <i class="bi bi-calendar-check-fill me-2" style="color: var(--primary-color); font-size: 1.15rem;"></i>
                Liste des abonnements
            </span>
            <a href="<?= App::url('/abonnements/create') ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="bi bi-calendar-plus me-1"></i>Nouvel abonnement
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($abonnements)): ?>
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun abonnement créé.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table dash-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Adhérent</th>
                                <th>Type</th>
                                <th>Période</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($abonnements as $abonnement):
                                $adherent   = $adherentsMap[$abonnement->getIdAdherent()] ?? null;
                                $badgeClass = match($abonnement->getTypeAbonnement()) {
                                    'mensuel'     => 'badge-mensuel',
                                    'trimestriel' => 'badge-trimestriel',
                                    'annuel'      => 'badge-annuel',
                                    default       => 'bg-secondary',
                                };
                            ?>
                                <tr>
                                    <td class="ps-4"><span class="session-id"><?= htmlspecialchars($abonnement->getIdAbonnement()) ?></span></td>
                                    <td><?= htmlspecialchars($adherent?->getNomComplet() ?? $abonnement->getIdAdherent()) ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= ucfirst($abonnement->getTypeAbonnement()) ?></span></td>
                                    <td>
                                        <?= $abonnement->getDateDebut()->format('d/m/Y') ?> →
                                        <?= $abonnement->getDateFin()->format('d/m/Y') ?>
                                    </td>
                                    <td>
                                        <?php if ($abonnement->estValide()): ?>
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Actif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><i class="bi bi-x-circle me-1"></i>Expiré</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= App::url('/abonnements/edit/' . urlencode($abonnement->getIdAbonnement())) ?>"
                                           class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="<?= App::url('/abonnements/delete/' . urlencode($abonnement->getIdAbonnement())) ?>"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Supprimer définitivement cet abonnement ?');">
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