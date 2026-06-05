<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin — Stud'Log</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
body { background: #f4f6f9; }
.stat-card { border-radius: 16px; padding: 20px; color: white; }
</style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="#">🔑 Stud'Log — Admin</a>
        <span class="text-muted">Bonjour <strong><?php echo htmlspecialchars($_SESSION['nom']); ?></strong></span>
        <a href="../login.html" class="btn btn-outline-danger btn-sm ms-3">Déconnexion</a>
    </div>
</nav>

<div class="container pb-5">

    <!-- Statistiques -->
    <h5 class="fw-semibold mb-3">Tableau de bord</h5>
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#4e73df;">
                <div style="font-size:28px;font-weight:700;"><?php echo $nb_etudiants; ?></div>
                <div>Étudiants</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#1cc88a;">
                <div style="font-size:28px;font-weight:700;"><?php echo $nb_locateurs; ?></div>
                <div>Locateurs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#f6c23e;">
                <div style="font-size:28px;font-weight:700;"><?php echo $nb_logements; ?></div>
                <div>Logements</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background:#e74a3b;">
                <div style="font-size:28px;font-weight:700;"><?php echo $nb_reservations; ?></div>
                <div>Réservations</div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
                <h6>Réservations par mois</h6>
                <canvas id="chartMois" role="img" aria-label="Réservations par mois"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3">
                <h6>Top 5 logements les plus réservés</h6>
                <canvas id="chartTop" role="img" aria-label="Top logements"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabs navigation -->
    <ul class="nav nav-tabs mb-3" id="adminTabs">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#tab-users">👥 Utilisateurs</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-logements">🏠 Logements</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#tab-reservations">📅 Réservations</a>
        </li>
    </ul>

    <div class="tab-content">

        <!-- TAB UTILISATEURS -->
        <div class="tab-pane fade show active" id="tab-users">
            <div class="card shadow-sm border-0 p-3">
                <h6 class="mb-3">Gestion des utilisateurs</h6>
                <table class="table table-hover table-bordered align-middle" style="font-size:14px;">
                    <thead class="table-dark">
                        <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Faculté</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['nom'] . ' ' . $u['prenom']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td>
                            <?php
                            $badges = ['etudiant'=>'primary','locateur'=>'success','admin'=>'danger'];
                            $b = $badges[$u['role']] ?? 'secondary';
                            echo "<span class='badge bg-$b'>{$u['role']}</span>";
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($u['faculte'] ?? '—'); ?></td>
                        <td>
                            <?php if ($u['role'] !== 'admin'): ?>
                            <a href="?delete_user=<?php echo $u['id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer ?')">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB LOGEMENTS -->
        <div class="tab-pane fade" id="tab-logements">
            <div class="card shadow-sm border-0 p-3">
                <h6 class="mb-3">Gestion des logements</h6>
                <table class="table table-hover table-bordered align-middle" style="font-size:14px;">
                    <thead class="table-dark">
                        <tr><th>Titre</th><th>Prix</th><th>Description</th><th>Locateur</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($logements as $l): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($l['titre']); ?></td>
                        <td><?php echo htmlspecialchars($l['prix']); ?> DT</td>
                        <td style="max-width:200px;"><?php echo htmlspecialchars(mb_substr($l['description'], 0, 60)) . '...'; ?></td>
                        <td><?php echo htmlspecialchars($l['nom_locateur'] ?? '—'); ?></td>
                        <td>
                            <a href="?delete_logement=<?php echo $l['id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer ce logement ?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB RESERVATIONS -->
        <div class="tab-pane fade" id="tab-reservations">
            <div class="card shadow-sm border-0 p-3">
                <h6 class="mb-3">Gestion des réservations</h6>
                <table class="table table-hover table-bordered align-middle" style="font-size:14px;">
                    <thead class="table-dark">
                        <tr><th>Étudiant</th><th>Logement</th><th>Date</th><th>Heure</th><th>Statut</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['nom_etudiant'] ?? '—'); ?></td>
                        <td><?php echo htmlspecialchars($r['titre_logement'] ?? '—'); ?></td>
                        <td><?php echo $r['date_visite']; ?></td>
                        <td><?php echo $r['heure_visite']; ?></td>
                        <td><span class="badge bg-warning text-dark"><?php echo $r['statut'] ?? 'en attente'; ?></span></td>
                        <td>
                            <a href="?delete_reservation=<?php echo $r['id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer cette réservation ?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const moisLabels = <?php echo json_encode(array_column(array_reverse($reserv_mois), 'mois')); ?>;
const moisData   = <?php echo json_encode(array_column(array_reverse($reserv_mois), 'nb')); ?>;
new Chart(document.getElementById('chartMois'), {
    type: 'bar',
    data: { labels: moisLabels, datasets: [{ label: 'Réservations', data: moisData, backgroundColor: '#4e73df' }] },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

const topLabels = <?php echo json_encode(array_column($top_logements, 'titre')); ?>;
const topData   = <?php echo json_encode(array_column($top_logements, 'nb')); ?>;
new Chart(document.getElementById('chartTop'), {
    type: 'doughnut',
    data: { labels: topLabels, datasets: [{ data: topData, backgroundColor: ['#4e73df','#1cc88a','#f6c23e','#e74a3b','#858796'] }] },
    options: { responsive: true }
});
</script>
</body>
</html>