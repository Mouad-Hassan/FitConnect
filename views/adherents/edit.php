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
                    <h1 class="h5 mb-0"><i class="bi bi-pencil me-2"></i>Modifier l'adhérent</h1>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= App::url('/adherents/update/' . urlencode($adherent->getIdAdherent())) ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom" class="form-label">Nom *</label>
                                <input type="text" class="form-control" id="nom" name="nom"
                                       value="<?= htmlspecialchars($_POST['nom'] ?? $adherent->getNom()) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prenom" class="form-label">Prénom *</label>
                                <input type="text" class="form-control" id="prenom" name="prenom"
                                       value="<?= htmlspecialchars($_POST['prenom'] ?? $adherent->getPrenom()) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= htmlspecialchars($_POST['email'] ?? $adherent->getEmail()) ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="id_salle" class="form-label">Salle d'inscription *</label>
                            <select class="form-select" id="id_salle" name="id_salle" required>
                                <?php foreach ($salles as $idSalle => $nomSalle): ?>
                                    <option value="<?= $idSalle ?>"
                                        <?= (($_POST['id_salle'] ?? $adherent->getIdSalle()) === $idSalle) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($nomSalle) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer
                            </button>
                            <a href="<?= App::url('/adherents') ?>" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
