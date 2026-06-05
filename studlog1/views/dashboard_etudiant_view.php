<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Étudiant — Stud'Log</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f4f6f9; }
.card-img-top { height: 200px; object-fit: cover; }
.profil-card {
    background: linear-gradient(135deg, #4e73df, #224abe);
    border-radius: 20px; color: white;
    padding: 24px; margin-bottom: 28px;
    position: relative; overflow: hidden;
}
.profil-card::before {
    content: ""; position: absolute;
    top: -40px; right: -40px;
    width: 160px; height: 160px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.profil-avatar {
    width: 64px; height: 64px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; margin-bottom: 12px;
}
.profil-nom   { font-size: 20px; font-weight: 700; margin: 0; }
.profil-fac   { font-size: 13px; opacity: .85; margin-top: 4px; }
.profil-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    border-radius: 20px; padding: 3px 12px;
    font-size: 12px; margin-top: 8px;
}
.btn-edit-profil {
    position: absolute; top: 20px; right: 20px;
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.4);
    color: white; border-radius: 10px;
    padding: 6px 14px; font-size: 13px;
    cursor: pointer; transition: background .2s;
}
.btn-edit-profil:hover { background: rgba(255,255,255,0.35); }
.modal-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.5); z-index: 9999;
    align-items: center; justify-content: center;
}
.modal-overlay.open { display: flex; }
.modal-box {
    background: white; border-radius: 20px;
    padding: 32px; width: 90%; max-width: 400px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
}
.modal-box h5 { font-weight: 700; margin-bottom: 20px; }
.chat-box {
    background: #f8f9fa; border-radius: 12px;
    padding: 12px; max-height: 260px; overflow-y: auto;
    border: 1px solid #dee2e6;
    display: flex; flex-direction: column; gap: 8px;
}
.msg-wrapper-right { display: flex; justify-content: flex-end; }
.msg-wrapper-left  { display: flex; justify-content: flex-start; flex-direction: column; }
.bubble {
    padding: 8px 14px; border-radius: 18px;
    max-width: 78%; font-size: 14px;
    word-break: break-word; line-height: 1.4;
}
.bubble-sent     { background: #4e73df; color: #fff; border-bottom-right-radius: 4px; }
.bubble-received { background: #e9ecef; color: #333; border-bottom-left-radius: 4px; }
.msg-name { font-size: 11px; color: #888; margin-bottom: 3px; margin-left: 4px; }
.msg-time { font-size: 10px; color: #aaa; margin-top: 2px; }
.chat-toggle-btn {
    cursor: pointer; padding: 8px 12px;
    background: #f0f4ff; border-radius: 10px;
    border: 1px solid #d0dcff; transition: background .2s;
}
.chat-toggle-btn:hover { background: #e0eaff; }
.navbar-brand { font-weight: 700; color: #4e73df !important; }
.toast-success {
    position: fixed; top: 20px; right: 20px;
    background: #198754; color: white;
    padding: 12px 20px; border-radius: 12px;
    font-size: 14px; z-index: 9999;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    animation: fadeOut 3s forwards;
}
@keyframes fadeOut {
    0%   { opacity: 1; }
    70%  { opacity: 1; }
    100% { opacity: 0; visibility: hidden; }
}
</style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">🏠 Stud'Log</a>
        <a href="../login.html" class="btn btn-outline-danger btn-sm">Déconnexion</a>
    </div>
</nav>

<?php if (isset($_GET['profil']) && $_GET['profil'] === 'ok'): ?>
    <div class="toast-success">✅ Profil mis à jour avec succès !</div>
<?php endif; ?>

<div class="container pb-5">

    <!-- CARTE PROFIL -->
    <div class="profil-card">
        <button class="btn-edit-profil" onclick="openProfil()">✏️ Modifier mon profil</button>
        <div class="profil-avatar">🎓</div>
        <p class="profil-nom"><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></p>
        <p class="profil-fac">
            <?php if (!empty($etudiant['faculte'])): ?>
                🏛️ <?php echo htmlspecialchars($etudiant['faculte']); ?>
            <?php else: ?>
                🏛️ <em style="opacity:.7;">Faculté non renseignée</em>
            <?php endif; ?>
        </p>
        <span class="profil-badge">Étudiant</span>
    </div>

    <!-- MES RESERVATIONS -->
    <?php if (count($mes_reservations) > 0): ?>
    <div class="card shadow-sm border-0 p-3 mb-4">
        <h5 class="mb-3">📅 Mes demandes de visite</h5>
        <table class="table table-bordered table-sm" style="font-size:13px;">
            <thead class="table-dark">
                <tr>
                    <th>Logement</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($mes_reservations as $res): ?>
            <tr>
                <td><?php echo htmlspecialchars($res['titre_logement']); ?></td>
                <td><?php echo $res['date_visite']; ?></td>
                <td><?php echo $res['heure_visite']; ?></td>
                <td>
                    <?php
                    $statut = $res['statut'] ?? 'en attente';
                    if ($statut === 'acceptée') {
                        echo "<span class='badge bg-success'>✅ Acceptée</span>";
                    } elseif ($statut === 'refusée') {
                        echo "<span class='badge bg-danger'>❌ Refusée</span>";
                    } else {
                        echo "<span class='badge bg-warning text-dark'>⏳ En attente</span>";
                    }
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <!-- BARRE DE RECHERCHE -->
    <div class="card shadow-sm border-0 p-3 mb-4">
        <form method="GET" action="../public/dashboard_etudiant.php" class="d-flex gap-2 align-items-center">
            <input type="text" name="q" class="form-control"
                   placeholder="🔍 Rechercher par titre, description ou prix..."
                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                   autocomplete="off" style="border-radius:10px;">
            <button type="submit" class="btn btn-primary" style="border-radius:10px; white-space:nowrap;">
                Rechercher
            </button>
            <?php if (!empty($q)): ?>
                <a href="../public/dashboard_etudiant.php" class="btn btn-outline-secondary" style="border-radius:10px; white-space:nowrap;">
                    ✕ Effacer
                </a>
            <?php endif; ?>
        </form>
        <?php if (!empty($q)): ?>
            <div class="mt-2" style="font-size:13px; color:#888;">
                <?php $total = count($logements); ?>
                <?php echo $total; ?> résultat<?php echo $total > 1 ? 's' : ''; ?> pour
                "<strong><?php echo htmlspecialchars($q); ?></strong>"
            </div>
        <?php endif; ?>
    </div>

    <h5 class="mb-4 fw-semibold">
        📋 <?php echo empty($q) ? 'Logements disponibles' : 'Résultats de recherche'; ?>
    </h5>

    <?php if (count($logements) === 0): ?>
        <div class="text-center py-5 text-muted">
            <div style="font-size:52px;">🔍</div>
            <h5 class="mt-3">Aucun logement trouvé pour "<?php echo htmlspecialchars($q); ?>"</h5>
            <a href="../public/dashboard_etudiant.php" class="btn btn-primary mt-2">Voir tous les logements</a>
        </div>
    <?php else: ?>

    <div class="row g-4">
    <?php foreach ($logements as $row):
        $logement_id = $row['id'];
        $locateur_id = $row['id_locateur'];

        $req_msgs = $bdd->prepare("
            SELECT messages.*, users.nom, users.prenom
            FROM messages
            JOIN users ON messages.sender_id = users.id
            WHERE messages.logement_id = ?
              AND (messages.sender_id = ? OR messages.receiver_id = ?)
            ORDER BY messages.date_envoi ASC
        ");
        $req_msgs->execute(array($logement_id, $user_id, $user_id));
        $msgs      = $req_msgs->fetchAll();
        $msg_count = count($msgs);
    ?>

    <div class="col-md-4" id="logement-<?php echo $logement_id; ?>">
    <div class="card h-100 shadow-sm border-0">

        <?php if (!empty($row['image'])): ?>
            <img src="/studlog1/images/<?php echo htmlspecialchars($row['image']); ?>"
                 class="card-img-top"
                 onerror="this.src='https://via.placeholder.com/400x200?text=Pas+d+image'">
        <?php else: ?>
            <div class="card-img-top bg-light d-flex align-items-center justify-content-center text-muted">
                Pas d'image
            </div>
        <?php endif; ?>

        <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo htmlspecialchars($row['titre']); ?></h5>
            <p class="card-text text-muted flex-grow-1"><?php echo htmlspecialchars($row['description']); ?></p>
            <p class="fw-bold text-primary mb-1"><?php echo htmlspecialchars($row['prix']); ?> DT / mois</p>
            <p class="text-muted mb-3" style="font-size:13px;">
                🧑 <?php echo htmlspecialchars($row['prenom_locateur'] . ' ' . $row['nom_locateur']); ?>
            </p>

            <a href="../public/reserver.php?logement_id=<?php echo $logement_id; ?>"
               class="btn btn-success mb-3">📅 Demander une visite</a>

            <!-- MESSAGERIE -->
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2 chat-toggle-btn"
                     onclick="toggleChat(<?php echo $logement_id; ?>)">
                    <span class="fw-semibold" style="font-size:14px;">
                        💬 Contacter le locateur
                        <?php if ($msg_count > 0): ?>
                            <span class="badge bg-primary ms-1"><?php echo $msg_count; ?></span>
                        <?php endif; ?>
                    </span>
                    <span id="icon-<?php echo $logement_id; ?>">▼</span>
                </div>

                <div id="chat-<?php echo $logement_id; ?>" style="display:none;">
                    <div class="chat-box mb-2" id="chatbox-<?php echo $logement_id; ?>">
                    <?php if ($msg_count === 0): ?>
                        <p class="text-muted text-center m-auto" style="font-size:13px;">
                            Aucun message. Écrivez au locateur !
                        </p>
                    <?php else: ?>
                        <?php foreach ($msgs as $msg):
                            $is_mine = ($msg['sender_id'] == $user_id);
                            $time    = date('d/m H:i', strtotime($msg['date_envoi']));
                        ?>
                            <?php if ($is_mine): ?>
                                <div class="msg-wrapper-right">
                                    <div>
                                        <div class="bubble bubble-sent"><?php echo htmlspecialchars($msg['message']); ?></div>
                                        <div class="msg-time" style="text-align:right"><?php echo $time; ?></div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="msg-wrapper-left">
                                    <div class="msg-name">🏠 <?php echo htmlspecialchars($msg['nom'] . ' ' . $msg['prenom']); ?></div>
                                    <div class="bubble bubble-received"><?php echo htmlspecialchars($msg['message']); ?></div>
                                    <div class="msg-time" style="margin-left:4px"><?php echo $time; ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="logement_id" value="<?php echo $logement_id; ?>">
                        <input type="hidden" name="locateur_id" value="<?php echo $locateur_id; ?>">
                        <div class="input-group">
                            <input type="text" name="message" class="form-control"
                                   placeholder="Écrire un message..."
                                   style="border-radius:10px 0 0 10px; font-size:14px;" required>
                            <button class="btn btn-primary" style="border-radius:0 10px 10px 0;">➤</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <?php endforeach; ?>
    </div>

    <?php endif; ?>

</div>

<!-- MODAL MODIFIER PROFIL -->
<div class="modal-overlay" id="profilModal">
    <div class="modal-box">
        <h5>✏️ Modifier mon profil</h5>
        <form method="POST">
            <input type="hidden" name="action" value="update_profil">
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px;">Nom</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#f5f5f5; border-radius:10px 0 0 10px;">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="nom" class="form-control"
                           style="border-left:none; border-radius:0 10px 10px 0;"
                           value="<?php echo htmlspecialchars($etudiant['nom']); ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px;">Prénom</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#f5f5f5; border-radius:10px 0 0 10px;">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input type="text" name="prenom" class="form-control"
                           style="border-left:none; border-radius:0 10px 10px 0;"
                           value="<?php echo htmlspecialchars($etudiant['prenom']); ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size:13px;">Ma faculté</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:#f5f5f5; border-radius:10px 0 0 10px;">
                        <i class="bi bi-mortarboard"></i>
                    </span>
                    <input type="text" name="faculte" class="form-control"
                           style="border-left:none; border-radius:0 10px 10px 0;"
                           placeholder="Ex: FST Manouba, FSEG Tunis..."
                           value="<?php echo htmlspecialchars($etudiant['faculte'] ?? ''); ?>">
                </div>
                <small class="text-muted mt-1 d-block">
                    💡 Votre faculté sera visible par les locateurs.
                </small>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1" style="border-radius:10px;">
                    💾 Enregistrer
                </button>
                <button type="button" class="btn btn-outline-secondary" style="border-radius:10px;"
                        onclick="closeProfil()">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleChat(id) {
    const zone = document.getElementById('chat-' + id);
    const icon = document.getElementById('icon-' + id);
    const isOpen = zone.style.display === 'block';
    zone.style.display = isOpen ? 'none' : 'block';
    icon.textContent = isOpen ? '▼' : '▲';
    if (!isOpen) {
        const box = document.getElementById('chatbox-' + id);
        if (box) box.scrollTop = box.scrollHeight;
    }
}
function openProfil()  { document.getElementById('profilModal').classList.add('open'); }
function closeProfil() { document.getElementById('profilModal').classList.remove('open'); }
document.getElementById('profilModal').addEventListener('click', function(e) {
    if (e.target === this) closeProfil();
});
window.addEventListener('load', function () {
    const hash = window.location.hash;
    if (hash && hash.startsWith('#logement-')) {
        const id = hash.replace('#logement-', '');
        const zone = document.getElementById('chat-' + id);
        const icon = document.getElementById('icon-' + id);
        if (zone) {
            zone.style.display = 'block';
            if (icon) icon.textContent = '▲';
            const box = document.getElementById('chatbox-' + id);
            if (box) box.scrollTop = box.scrollHeight;
            document.getElementById('logement-' + id)?.scrollIntoView({ behavior: 'smooth' });
        }
    }
});
</script>

</body>
</html>