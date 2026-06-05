<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stud'Log | Location Étudiante en Tunisie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1341b0;
            --accent: #f97316;
            --dark: #0f172a;
            --light-bg: #f8faff;
            --card-bg: #ffffff;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light-bg);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 22px;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }
        .nav-btn-login {
            border: 1.5px solid var(--border);
            color: var(--dark);
            border-radius: 10px;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all .2s;
        }
        .nav-btn-login:hover { border-color: var(--primary); color: var(--primary); }
        .nav-btn-signup {
            background: var(--primary);
            color: white;
            border-radius: 10px;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
        }
        .nav-btn-signup:hover { background: var(--primary-dark); color: white; }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1a56db 100%);
            min-height: 580px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1600') center/cover no-repeat;
            opacity: 0.12;
        }
        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        .hero-blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(249,115,22,0.15) 0%, transparent 70%);
            right: -100px;
            top: -100px;
            border-radius: 50%;
        }
        .hero-blob2 {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(26,86,219,0.3) 0%, transparent 70%);
            left: -50px;
            bottom: -50px;
            border-radius: 50%;
        }
        .hero-content { position: relative; z-index: 2; }
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            padding: 6px 16px;
            font-size: 13px;
            color: rgba(255,255,255,0.85);
            margin-bottom: 24px;
            backdrop-filter: blur(8px);
        }
        .hero-eyebrow span { color: #f97316; font-weight: 600; }
        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(36px, 5vw, 62px);
            font-weight: 800;
            color: white;
            line-height: 1.08;
            letter-spacing: -1.5px;
            margin-bottom: 20px;
        }
        .hero h1 .highlight {
            background: linear-gradient(135deg, #f97316, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p {
            font-size: 17px;
            color: rgba(255,255,255,0.7);
            margin-bottom: 36px;
            font-weight: 300;
            line-height: 1.7;
            max-width: 540px;
        }

        /* ── SEARCH BAR ── */
        .search-wrap {
            background: white;
            border-radius: 16px;
            padding: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 580px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .search-wrap input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 15px;
            padding: 10px 14px;
            color: var(--dark);
            background: transparent;
            font-family: 'DM Sans', sans-serif;
        }
        .search-wrap input::placeholder { color: #aaa; }
        .search-wrap button[type="submit"] {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s;
            font-family: 'DM Sans', sans-serif;
        }
        .search-wrap button[type="submit"]:hover { background: var(--primary-dark); }
        .search-wrap .clear-btn {
            background: none;
            border: none;
            color: #aaa;
            font-size: 18px;
            cursor: pointer;
            padding: 0 6px;
        }
        .search-hints {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }
        .search-hint-tag {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8);
            border-radius: 50px;
            padding: 4px 14px;
            font-size: 12px;
            cursor: pointer;
            transition: all .2s;
        }
        .search-hint-tag:hover { background: rgba(255,255,255,0.22); }

        /* ── STATS HERO ── */
        .hero-stats {
            display: flex;
            gap: 36px;
            margin-top: 36px;
            flex-wrap: wrap;
        }
        .hero-stat-item { color: white; }
        .hero-stat-number {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }
        .hero-stat-label {
            font-size: 12px;
            color: rgba(255,255,255,0.55);
            margin-top: 4px;
        }
        .hero-stat-divider {
            width: 1px;
            background: rgba(255,255,255,0.15);
            align-self: stretch;
        }

        /* ── STATS BAND ── */
        .stats-band {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 28px 0;
        }
        .stat-card {
            text-align: center;
            padding: 0 24px;
        }
        .stat-card + .stat-card {
            border-left: 1px solid var(--border);
        }
        .stat-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }
        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
        }
        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ── FEATURES ── */
        .section-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(26px, 3vw, 36px);
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.15;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
        }
        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px 24px;
            transition: all .25s;
        }
        .feature-card:hover {
            border-color: var(--primary);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(26,86,219,0.1);
        }
        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }
        .feature-card h6 {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .feature-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ── LOGEMENT CARDS ── */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .logement-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: all .25s;
            cursor: pointer;
            position: relative;
            height: 100%;
        }
        .logement-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.12);
            border-color: transparent;
        }
        .logement-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }
        .card-img-placeholder {
            height: 210px;
            background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            gap: 8px;
            font-size: 13px;
        }
        .card-img-placeholder i { font-size: 32px; }
        .card-body { padding: 18px; }
        .badge-prix {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--primary);
            color: white;
            border-radius: 8px;
            padding: 4px 12px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .card-title {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 6px;
            line-height: 1.3;
        }
        .card-desc {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }
        .card-footer-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            border-top: 1px solid var(--border);
            background: #f8faff;
        }
        .card-loc {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .card-action {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* overlay */
        .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15,23,42,0.9), rgba(26,86,219,0.85));
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .25s;
            border-radius: 20px;
            gap: 10px;
            text-align: center;
            padding: 20px;
        }
        .logement-card:hover .card-overlay { opacity: 1; }
        .card-overlay .lock { font-size: 40px; }
        .card-overlay strong { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 700; }
        .card-overlay span { font-size: 13px; opacity: .75; }
        .card-overlay .btn-overlay {
            background: white;
            color: var(--primary);
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            margin-top: 8px;
        }

        /* filter tag */
        .filter-tag {
            background: #dbeafe;
            color: var(--primary);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .filter-tag a { color: var(--primary); text-decoration: none; font-weight: 700; }

        /* empty state */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #94a3b8;
        }
        .empty-state .icon { font-size: 64px; margin-bottom: 16px; }

        /* ── HOW IT WORKS ── */
        .how-section {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            color: white;
            border-radius: 28px;
            padding: 60px 48px;
            position: relative;
            overflow: hidden;
        }
        .how-section::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(249,115,22,0.2), transparent 70%);
            border-radius: 50%;
        }
        .how-step {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            position: relative;
            z-index: 1;
        }
        .step-num {
            min-width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 18px;
        }
        .step-content h6 {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 4px;
        }
        .step-content p {
            font-size: 13px;
            opacity: .65;
            line-height: 1.6;
        }

        /* ── TESTIMONIALS ── */
        .testimonial-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px 24px;
        }
        .testimonial-card .stars { color: #f59e0b; font-size: 14px; margin-bottom: 12px; }
        .testimonial-card p {
            font-size: 14px;
            line-height: 1.7;
            color: #334155;
            margin-bottom: 16px;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .author-avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }
        .author-name { font-size: 14px; font-weight: 600; }
        .author-meta { font-size: 12px; color: var(--text-muted); }

        /* ── CTA ── */
        .cta-section {
            background: var(--primary);
            border-radius: 28px;
            padding: 60px 48px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at top, rgba(255,255,255,0.1), transparent 60%);
        }
        .cta-section h2 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(24px, 3vw, 38px);
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
            position: relative;
        }
        .cta-section p {
            opacity: .8;
            font-size: 16px;
            margin-bottom: 32px;
            position: relative;
        }
        .btn-cta-white {
            background: white;
            color: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            transition: all .2s;
            display: inline-block;
            position: relative;
        }
        .btn-cta-white:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); color: var(--primary); }
        .btn-cta-ghost {
            background: transparent;
            color: white;
            border: 1.5px solid rgba(255,255,255,0.4);
            border-radius: 12px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all .2s;
            display: inline-block;
            position: relative;
        }
        .btn-cta-ghost:hover { background: rgba(255,255,255,0.1); color: white; }

        /* ── FOOTER ── */
        footer {
            background: var(--dark);
            color: rgba(255,255,255,0.6);
            padding: 48px 0 28px;
        }
        .footer-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: white;
            margin-bottom: 8px;
        }
        .footer-tagline { font-size: 14px; margin-bottom: 24px; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 8px; }
        .footer-links a { color: rgba(255,255,255,0.5); text-decoration: none; font-size: 14px; transition: color .2s; }
        .footer-links a:hover { color: white; }
        .footer-heading { font-family: 'Syne', sans-serif; font-weight: 700; color: white; font-size: 14px; margin-bottom: 16px; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 24px; margin-top: 40px; }
        .footer-badge {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            padding: 4px 12px;
            font-size: 12px;
        }

        /* ── MODAL ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }
        .modal-box {
            background: white;
            max-width: 400px;
            width: 92%;
            border-radius: 24px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 32px 80px rgba(0,0,0,0.35);
            animation: modalIn .3s ease;
        }
        @keyframes modalIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-icon { font-size: 56px; margin-bottom: 12px; }
        .modal-box h5 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 20px; margin-bottom: 8px; }
        .modal-box p { font-size: 14px; color: var(--text-muted); margin-bottom: 28px; line-height: 1.7; }
        .btn-modal-primary {
            display: block;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            margin-bottom: 10px;
            transition: background .2s;
        }
        .btn-modal-primary:hover { background: var(--primary-dark); color: white; }
        .btn-modal-outline {
            display: block;
            background: transparent;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            margin-bottom: 10px;
            transition: all .2s;
        }
        .btn-modal-outline:hover { background: #dbeafe; }
        .btn-modal-ghost {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 13px;
            cursor: pointer;
            width: 100%;
            padding: 8px;
        }
        .btn-modal-ghost:hover { color: var(--dark); }

        /* animations */
        @keyframes fadeUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .fade-up { animation: fadeUp .6s ease both; }
        .delay-1 { animation-delay: .1s; }
        .delay-2 { animation-delay: .2s; }
        .delay-3 { animation-delay: .3s; }
        .delay-4 { animation-delay: .4s; }

        .badge-new {
            background: #dcfce7;
            color: #16a34a;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }
    </style>
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏠 Stud'Log</a>
        <div class="ms-auto d-flex gap-2 align-items-center">
            <a href="login.html" class="nav-btn-login">Se connecter</a>
            <a href="public/register.php" class="nav-btn-signup">S'inscrire</a>
        </div>
    </div>
</nav>

<!-- ── HERO ── -->
<section class="hero py-5">
    <div class="hero-grid"></div>
    <div class="hero-blob"></div>
    <div class="hero-blob2"></div>
    <div class="container hero-content">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-eyebrow fade-up">
                    <i class="bi bi-geo-alt-fill"></i>
                    Partout en <span>Tunisie</span>
                </div>
                <h1 class="fade-up delay-1">
                    Trouvez votre<br>
                    <span class="highlight">logement étudiant</span><br>
                    idéal
                </h1>
                <p class="fade-up delay-2">
                    Des centaines d'annonces vérifiées à Tunis, Manouba, Ariana et partout en Tunisie. Simple, rapide et sécurisé.
                </p>

                <!-- Search -->
                <form method="GET" action="index.php" id="searchForm" class="fade-up delay-3">
                    <div class="search-wrap">
                        <i class="bi bi-search" style="color:#94a3b8; padding-left:8px; font-size:16px;"></i>
                        <input
                            type="text"
                            name="q"
                            id="searchInput"
                            placeholder="Lieu, prix, ou mot-clé..."
                            value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                            autocomplete="off"
                        >
                        <?php if (!empty($_GET['q'])): ?>
                            <button type="button" class="clear-btn" onclick="clearSearch()">✕</button>
                        <?php endif; ?>
                        <button type="submit"><i class="bi bi-search"></i> Rechercher</button>
                    </div>
                    <div class="search-hints">
                        <span class="search-hint-tag" onclick="fillSearch('Manouba')">📍 Manouba</span>
                        <span class="search-hint-tag" onclick="fillSearch('Ariana')">📍 Ariana</span>
                        <span class="search-hint-tag" onclick="fillSearch('Bardo')">📍 Le Bardo</span>
                        <span class="search-hint-tag" onclick="fillSearch('500')">💰 &lt; 500 DT</span>
                        <span class="search-hint-tag" onclick="fillSearch('meublé')">🛋 Meublé</span>
                    </div>
                </form>

                <div class="hero-stats fade-up delay-4">
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">500+</div>
                        <div class="hero-stat-label">Annonces actives</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">12</div>
                        <div class="hero-stat-label">Gouvernorats</div>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">2K+</div>
                        <div class="hero-stat-label">Étudiants logés</div>
                    </div>
                </div>
            </div>

            <!-- Right side image cards -->
            <div class="col-lg-5 d-none d-lg-block">
                <div style="position:relative; height:400px;">
                    <div style="position:absolute; top:0; right:0; width:260px; height:200px; border-radius:20px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,0.4); border:3px solid rgba(255,255,255,0.15);">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600" style="width:100%;height:100%;object-fit:cover;" alt="">
                        <div style="position:absolute;bottom:12px;left:12px;background:rgba(0,0,0,0.6);color:white;border-radius:8px;padding:6px 12px;font-size:12px;font-weight:600;">500 DT / mois</div>
                    </div>
                    <div style="position:absolute; bottom:0; left:0; width:220px; height:180px; border-radius:20px; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,0.4); border:3px solid rgba(255,255,255,0.15);">
                        <img src="https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600" style="width:100%;height:100%;object-fit:cover;" alt="">
                        <div style="position:absolute;bottom:12px;left:12px;background:rgba(0,0,0,0.6);color:white;border-radius:8px;padding:6px 12px;font-size:12px;font-weight:600;">350 DT / mois</div>
                    </div>
                    <div style="position:absolute; top:40%; left:30%; transform:translate(-50%,-50%); background:white; border-radius:16px; padding:14px 18px; box-shadow:0 12px 40px rgba(0,0,0,0.3); white-space:nowrap;">
                        <div style="font-size:12px;color:#64748b;margin-bottom:2px;">✅ Disponible maintenant</div>
                        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:14px;">Studio INSAT</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── STATS BAND ── -->
<div class="stats-band">
    <div class="container">
        <div class="row g-0 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">🏠</div>
                    <div class="stat-num">500+</div>
                    <div class="stat-label">Logements listés</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">👨‍🎓</div>
                    <div class="stat-num">2 000+</div>
                    <div class="stat-label">Étudiants inscrits</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">📍</div>
                    <div class="stat-num">12</div>
                    <div class="stat-label">Gouvernorats couverts</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-num">4.8</div>
                    <div class="stat-label">Note moyenne</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── MAIN LISTINGS ── -->
<main class="container my-5">

<?php
include __DIR__ . "/config/connexion_base.php";
require_once __DIR__ . "/models/Logement.php";
$bdd = $GLOBALS['bdd'];

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$logementModel = new Logement($bdd);

if (!empty($q)) {
    $result = $logementModel->search($q);
} else {
    $result = $logementModel->getAll();
}
$total = count($result);
?>

    <?php if (!empty($q)): ?>
    <div class="mb-3 d-flex align-items-center gap-3 flex-wrap">
        <span class="filter-tag">
            <i class="bi bi-search"></i> "<?php echo htmlspecialchars($q); ?>"
            <a href="index.php" title="Effacer">✕</a>
        </span>
        <span class="text-muted" style="font-size:13px;">
            <?php echo $total; ?> résultat<?php echo $total > 1 ? 's' : ''; ?> trouvé<?php echo $total > 1 ? 's' : ''; ?>
        </span>
    </div>
    <?php endif; ?>

    <div class="section-header">
        <div>
            <div class="section-label"><?php echo empty($q) ? 'Annonces récentes' : 'Résultats'; ?></div>
            <h2 class="section-title mb-0">
                <?php echo empty($q) ? 'Dernières annonces' : 'Résultats de recherche'; ?>
            </h2>
        </div>
        <?php if (!empty($q)): ?>
            <a href="index.php" class="btn btn-sm btn-outline-secondary" style="border-radius:10px;">← Toutes les annonces</a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
    <?php if ($total === 0): ?>
        <div class="empty-state col-12">
            <div class="icon">🔍</div>
            <h5 style="font-family:'Syne',sans-serif;font-weight:700;">Aucun logement trouvé</h5>
            <p class="text-muted">pour "<?php echo htmlspecialchars($q); ?>" — essayez un autre terme.</p>
            <a href="index.php" class="btn btn-primary mt-3" style="border-radius:12px;padding:10px 24px;font-weight:600;">Voir toutes les annonces</a>
        </div>

    <?php else: ?>
        <?php foreach ($result as $row): ?>
        <div class="col-md-6 col-lg-4">
            <div class="logement-card" onclick="showLoginModal()">
                <div class="card-overlay">
                    <div class="lock">🔒</div>
                    <strong>Connexion requise</strong>
                    <span>Pour contacter le locateur</span>
                    <button class="btn-overlay">Se connecter</button>
                </div>

                <?php if (!empty($row['image'])): ?>
                    <img src="/studlog1/images/<?php echo htmlspecialchars($row['image']); ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600'"
                         alt="<?php echo htmlspecialchars($row['titre']); ?>">
                <?php else: ?>
                    <div class="card-img-placeholder">
                        <i class="bi bi-image"></i>
                        <span>Pas d'image</span>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <span class="badge-prix">
                        <i class="bi bi-tag-fill" style="font-size:11px;"></i>
                        <?php echo htmlspecialchars($row['prix']); ?> DT / mois
                    </span>
                    <h5 class="card-title"><?php echo htmlspecialchars($row['titre']); ?></h5>
                    <p class="card-desc">
                        <?php
                            $desc = htmlspecialchars($row['description']);
                            echo mb_strlen($desc) > 95 ? mb_substr($desc, 0, 95).'…' : $desc;
                        ?>
                    </p>
                </div>
                <div class="card-footer-bar">
                    <span class="card-loc"><i class="bi bi-geo-alt"></i> Tunisie</span>
                    <span class="card-action">Voir <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</main>

<!-- ── FEATURES ── -->
<section class="container mb-5">
    <div class="text-center mb-5">
        <div class="section-label">Pourquoi nous choisir</div>
        <h2 class="section-title">Tout ce dont vous avez besoin</h2>
    </div>
    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon" style="background:#dbeafe;">🔍</div>
            <h6>Recherche intelligente</h6>
            <p>Filtrez par ville, prix ou type de logement en quelques secondes.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#dcfce7;">✅</div>
            <h6>Annonces vérifiées</h6>
            <p>Chaque annonce est contrôlée pour vous garantir des logements réels.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fef9c3;">💬</div>
            <h6>Contact direct</h6>
            <p>Échangez directement avec le propriétaire, sans intermédiaire.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#fce7f3;">🎓</div>
            <h6>Pour les étudiants</h6>
            <p>Une plateforme pensée spécialement pour les besoins des étudiants tunisiens.</p>
        </div>
    </div>
</section>

<!-- ── HOW IT WORKS ── -->
<section class="container mb-5">
    <div class="how-section">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" style="position:relative;z-index:1;">
                <div class="section-label" style="color:#f97316;">Comment ça marche</div>
                <h2 class="section-title" style="color:white;margin-bottom:16px;">Logé en 3 étapes simples</h2>
                <p style="color:rgba(255,255,255,0.6);font-size:15px;line-height:1.7;">
                    Stud'Log rend la recherche de logement étudiant simple et sans stress.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-4" style="position:relative;z-index:1;">
                    <div class="how-step">
                        <div class="step-num">01</div>
                        <div class="step-content">
                            <h6>Créez votre compte</h6>
                            <p>Inscrivez-vous gratuitement en tant qu'étudiant ou locateur en quelques secondes.</p>
                        </div>
                    </div>
                    <div class="how-step">
                        <div class="step-num">02</div>
                        <div class="step-content">
                            <h6>Recherchez votre logement</h6>
                            <p>Parcourez les annonces, filtrez par lieu ou budget et trouvez le logement qui vous convient.</p>
                        </div>
                    </div>
                    <div class="how-step">
                        <div class="step-num">03</div>
                        <div class="step-content">
                            <h6>Contactez le propriétaire</h6>
                            <p>Envoyez une demande de visite directement depuis la plateforme. C'est aussi simple que ça.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── TESTIMONIALS ── -->
<section class="container mb-5">
    <div class="text-center mb-5">
        <div class="section-label">Témoignages</div>
        <h2 class="section-title">Ce que disent nos étudiants</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"J'ai trouvé mon studio près de l'INSAT en moins d'une semaine. La plateforme est vraiment intuitive et les annonces sont fiables."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">AM</div>
                    <div>
                        <div class="author-name">Ahmed M.</div>
                        <div class="author-meta">Étudiant à l'INSAT, Tunis</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p>"En tant que locateur, j'ai pu poster mon annonce en 5 minutes et recevoir des demandes dès le lendemain. Parfait !"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">SB</div>
                    <div>
                        <div class="author-name">Sarra B.</div>
                        <div class="author-meta">Propriétaire à Manouba</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card">
                <div class="stars">★★★★☆</div>
                <p>"Très bonne expérience ! J'ai pu comparer plusieurs logements et choisir celui qui correspondait à mon budget facilement."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">RK</div>
                    <div>
                        <div class="author-name">Rania K.</div>
                        <div class="author-meta">Étudiante à l'ENIT, Tunis</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── CTA ── -->
<section class="container mb-5">
    <div class="cta-section">
        <h2>Prêt à trouver votre logement ?</h2>
        <p>Rejoignez des milliers d'étudiants qui ont trouvé leur chez-soi via Stud'Log.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap" style="position:relative;">
            <a href="public/register.php" class="btn-cta-white">Créer un compte gratuit</a>
            <a href="login.html" class="btn-cta-ghost">Se connecter</a>
        </div>
    </div>
</section>

<!-- ── FOOTER ── -->
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand">🏠 Stud'Log</div>
                <div class="footer-tagline">La plateforme de logement étudiant en Tunisie.</div>
                <span class="footer-badge">🇹🇳 Made in Tunisia</span>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Plateforme</div>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="login.html">Connexion</a></li>
                    <li><a href="public/register.php">S'inscrire</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Villes</div>
                <ul class="footer-links">
                    <li><a href="index.php?q=Tunis">Tunis</a></li>
                    <li><a href="index.php?q=Manouba">Manouba</a></li>
                    <li><a href="index.php?q=Ariana">Ariana</a></li>
                    <li><a href="index.php?q=Bardo">Le Bardo</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Budgets</div>
                <ul class="footer-links">
                    <li><a href="index.php?q=300">Moins de 300 DT</a></li>
                    <li><a href="index.php?q=500">Moins de 500 DT</a></li>
                    <li><a href="index.php?q=meublé">Meublé</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex justify-content-between flex-wrap gap-2">
            <span style="font-size:13px;">© 2026 Stud'Log — Tous droits réservés</span>
            <span style="font-size:13px;">Plateforme de logement étudiant en Tunisie</span>
        </div>
    </div>
</footer>

<!-- ── MODAL ── -->
<div id="loginModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-icon">🔒</div>
        <h5>Connexion requise</h5>
        <p>Pour contacter le propriétaire ou demander une visite, vous devez vous connecter à votre compte.</p>
        <a href="login.html" class="btn-modal-primary">Se connecter</a>
        <a href="public/register.php" class="btn-modal-outline">Créer un compte gratuit</a>
        <button onclick="closeLoginModal()" class="btn-modal-ghost">Continuer à naviguer</button>
    </div>
</div>

<script>
function showLoginModal() {
    document.getElementById('loginModal').style.display = 'flex';
}
function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
}
function clearSearch() {
    document.getElementById('searchInput').value = '';
    document.getElementById('searchForm').submit();
}
function fillSearch(term) {
    document.getElementById('searchInput').value = term;
    document.getElementById('searchForm').submit();
}
document.getElementById('loginModal').addEventListener('click', function(e) {
    if (e.target === this) closeLoginModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLoginModal();
});
</script>

</body>
</html>