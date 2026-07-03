<?php declare(strict_types=1);
use FitConnect\Config\App;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/nav.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h1 class="h5 mb-0"><i class="bi bi-pencil me-2"></i>Modifier l'abonnement</h1>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= App::url('/abonnements/update/' . urlencode($abonnement->getIdAbonnement())) ?>" method="POST">
                        <!-- L'adhérent est fixé (non modifiable : contrainte RG) -->
                        <div class="mb-3">
                            <label class="form-label">Adhérent</label>
                            <input type="hidden" name="id_adherent"
                                   value="<?= htmlspecialchars($abonnement->getIdAdherent()) ?>">
                            <?php
                                $adherentConcerne = null;
                                foreach ($adherents as $a) {
                                    if ($a->getIdAdherent() === $abonnement->getIdAdherent()) {
                                        $adherentConcerne = $a;
                                        break;
                                    }
                                }
                            ?>
                            <input type="text" class="form-control bg-light" readonly
                                   value="<?= htmlspecialchars($adherentConcerne?->getNomComplet() ?? $abonnement->getIdAdherent()) ?>">
                        </div>

                        <div class="mb-3">
                            <label for="type_abonnement" class="form-label">Type d'abonnement *</label>
                            <select class="form-select" id="type_abonnement" name="type_abonnement" required>
                                <?php foreach ($types as $type): ?>
                                    <option value="<?= $type ?>"
                                        <?= (($_POST['type_abonnement'] ?? $abonnement->getTypeAbonnement()) === $type) ? 'selected' : '' ?>>
                                        <?= ucfirst($type) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="date_debut" class="form-label">Date de début *</label>
                            <input type="date" class="form-control" id="date_debut" name="date_debut"
                                   value="<?= htmlspecialchars($_POST['date_debut'] ?? $abonnement->getDateDebut()->format('Y-m-d')) ?>" required>
                            <div class="form-text">La date de fin sera recalculée selon le type.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer
                            </button>
                            <a href="<?= App::url('/abonnements') ?>" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
