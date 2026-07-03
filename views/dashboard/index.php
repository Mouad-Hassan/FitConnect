<?php declare(strict_types=1);
use FitConnect\Config\App;
?>
<?php require __DIR__ . '/../partials/header.php'; ?>
<?php require __DIR__ . '/../partials/nav.php'; ?>

<style>
    /* ── Hero Banner ─────────────────────────── */
    .dash-hero {
        background: linear-gradient(135deg, #000000 0%, #1a0009 60%, #CB2957 100%);
        border-radius: 20px;
        padding: 2.5rem 2.8rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .dash-hero::before {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 220px;
        height: 220px;
        background: rgba(203,41,87,.15);
        border-radius: 50%;
    }
    .dash-hero::after {
        content: '';
        position: absolute;
        right: 60px;
        bottom: -60px;
        width: 150px;
        height: 150px;
        background: rgba(203,41,87,.1);
        border-radius: 50%;
    }
    .dash-hero-title { color: #fff; font-size: 1.9rem; font-weight: 800; letter-spacing: -0.5px; }
    .dash-hero-subtitle { color: rgba(255,255,255,.55); font-size: .92rem; }
    .dash-hero-date {
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.15);
        color: rgba(255,255,255,.85);
        border-radius: 50px;
        padding: .4rem 1.1rem;
        font-size: .82rem;
        backdrop-filter: blur(4px);
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    /* ── Stat Cards ──────────────────────────── */
    .stat-card {
        border-radius: 18px !important;
        border: 1px solid rgba(255,255,255,.6) !important;
        background: rgba(255,255,255,.82) !important;
        backdrop-filter: blur(14px) saturate(180%) !important;
        -webkit-backdrop-filter: blur(14px) saturate(180%) !important;
        box-shadow: 0 4px 24px rgba(0,0,0,.05) !important;
        transition: transform .22s ease, box-shadow .22s ease !important;
        overflow: hidden;
        position: relative;
    }
    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #CB2957, #6d0028);
        border-radius: 18px 0 0 18px;
    }
    .stat-card:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 12px 32px rgba(203,41,87,.12) !important;
    }
    .stat-label {
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .1em;
        color: #999;
        font-weight: 700;
        margin-bottom: .3rem;
    }
    .stat-value {
        font-size: 2.4rem;
        font-weight: 800;
        color: #111;
        line-height: 1;
        letter-spacing: -1px;
    }
    .stat-icon-box {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        background: rgba(203,41,87,.08);
        border: 1px solid rgba(203,41,87,.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #CB2957;
        flex-shrink: 0;
    }

    /* ── Rank rows ───────────────────────────── */
    .rank-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .75rem 1rem;
        border-radius: 12px;
        background: rgba(255,255,255,.6);
        border: 1px solid rgba(0,0,0,.04);
        transition: background .15s ease;
    }
    .rank-row:hover { background: rgba(203,41,87,.04); }
    .rank-badge {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-size: .78rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .rank-1 { background: #111; color: #fff; }
    .rank-2 { background: #555; color: #fff; }
    .rank-3 { background: #aaa; color: #fff; }
    .rank-other { background: #f0f0f0; color: #666; border: 1px solid #ddd; }
    .rank-count {
        background: rgba(203,41,87,.1);
        color: #CB2957;
        border: 1px solid rgba(203,41,87,.2);
        font-weight: 600;
        font-size: .78rem;
        padding: .25rem .75rem;
        border-radius: 50px;
    }

    .activity-pill {
        font-size: .82rem;
        font-weight: 600;
        color: #222;
    }
    .empty-state { color: #bbb; }
    .empty-state i { font-size: 2.5rem; }
</style>

<div class="container py-4">
    <?php require __DIR__ . '/../partials/flash.php'; ?>

    <!-- ── Hero Banner ─────────────────────────────────────── -->
    <div class="dash-hero mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3" style="position:relative;z-index:1;">
            <div>
                <div class="dash-hero-title mb-1">
                    Bonjour, FitConnect&nbsp;👋
                </div>
                <div class="dash-hero-subtitle">
                    Vue d'ensemble du réseau — 4 salles · <?= $stats['total_adherents'] ?> membres actifs
                </div>
            </div>
            <div class="dash-hero-date">
                <i class="bi bi-calendar3"></i>
                <?= date('l d M Y') ?>
            </div>
        </div>
    </div>

    <!-- ── Statistiques ────────────────────────────────────── -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Adhérents inscrits</div>
                        <div class="stat-value"><?= $stats['total_adherents'] ?></div>
                    </div>
                    <div class="stat-icon-box">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Séances enregistrées</div>
                        <div class="stat-value"><?= $stats['total_seances'] ?></div>
                    </div>
                    <div class="stat-icon-box">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0">
                <div class="card-body p-4 d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <div class="stat-label">Abonnements actifs</div>
                        <div class="stat-value"><?= $stats['total_abonnements'] ?></div>
                    </div>
                    <div class="stat-icon-box">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Panels ──────────────────────────────────────────── -->
    <div class="row g-3">

        <!-- Top Adhérents -->
        <div class="col-lg-5">
            <div class="card panel-card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-trophy-fill" style="color:#CB2957;"></i>
                    <span class="panel-title">Top Adhérents</span>
                </div>
                <div class="card-body p-3 d-flex flex-column gap-2">
                    <?php if (empty($topAdherents)): ?>
                        <div class="text-center py-5 empty-state">
                            <i class="bi bi-inbox d-block mb-2"></i>
                            <small>Aucune séance enregistrée</small>
                        </div>
                    <?php else: ?>
                        <?php foreach ($topAdherents as $idx => $adherent):
                            $rc = match($idx) { 0=>'rank-1', 1=>'rank-2', 2=>'rank-3', default=>'rank-other' };
                        ?>
                        <div class="rank-row">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rank-badge <?= $rc ?>"><?= $idx+1 ?></span>
                                <span class="fw-semibold text-dark" style="font-size:.9rem;">
                                    <?= htmlspecialchars($adherent['nom']) ?>
                                </span>
                            </div>
                            <span class="rank-count">
                                <?= $adherent['count'] ?> séance<?= $adherent['count']>1?'s':'' ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Séances récentes -->
        <div class="col-lg-7">
            <div class="card panel-card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history" style="color:#CB2957;"></i>
                        <span class="panel-title">Séances Récentes</span>
                    </div>
                    <a href="<?= App::url('/seances') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size:.8rem;">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($recentSeances)): ?>
                        <div class="text-center py-5 empty-state">
                            <i class="bi bi-inbox d-block mb-2"></i>
                            <small>Aucune séance récente</small>
                        </div>
                    <?php else: ?>
                        <table class="table dash-table mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Activité</th>
                                    <th>Durée</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSeances as $seance): ?>
                                <tr>
                                    <td><span class="session-id"><?= htmlspecialchars($seance->getIdSeance()) ?></span></td>
                                    <td><span class="activity-pill"><?= htmlspecialchars($seance->getTypeActivite()) ?></span></td>
                                    <td><span class="duration-badge"><?= $seance->getDureeFormatee() ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
