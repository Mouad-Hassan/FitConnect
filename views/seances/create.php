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
                    <h1 class="h5 mb-0"><i class="bi bi-lightning me-2 text-warning"></i>Nouvelle séance</h1>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= App::url('/seances/store') ?>" method="POST">
                        <div class="mb-3">
                            <label for="id_adherent" class="form-label">Adhérent *</label>
                            <select class="form-select" id="id_adherent" name="id_adherent" required>
                                <option value="">-- Sélectionner un adhérent --</option>
                                <?php foreach ($adherents as $adherent): ?>
                                    <option value="<?= htmlspecialchars($adherent->getIdAdherent()) ?>"
                                        <?= (isset($_POST['id_adherent']) && $_POST['id_adherent'] === $adherent->getIdAdherent()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($adherent->getNomComplet()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_salle" class="form-label">Salle *</label>
                            <select class="form-select" id="id_salle" name="id_salle" required>
                                <option value="">-- Sélectionner une salle --</option>
                                <?php foreach ($salles as $idSalle => $nomSalle): ?>
                                    <option value="<?= $idSalle ?>"
                                        <?= (isset($_POST['id_salle']) && $_POST['id_salle'] === $idSalle) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($nomSalle) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="type_activite" class="form-label">Type d'activité *</label>
                            <select class="form-select" id="type_activite" name="type_activite" required>
                                <option value="">-- Sélectionner une activité --</option>
                                <?php
                                $activites = ['Musculation','Cardio','Yoga','Pilates','CrossFit','Natation','Boxe','Cyclisme','Stretching','Arts martiaux','HIIT','Zumba'];
                                foreach ($activites as $act):
                                    $sel = (isset($_POST['type_activite']) && $_POST['type_activite'] === $act) ? 'selected' : '';
                                ?>
                                <option value="<?= $act ?>" <?= $sel ?>><?= $act ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="duree" class="form-label">Durée (HH:MM) *</label>
                            <input type="time" class="form-control" id="duree" name="duree"
                                   value="<?= htmlspecialchars($_POST['duree'] ?? '01:00') ?>" required>
                            <div class="form-text">Format : heures:minutes (ex: 01:30 = 1h30)</div>
                        </div>

                        <div class="mb-4">
                            <label for="equipement" class="form-label">Équipement utilisé <span class="text-muted">(optionnel)</span></label>
                            <select class="form-select" id="equipement" name="equipement">
                                <option value="">-- Aucun équipement --</option>
                                <?php
                                $equipements = ['Haltères','Barre olympique','Tapis de course','Vélo elliptique','Vélo stationnaire','Câbles / Poulie','Banc de musculation','Kettlebell','Corde à sauter','Tapis de sol','Bandes élastiques','Machines guidées','Poids libres','Rameur'];
                                foreach ($equipements as $eq):
                                    $sel = (isset($_POST['equipement']) && $_POST['equipement'] === $eq) ? 'selected' : '';
                                ?>
                                <option value="<?= htmlspecialchars($eq) ?>" <?= $sel ?>><?= htmlspecialchars($eq) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-dark">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer
                            </button>
                            <a href="<?= App::url('/seances') ?>" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
