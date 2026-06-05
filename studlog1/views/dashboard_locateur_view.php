<?php $bdd = $GLOBALS['bdd']; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Locateur — Stud'Log</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f4f6f9; }
.image-container { width:100%; height:200px; overflow:hidden; border-radius:12px; }
.image-container img { width:100%; height:100%; object-fit:cover; transition:.3s; }
.image-container:hover img { transform:scale(1.05); }
.chat-section {
    background: #fff; border-radius: 12px;
    border: 1px solid #dee2e6; overflow: hidden; margin-top: 16px;
}
.chat-student-header {
    background: #f0f4ff;
    border-bottom: 1px solid #d0dcff;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}
.student-name { font-size: 14px; font-weight: 700; color: #333; }
.student-fac {
    background: #e8f0fe; color: #4e73df;
    border-radius: 20px; padding: 3px 12px;
    font-size: 12px; font-weight: 600;
    display: inline-flex; align-items: center; gap: 5px;
}
.chat-box {
    padding: 12px; max-height: 260px; overflow-y: auto;
    display: flex; flex-direction: column; gap: 8px;
    background: #f8f9fa;
}
.msg-wrapper-right { display:flex; justify-content:flex-end; }
.msg-wrapper-left  { display:flex; justify-content:flex-start; flex-direction:column; }
.bubble {
    padding: 8px 14px; border-radius: 18px;
    max-width: 78%; font-size: 14px;
    word-break: break-word; line-height: 1.4;
}
.bubble-sent     { background: #4e73df; color: #fff; border-bottom-right-radius: 4px; }
.bubble-received { background: #e9ecef; color: #333; border-bottom-left-radius: 4px; }
.msg-time { font-size: 10px; color: #aaa; margin-top: 2px; }
.reply-form { padding: 10px 12px; border-top: 1px solid #dee2e6; background: #fff; }
.navbar-brand { font-weight: 700; color: #4e73df !important; }
.reservation-section {
    background: #fff8e1;
    border: 1px solid #ffe082;
    border-radius: 12px;
    padding: 12px 16px;
    margin-top: 12px;
}
</style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">🏠 Stud'Log</a>
        <span class="text-muted d-none d-md-inline">
            Bonjour, <strong><?php echo htmlspecialchars($_SESSION['nom']); ?></strong> 👋
        </span>
        <a href="../login.html" class="btn btn-outline-danger btn-sm ms-3">Déconnexion</a>
    </div>
</nav>

<div class="container pb-5">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-semibold">Mes logements</h4>
    <a href="../public/ajouter_logement.php" class="btn btn-success">➕ Publier un logement</a>
</div>

<?php foreach ($logements as $row):
    $logement_id = $row['id'];

    // Étudiants qui ont écrit
    $stmt_etudiants = $bdd->prepare("
        SELECT DISTINCT users.id, users.nom, users.prenom, users.faculte
        FROM messages
        JOIN users ON messages.sender_id = users.id
        WHERE messages.logement_id = ?
          AND messages.sender_id != ?
          AND users.role = 'etudiant'
    ");
    $stmt_etudiants->execute(array($logement_id, $user_id));
    $etudiants    = $stmt_etudiants->fetchAll();
    $nb_etudiants = count($etudiants);

    // Réservations pour ce logement
    $stmt_res = $bdd->prepare("
        SELECT r.*, u.nom as nom_etudiant, u.prenom as prenom_etudiant
        FROM reservations r
        JOIN users u ON r.id_etudiant = u.id
        WHERE r.id_logement = ?
        ORDER BY r.date_visite, r.heure_visite
    ");
    $stmt_res->execute(array($logement_id));
    $reservations_logement = $stmt_res->fetchAll();
    $nb_reservations = count($reservations_logement);
?>

<div class="card mb-4 shadow-sm border-0 p-3" id="logement-<?php echo $logement_id; ?>">

    <div class="d-flex justify-content-between align-items-start mb-2">
        <h5 class="mb-0"><?php echo htmlspecialchars($row['titre']); ?></h5>
        <div class="d-flex gap-2">
            <a href="../public/modifier_logement.php?id=<?php echo $logement_id; ?>" class="btn btn-primary btn-sm">✏️ Modifier</a>
            <a href="?delete=<?php echo $logement_id; ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Supprimer ce logement ?')">🗑️ Supprimer</a>
        </div>
    </div>

    <?php if (!empty($row['image'])): ?>
        <div class="image-container mb-3">
            <img src="/studlog1/images/<?php echo htmlspecialchars($row['image']); ?>"
                 onerror="this.src='https://via.placeholder.com/400x200?text=Pas+d+image'">
        </div>
    <?php endif; ?>

    <p class="text-muted"><?php echo htmlspecialchars($row['description']); ?></p>
    <p class="fw-bold text-primary"><?php echo htmlspecialchars($row['prix']); ?> DT / mois</p>

    <!-- RESERVATIONS -->
    <h6 class="mt-2 mb-2">
        📅 Demandes de visite
        <?php
        $nb_attente = 0;
        foreach ($reservations_logement as $r) {
            if (($r['statut'] ?? 'en attente') === 'en attente') $nb_attente++;
        }
        if ($nb_attente > 0): ?>
            <span class="badge bg-danger"><?php echo $nb_attente; ?> en attente</span>
        <?php endif; ?>
    </h6>

    <?php if ($nb_reservations === 0): ?>
        <p class="text-muted" style="font-size:13px;">Aucune demande de visite pour ce logement.</p>
    <?php else: ?>
        <div class="reservation-section mb-3">
            <table class="table table-bordered table-sm mb-0" style="font-size:13px;">
                <thead class="table-light">
                    <tr>
                        <th>Étudiant</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($reservations_logement as $res): ?>
                <tr>
                    <td><?php echo htmlspecialchars($res['prenom_etudiant'] . ' ' . $res['nom_etudiant']); ?></td>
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
                    <td>
                        <?php if (($res['statut'] ?? 'en attente') === 'en attente'): ?>
                        <div class="d-flex gap-1">
                            <a href="?accepter=<?php echo $res['id']; ?>"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Accepter cette demande ?')">✅</a>
                            <a href="?refuser=<?php echo $res['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Refuser cette demande ?')">❌</a>
                        </div>
                        <?php else: ?>
                            <span class="text-muted" style="font-size:12px;">Traité</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- CONVERSATIONS -->
    <h6 class="mt-2 mb-2">
        💬 Conversations
        <?php if ($nb_etudiants > 0): ?>
            <span class="badge bg-primary"><?php echo $nb_etudiants; ?> étudiant(s)</span>
        <?php endif; ?>
    </h6>

    <?php if ($nb_etudiants === 0): ?>
        <p class="text-muted" style="font-size:13px;">Aucun étudiant n'a encore écrit pour ce logement.</p>
    <?php else: ?>

        <?php foreach ($etudiants as $etudiant):
            $etudiant_id = $etudiant['id'];

            $stmt_conv = $bdd->prepare("
                SELECT messages.*, users.nom, users.prenom
                FROM messages
                JOIN users ON messages.sender_id = users.id
                WHERE messages.logement_id = ?
                  AND (
                    (messages.sender_id = ? AND messages.receiver_id = ?)
                    OR
                    (messages.sender_id = ? AND messages.receiver_id = ?)
                  )
                ORDER BY messages.date_envoi ASC
            ");
            $stmt_conv->execute(array($logement_id, $etudiant_id, $user_id, $user_id, $etudiant_id));
            $conv = $stmt_conv->fetchAll();
        ?>

        <div class="chat-section mb-3">
            <div class="chat-student-header">
                <span class="student-name">
                    👤 <?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?>
                </span>
                <?php if (!empty($etudiant['faculte'])): ?>
                    <span class="student-fac">
                        🏛️ <?php echo htmlspecialchars($etudiant['faculte']); ?>
                    </span>
                <?php else: ?>
                    <span class="student-fac" style="background:#f1f1f1; color:#aaa;">
                        🏛️ Faculté non renseignée
                    </span>
                <?php endif; ?>
            </div>

            <div class="chat-box" id="chatbox-<?php echo $logement_id . '-' . $etudiant_id; ?>">
            <?php foreach ($conv as $msg):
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
                        <div class="bubble bubble-received"><?php echo htmlspecialchars($msg['message']); ?></div>
                        <div class="msg-time" style="margin-left:4px"><?php echo $time; ?></div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
            </div>

            <div class="reply-form">
                <form method="POST">
                    <input type="hidden" name="etudiant_id" value="<?php echo $etudiant_id; ?>">
                    <input type="hidden" name="logement_id" value="<?php echo $logement_id; ?>">
                    <div class="input-group">
                        <input type="text" name="reply_message" class="form-control"
                               placeholder="Répondre à <?php echo htmlspecialchars($etudiant['prenom']); ?>..."
                               style="border-radius:10px 0 0 10px; font-size:14px;" required>
                        <button class="btn btn-primary" style="border-radius:0 10px 10px 0;">➤</button>
                    </div>
                </form>
            </div>
        </div>

        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php endforeach; ?>
</div>

<script>
window.addEventListener('load', function () {
    document.querySelectorAll('.chat-box').forEach(function(box) {
        box.scrollTop = box.scrollHeight;
    });
    const hash = window.location.hash;
    if (hash && hash.startsWith('#logement-')) {
        const el = document.querySelector(hash);
        if (el) el.scrollIntoView({ behavior: 'smooth' });
    }
});
</script>

</body>
</html>