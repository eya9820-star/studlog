<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur — Stud'Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh;">
<div class="card shadow p-4 text-center" style="max-width:380px; width:100%; border-radius:20px;">
    <div style="font-size:48px;">❌</div>
    <h5 class="mt-3"><?php echo htmlspecialchars($error); ?></h5>
    <a href="../login.html" class="btn btn-primary mt-3">Réessayer</a>
</div>
</body>
</html>