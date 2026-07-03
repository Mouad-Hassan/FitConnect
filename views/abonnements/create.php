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
                    <h1 class="h5 mb-0"><i class="bi bi-calendar-plus me-2"></i>Nouvel abonnement</h1>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= App::url('/abonnements/store') ?>" method="POST">
                        <div class="mb-3">
                            <label for="id_adherent" class="form-label">Adhérent *</label>
                            <select class="form-select" id="id_adherent" name="id_adherent" required>
                                <option value="">-- Sélectionner un adhérent --</option>
                                <?php foreach ($adherents as $adherent): ?>
                                    <option value="<?= htmlspecialchars($adherent->getIdAdherent()) ?>"
                                        <?= (isset($_POST['id_adherent']) && $_POST['id_adherent'] === $adherent->getIdAdherent()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($adherent->getNomComplet()) ?>
                                        (<?= htmlspecialchars($adherent->getEmail()) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="type_abonnement" class="form-label">Type d'abonnement *</label>
                            <select class="form-select" id="type_abonnement" name="type_abonnement" required>
                                <option value="">-- Sélectionner --</option>
                                <?php foreach ($types as $type): ?>
                                    <option value="<?= $type ?>"
                                        <?= (isset($_POST['type_abonnement']) && $_POST['type_abonnement'] === $type) ? 'selected' : '' ?>>
                                        <?= ucfirst($type) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">La date de fin est calculée automatiquement.</div>
                        </div>

                        <div class="mb-4">
                            <label for="date_debut" class="form-label">Date de début *</label>
                            <input type="date" class="form-control" id="date_debut" name="date_debut"
                                   value="<?= htmlspecialchars($_POST['date_debut'] ?? date('Y-m-d')) ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Créer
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