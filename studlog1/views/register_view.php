<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Stud'Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: url('https://images.unsplash.com/photo-1560448204-e02f11c3d0e2')
                        no-repeat center center/cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.6);
        }
        .register-card {
            position: relative;
            z-index: 2;
            background: white;
            border-radius: 24px;
            padding: 36px 32px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .brand { font-size: 22px; font-weight: 700; text-align: center; margin-bottom: 4px; }
        .subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 24px; }
        .role-selector { display: flex; gap: 12px; margin-bottom: 20px; }
        .role-btn {
            flex: 1; border: 2px solid #e0e0e0; border-radius: 14px;
            padding: 14px 10px; text-align: center; cursor: pointer;
            transition: all .2s; background: #fafafa; user-select: none;
        }
        .role-btn:hover { border-color: #4e73df; background: #f0f4ff; }
        .role-btn.active { border-color: #4e73df; background: #eef2ff; color: #4e73df; }
        .role-btn .role-icon  { font-size: 28px; display: block; margin-bottom: 6px; }
        .role-btn .role-label { font-size: 13px; font-weight: 600; }
        .input-group-text {
            background: #f5f5f5; border-right: none;
            border-radius: 10px 0 0 10px !important; color: #888;
        }
        .form-control, .form-select {
            border-left: none;
            border-radius: 0 10px 10px 0 !important;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: none; border-color: #4e73df;
        }
        .input-group:focus-within .input-group-text { border-color: #4e73df; }
        .btn-register {
            background: #4e73df; border: none; border-radius: 12px; color: white;
            font-weight: 600; font-size: 15px; padding: 12px; width: 100%;
            transition: background .2s; margin-top: 6px;
        }
        .btn-register:hover { background: #2e59d9; color: white; }
        .login-link { text-align: center; font-size: 14px; margin-top: 18px; color: #888; }
        .login-link a { color: #4e73df; font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }
        .etudiant-field {
            overflow: hidden; max-height: 0; opacity: 0;
            transition: max-height .35s ease, opacity .35s ease, margin .35s ease;
            margin-bottom: 0;
        }
        .etudiant-field.visible { max-height: 110px; opacity: 1; margin-bottom: 16px; }
        #villeBadge {
            display: none;
            background: #e8f0fe; color: #4e73df;
            border-radius: 20px; padding: 4px 12px;
            font-size: 12px; font-weight: 600;
            margin-top: 6px;
        }
        #villeBadge.visible { display: inline-flex; align-items: center; gap: 5px; }
        .password-conditions {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .cond { margin-bottom: 3px; }
        .cond.ok  { color: #198754; }
        .cond.nok { color: #dc3545; }
    </style>
</head>
<body>
<div class="register-card">
    <div class="brand">🏠 Stud'Log</div>
    <div class="subtitle">Créez votre compte gratuitement</div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?> py-2 text-center"
             style="font-size:14px; border-radius:12px;">
            <?php echo $message_type === 'success' ? '✅' : '❌'; ?>
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php if ($message_type === 'success'): ?>
            <div class="text-center mb-3">
                <a href="../login.html" class="btn btn-success btn-sm px-4">Se connecter →</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <form method="POST" id="registerForm">

        <!-- Rôle -->
        <p class="mb-2" style="font-size:13px; font-weight:600; color:#555;">Je suis :</p>
        <div class="role-selector">
            <div class="role-btn <?php echo (isset($_POST['role']) && $_POST['role']=='etudiant') ? 'active' : ''; ?>"
                 id="btn-etudiant" onclick="selectRole('etudiant')">
                <span class="role-icon">🎓</span>
                <span class="role-label">Étudiant</span>
            </div>
            <div class="role-btn <?php echo (isset($_POST['role']) && $_POST['role']=='locateur') ? 'active' : ''; ?>"
                 id="btn-locateur" onclick="selectRole('locateur')">
                <span class="role-icon">🏠</span>
                <span class="role-label">Locateur</span>
            </div>
        </div>
        <input type="hidden" name="role" id="roleInput"
               value="<?php echo isset($_POST['role']) ? htmlspecialchars($_POST['role']) : ''; ?>">

        <!-- Nom -->
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nom" class="form-control" placeholder="Nom"
                   value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>" required>
        </div>

        <!-- Prénom -->
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
            <input type="text" name="prenom" class="form-control" placeholder="Prénom"
                   value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>" required>
        </div>

        <!-- Email -->
        <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Email"
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>

        <!-- Faculté (étudiant seulement) -->
        <div id="faculteGroup" class="etudiant-field <?php echo (isset($_POST['role']) && $_POST['role']=='etudiant') ? 'visible' : ''; ?>">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                <select name="faculte_id" id="faculteSelect" class="form-select">
                    <option value="">-- Choisir votre faculté --</option>
                    <?php
                    $current_ville = '';
                    foreach ($facultes as $fac):
                        if ($fac['ville'] !== $current_ville):
                            if ($current_ville !== '') echo '</optgroup>';
                            echo '<optgroup label="📍 ' . htmlspecialchars($fac['ville']) . '">';
                            $current_ville = $fac['ville'];
                        endif;
                        $selected = (isset($_POST['faculte_id']) && $_POST['faculte_id'] == $fac['id']) ? 'selected' : '';
                        echo '<option value="' . $fac['id'] . '" data-ville="' . htmlspecialchars($fac['ville']) . '" ' . $selected . '>' . htmlspecialchars($fac['nom']) . '</option>';
                    endforeach;
                    if ($current_ville !== '') echo '</optgroup>';
                    ?>
                </select>
            </div>
            <div id="villeBadge">📍 <span id="villeText"></span></div>
            <input type="hidden" name="ville" id="villeHidden"
                   value="<?php echo isset($_POST['ville']) ? htmlspecialchars($_POST['ville']) : ''; ?>">
        </div>

        <!-- Mot de passe -->
        <div class="input-group mb-1">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="passwordInput"
                   class="form-control" placeholder="Mot de passe"
                   oninput="checkPassword(this.value)" required>
            <span class="input-group-text"
                  style="border-left:none; border-radius:0 10px 10px 0 !important; cursor:pointer; background:#f5f5f5;"
                  onclick="togglePassword()">
                <i class="bi bi-eye" id="eyeIcon"></i>
            </span>
        </div>

        <!-- 2 conditions seulement -->
        <div class="password-conditions mb-3">
            <div class="cond nok" id="cond-length">❌ Au moins 8 caractères</div>
            <div class="cond nok" id="cond-number">❌ Au moins un chiffre</div>
        </div>

        <button type="submit" class="btn-register">
            <i class="bi bi-person-check"></i> Créer mon compte
        </button>
    </form>

    <div class="login-link">
        Déjà inscrit ? <a href="../login.html">Se connecter</a>
    </div>
</div>

<script>
function selectRole(role) {
    document.getElementById('roleInput').value = role;
    document.getElementById('btn-etudiant').classList.remove('active');
    document.getElementById('btn-locateur').classList.remove('active');
    document.getElementById('btn-' + role).classList.add('active');
    const faculteGroup = document.getElementById('faculteGroup');
    if (role === 'etudiant') {
        faculteGroup.classList.add('visible');
    } else {
        faculteGroup.classList.remove('visible');
        document.getElementById('faculteSelect').value = '';
        document.getElementById('villeHidden').value   = '';
        document.getElementById('villeBadge').classList.remove('visible');
    }
}

function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

function checkPassword(val) {
    // Condition 1 : longueur
    const condLength = document.getElementById('cond-length');
    if (val.length >= 8) {
        condLength.className = 'cond ok';
        condLength.innerHTML = '✅ Au moins 8 caractères';
    } else {
        condLength.className = 'cond nok';
        condLength.innerHTML = '❌ Au moins 8 caractères';
    }

    // Condition 2 : chiffre
    const condNumber = document.getElementById('cond-number');
    if (/[0-9]/.test(val)) {
        condNumber.className = 'cond ok';
        condNumber.innerHTML = '✅ Au moins un chiffre';
    } else {
        condNumber.className = 'cond nok';
        condNumber.innerHTML = '❌ Au moins un chiffre';
    }
}

document.getElementById('faculteSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const ville    = selected.getAttribute('data-ville') || '';
    document.getElementById('villeHidden').value = ville;
    const badge = document.getElementById('villeBadge');
    if (ville) {
        document.getElementById('villeText').textContent = ville;
        badge.classList.add('visible');
    } else {
        badge.classList.remove('visible');
    }
});

document.getElementById('registerForm').addEventListener('submit', function (e) {
    if (!document.getElementById('roleInput').value) {
        e.preventDefault();
        alert('Veuillez choisir votre rôle : Étudiant ou Locateur.');
        return;
    }

    const password = document.getElementById('passwordInput').value;

    if (password.length < 8) {
        e.preventDefault();
        alert('Le mot de passe doit contenir au moins 8 caractères !');
        return;
    }

    if (!/[0-9]/.test(password)) {
        e.preventDefault();
        alert('Le mot de passe doit contenir au moins un chiffre !');
        return;
    }
});
</script>
</body>
</html>