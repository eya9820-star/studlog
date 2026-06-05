<!DOCTYPE html>
<html>
<head>
    <title>Demander une visite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Demander une visite pour : <?php echo htmlspecialchars($logement['titre']); ?></h2>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Date de visite :</label>
        <input type="date" name="date_visite" class="form-control mb-3"
               min="<?php echo date('Y-m-d'); ?>" required>

        <label>Heure de visite :</label>
        <input type="time" name="heure_visite" class="form-control mb-3" required>

        <button type="submit" class="btn btn-success">Envoyer la demande</button>
        <a href="../public/dashboard_etudiant.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

</body>
</html>