<!DOCTYPE html>
<html>
<head>
    <title>Publier un logement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Publier un nouveau logement</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="titre" class="form-control mb-3" placeholder="Titre" required>
        <textarea name="description" class="form-control mb-3" placeholder="Description" required></textarea>
        <input type="number" name="prix" class="form-control mb-3" placeholder="Prix (DT)" required>
        <label class="mb-1">Image du logement :</label>
        <input type="file" name="image" class="form-control mb-3" accept="image/*">
        <button type="submit" class="btn btn-success">Publier</button>
        <a href="../public/dashboard_locateur.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>