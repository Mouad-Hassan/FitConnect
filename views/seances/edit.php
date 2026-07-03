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
                    <h1 class="h5 mb-0"><i class="bi bi-pencil me-2"></i>Modifier la séance</h1>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= App::url('/seances/update/' . urlencode($seance->getIdSeance())) ?>" method="POST">
                        <div class="mb-3">
                            <label for="id_adherent" class="form-label">Adhérent *</label>
                            <select class="form-select" id="id_adherent" name="id_adherent" required>
                                <?php foreach ($adherents as $adherent): ?>
                                    <option value="<?= htmlspecialchars($adherent->getIdAdherent()) ?>"
                                        <?= (($_POST['id_adherent'] ?? $seance->getIdAdherent()) === $adherent->getIdAdherent()) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($adherent->getNomComplet()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_salle" class="form-label">Salle *</label>
                            <select class="form-select" id="id_salle" name="id_salle" required>
                                <?php foreach ($salles as $idSalle => $nomSalle): ?>
                                    <option value="<?= $idSalle ?>"
                                        <?= (($_POST['id_salle'] ?? $seance->getIdSalle()) === $idSalle) ? 'selected' : '' ?>>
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
                                $currentActivite = $_POST['type_activite'] ?? $seance->getTypeActivite();
                                foreach ($activites as $act):
                                    $sel = ($currentActivite === $act) ? 'selected' : '';
                                ?>
                                <option value="<?= $act ?>" <?= $sel ?>><?= $act ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="duree" class="form-label">Durée (HH:MM) *</label>
                            <input type="time" class="form-control" id="duree" name="duree"
                                   value="<?= htmlspecialchars($_POST['duree'] ?? substr($seance->getDuree(), 0, 5)) ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="equipement" class="form-label">Équipement utilisé <span class="text-muted">(optionnel)</span></label>
                            <select class="form-select" id="equipement" name="equipement">
                                <option value="">-- Aucun équipement --</option>
                                <?php
                                $equipements = ['Haltères','Barre olympique','Tapis de course','Vélo elliptique','Vélo stationnaire','Câbles / Poulie','Banc de musculation','Kettlebell','Corde à sauter','Tapis de sol','Bandes élastiques','Machines guidées','Poids libres','Rameur'];
                                $currentEquipement = $_POST['equipement'] ?? $seance->getEquipement() ?? '';
                                foreach ($equipements as $eq):
                                    $sel = ($currentEquipement === $eq) ? 'selected' : '';
                                ?>
                                <option value="<?= htmlspecialchars($eq) ?>" <?= $sel ?>><?= htmlspecialchars($eq) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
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
