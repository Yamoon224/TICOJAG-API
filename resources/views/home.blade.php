<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API Guinée Football Clubs</title>
    <meta name="description" content="API REST du portail Jaguar Académie Guinée et Club Atlético de Colèah.">
    <link rel="icon" href="{{ asset('images/jag-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0d0d3b;
            --navy-2: #1b1b4f;
            --yellow: #fcc22b;
            --jag: #cc0000;
            --atl: #f5b800;
            --ok: #2fa968;
            --ko: #e5493a;
            --ink: #0c0e11;
            --muted: #6b6f73;
            --line: #e4e3df;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: #fff;
            background-color: #15153f;
            background-image:
                radial-gradient(ellipse 60% 40% at 12% 0%, rgba(204, 0, 0, .28), transparent 70%),
                radial-gradient(ellipse 55% 35% at 100% 100%, rgba(245, 184, 0, .22), transparent 70%),
                radial-gradient(rgba(255, 255, 255, .07) 1px, transparent 1.2px),
                repeating-linear-gradient(135deg, rgba(255, 255, 255, .025) 0 2px, transparent 2px 28px);
            background-size: auto, auto, 26px 26px, auto;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        .display { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; letter-spacing: -.01em; }

        /* Top bar */
        .topbar { background: var(--navy); }
        .topbar-in { max-width: 1200px; margin: 0 auto; padding: 0 24px; height: 64px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { height: 40px; width: auto; }
        .brand span { font-family: 'Barlow Condensed', sans-serif; font-weight: 900; font-size: 22px; text-transform: uppercase; letter-spacing: .01em; }
        .pill { display: inline-flex; align-items: center; gap: 8px; border-radius: 999px; padding: 8px 16px; font-size: 13px; font-weight: 700; background: #1b2a6b; }
        .dot { width: 9px; height: 9px; border-radius: 50%; background: var(--ok); box-shadow: 0 0 0 4px rgba(47, 169, 104, .25); }
        .dot.ko { background: var(--ko); box-shadow: 0 0 0 4px rgba(229, 73, 58, .25); }
        .stripe { height: 8px; background: linear-gradient(90deg, var(--jag) 50%, var(--atl) 50%); }

        /* Hero */
        .hero { max-width: 1200px; margin: 0 auto; padding: 72px 24px 56px; text-align: center; }
        .logos { display: flex; align-items: center; justify-content: center; gap: 20px; margin-bottom: 32px; }
        .logos img { width: 76px; height: 76px; border-radius: 50%; object-fit: cover; background: rgba(255, 255, 255, .08); box-shadow: 0 0 0 2px rgba(255, 255, 255, .25); }
        .logos img.fgf { border-radius: 0; box-shadow: none; background: none; object-fit: contain; }
        h1 { font-size: clamp(44px, 9vw, 112px); line-height: .92; font-weight: 900; text-wrap: balance; }
        h1 em { font-style: normal; color: var(--yellow); }
        .lead { margin: 24px auto 0; max-width: 640px; color: rgba(255, 255, 255, .75); font-size: 18px; line-height: 1.6; }
        .actions { margin-top: 36px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
        .btn { display: inline-flex; align-items: center; gap: 8px; border-radius: 10px; padding: 14px 28px; font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; transition: filter .15s, background .15s; }
        .btn-primary { background: var(--yellow); color: var(--navy); }
        .btn-primary:hover { filter: brightness(.95); }
        .btn-ghost { background: rgba(255, 255, 255, .1); }
        .btn-ghost:hover { background: rgba(255, 255, 255, .2); }

        /* Panel */
        .panel { max-width: 1200px; margin: 0 auto 24px; background: #fff; color: var(--ink); border-radius: 28px; padding: 48px 40px; }
        @media (max-width: 640px) { .panel { margin: 0 12px 24px; padding: 32px 20px; border-radius: 22px; } .topbar .pill { display: none; } }
        .title { text-align: center; font-family: 'Barlow Condensed', sans-serif; font-weight: 900; text-transform: uppercase; font-size: clamp(32px, 5vw, 48px); line-height: 1; margin-bottom: 32px; }

        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        @media (max-width: 760px) { .stats { grid-template-columns: repeat(2, 1fr); } }
        .stat { border-radius: 18px; background: var(--navy-2); color: #fff; padding: 24px 16px; text-align: center; position: relative; overflow: hidden; }
        .stat::before { content: ''; position: absolute; inset: 0 0 auto 0; height: 3px; background: repeating-linear-gradient(90deg, var(--yellow) 0 3px, transparent 3px 7px); opacity: .8; }
        .stat b { display: block; font-family: 'Barlow Condensed', sans-serif; font-weight: 900; font-size: 56px; line-height: 1; color: var(--yellow); }
        .stat span { display: block; margin-top: 8px; font-size: 12px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: rgba(255, 255, 255, .7); }

        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        @media (max-width: 900px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) { .grid { grid-template-columns: 1fr; } }
        .card { border: 1px solid var(--line); border-radius: 18px; padding: 22px; transition: box-shadow .2s, transform .2s; }
        .card:hover { box-shadow: 0 12px 30px rgba(13, 13, 59, .12); transform: translateY(-2px); }
        .card h3 { font-family: 'Barlow Condensed', sans-serif; font-weight: 900; text-transform: uppercase; font-size: 24px; line-height: 1; margin-bottom: 10px; }
        .card h3::before { content: ''; display: inline-block; width: 9px; height: 9px; background: var(--yellow); margin-right: 8px; }
        .card code { display: block; font-family: ui-monospace, 'SFMono-Regular', Menlo, monospace; font-size: 12.5px; line-height: 1.7; color: var(--muted); word-break: break-word; }

        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; }
        @media (max-width: 760px) { .two { grid-template-columns: 1fr; } }
        .box { border-radius: 18px; background: #f5f5f3; padding: 24px; }
        .box h4 { font-family: 'Barlow Condensed', sans-serif; font-weight: 900; text-transform: uppercase; font-size: 22px; margin-bottom: 10px; }
        .box p { color: var(--muted); font-size: 14px; line-height: 1.65; }
        .url { margin-top: 12px; display: block; background: var(--navy); color: #fff; border-radius: 10px; padding: 11px 14px; font-family: ui-monospace, Menlo, monospace; font-size: 13px; overflow-x: auto; white-space: nowrap; }

        footer { max-width: 1200px; margin: 0 auto; padding: 32px 24px 48px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; font-size: 13px; color: rgba(255, 255, 255, .6); }
        footer b { color: #fff; }
    </style>
</head>
<body>
    <header>
        <div class="topbar">
            <div class="topbar-in">
                <a href="{{ url('/') }}" class="brand">
                    <img src="{{ asset('images/FGF-Logo.png') }}" alt="FGF">
                    <span>Guinée Football Clubs</span>
                </a>
                <span class="pill">
                    <span class="dot {{ $database ? '' : 'ko' }}"></span>
                    {{ $database ? 'Service opérationnel' : 'Base de données indisponible' }} · {{ $version }}
                </span>
            </div>
        </div>
        <div class="stripe"></div>
    </header>

    <main>
        <section class="hero">
            <div class="logos">
                <img src="{{ asset('images/jag-logo.png') }}" alt="Jaguar Académie Guinée">
                <img class="fgf" src="{{ asset('images/FGF-Logo.png') }}" alt="FGF" style="height:76px;width:auto">
                <img src="{{ asset('images/atletico-logo.png') }}" alt="Club Atlético de Colèah">
            </div>
            <h1 class="display">API <em>Guinée</em> Football Clubs</h1>
            <p class="lead">
                Actualités, calendrier, résultats, classements, billetterie, boutique, joueurs et palmarès
                de la Jaguar Académie Guinée et du Club Atlético de Colèah.
            </p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ $docsUrl }}">Documentation Swagger &rarr;</a>
                <a class="btn btn-ghost" href="{{ $frontendUrl }}">Voir le site</a>
                <a class="btn btn-ghost" href="{{ $adminUrl }}">Espace admin</a>
            </div>
        </section>

        <section class="panel">
            <h2 class="title">En chiffres</h2>
            <div class="stats">
                <div class="stat"><b>{{ $stats['clubs'] }}</b><span>Clubs</span></div>
                <div class="stat"><b>{{ $stats['players'] }}</b><span>Joueurs</span></div>
                <div class="stat"><b>{{ $stats['matches'] }}</b><span>Matchs</span></div>
                <div class="stat"><b>{{ $stats['news'] }}</b><span>Actualités</span></div>
            </div>
        </section>

        <section class="panel">
            <h2 class="title">Ressources de l'API</h2>
            <div class="grid">
                @foreach ($groups as [$name, $routes])
                    <div class="card">
                        <h3>{{ $name }}</h3>
                        <code>{{ $routes }}</code>
                    </div>
                @endforeach
            </div>

            <div class="two">
                <div class="box">
                    <h4>URL de base</h4>
                    <p>Toutes les routes de lecture sont publiques et renvoient du JSON.</p>
                    <code class="url">{{ $apiUrl }}</code>
                </div>
                <div class="box">
                    <h4>Authentification</h4>
                    <p>Les routes d'écriture exigent un token Sanctum administrateur, obtenu via <b>POST /auth/login</b> puis envoyé en <b>Bearer</b>.</p>
                    <code class="url">{{ $specUrl }}</code>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p><b>&copy; {{ date('Y') }} Guinée Football Clubs</b> — Tous droits réservés</p>
        <p>Conakry, Guinée · API {{ $version }}</p>
    </footer>
</body>
</html>
