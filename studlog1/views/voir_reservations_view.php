<!DOCTYPE html>
<html>
<head>
<title>Réservations</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<h2>Réservations pour le logement #<?php echo $logement_id; ?></h2>

<?php if (count($reservations) > 0): ?>
<table class="table table-bordered">
<tr><th>Étudiant</th><th>Date</th><th>Heure</th><th>Statut</th></tr>
<?php foreach ($reservations as $r): ?>
<tr>
    <td><?php echo htmlspecialchars($r['nom'] . " " . $r['prenom']); ?></td>
    <td><?php echo $r['date_visite']; ?></td>
    <td><?php echo $r['heure_visite']; ?></td>
    <td><?php echo $r['statut']; ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p>Aucune réservation pour ce logement.</p>
<?php endif; ?>

<a href="../public/dashboard_locateur.php" class="btn btn-secondary">Retour</a>
</div>
</body>
</html>