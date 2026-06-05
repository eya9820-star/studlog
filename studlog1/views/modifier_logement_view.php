<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Modifier le logement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4" style="max-width:600px; margin:auto;">
        <h4 class="mb-4">✏️ Modifier le logement</h4>

        <?php if (!empty($message)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control"
                       value="<?php echo htmlspecialchars($logement['titre']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($logement['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Prix (DT / mois)</label>
                <input type="number" name="prix" class="form-control" min="1"
                       value="<?php echo htmlspecialchars($logement['prix']); ?>" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="../public/dashboard_locateur.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>