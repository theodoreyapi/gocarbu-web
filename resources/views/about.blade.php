<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos — GoCarbu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #1E293B;
            overflow-x: hidden
        }

        :root {
            --p: #FF6B35;
            --pd: #E55A26;
            --pl: #FFF0EB;
            --s: #1A1A2E;
            --ok: #10B981;
            --text: #1E293B;
            --muted: #64748B;
            --border: #E2E8F0;
            --bg: #F8FAFC
        }

        /* NAVBAR */
        .nb {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 18px 0;
            transition: .3s
        }

        .nb.sc {
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 20px rgba(0, 0, 0, .08);
            padding: 12px 0
        }

        .ni {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 32px
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none
        }

        .logo-ic {
            width: 40px;
            height: 40px;
            background: var(--p);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0
        }

        .logo-tx {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            transition: color .3s
        }

        .nb.sc .logo-tx {
            color: var(--text)
        }

        .nl {
            display: flex;
            gap: 28px;
            margin-left: auto
        }

        .nl a {
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, .85);
            transition: color .2s
        }

        .nb.sc .nl a {
            color: var(--muted)
        }

        .nl a:hover,
        .nb.sc .nl a:hover {
            color: var(--p)
        }

        .na {
            display: flex;
            gap: 9px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all .2s;
            font-family: inherit
        }

        .bp {
            background: var(--p);
            color: #fff
        }

        .bp:hover {
            background: var(--pd);
            transform: translateY(-1px)
        }

        .bo {
            border: 1.5px solid rgba(255, 255, 255, .4);
            color: #fff;
            background: transparent
        }

        .nb.sc .bo {
            border-color: var(--border);
            color: var(--text)
        }

        .blg {
            padding: 13px 26px;
            border-radius: 12px;
            font-size: 15px
        }

        /* PAGE HERO */
        .ph {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 50%, #0F3460 100%);
            padding: 140px 0 100px;
            position: relative;
            overflow: hidden
        }

        .ph-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .12
        }

        .pb1 {
            width: 500px;
            height: 500px;
            background: var(--p);
            top: -150px;
            right: -100px
        }

        .pb2 {
            width: 400px;
            height: 400px;
            background: #3B82F6;
            bottom: -100px;
            left: -100px
        }

        .ph-inner {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 24px;
            text-align: center;
            position: relative;
            z-index: 1
        }

        .ph-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 107, 53, .18);
            border: 1px solid rgba(255, 107, 53, .35);
            color: #FF8C61;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 99px;
            margin-bottom: 20px
        }

        .ph h1 {
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 18px;
            letter-spacing: -.02em
        }

        .ph h1 span {
            color: var(--p)
        }

        .ph p {
            font-size: 17px;
            color: rgba(255, 255, 255, .7);
            line-height: 1.7
        }

        /* SECTIONS */
        section {
            padding: 90px 0
        }

        .ct {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px
        }

        .sbg {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--pl);
            color: var(--p);
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 99px;
            margin-bottom: 15px;
            letter-spacing: .05em;
            text-transform: uppercase
        }

        .stl {
            font-size: clamp(26px, 4vw, 42px);
            font-weight: 900;
            color: var(--text);
            line-height: 1.15;
            margin-bottom: 14px;
            letter-spacing: -.02em
        }

        .stl span {
            color: var(--p)
        }

        .ss {
            font-size: 16px;
            color: var(--muted);
            line-height: 1.7;
            max-width: 550px
        }

        .tc {
            text-align: center
        }

        .tc .ss {
            margin: 0 auto
        }

        /* MISSION */
        .mission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            margin-top: 60px
        }

        .mission-txt p {
            font-size: 15.5px;
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 18px
        }

        .mission-txt p strong {
            color: var(--text);
            font-weight: 700
        }

        .mission-vis {
            display: flex;
            flex-direction: column;
            gap: 14px
        }

        .mv-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all .3s
        }

        .mv-card:hover {
            transform: translateX(6px);
            border-color: var(--p);
            box-shadow: 0 8px 24px rgba(255, 107, 53, .12)
        }

        .mv-ic {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0
        }

        .mv-tx h4 {
            font-size: 14.5px;
            font-weight: 700;
            margin-bottom: 3px
        }

        .mv-tx p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.5
        }

        /* STATS */
        .stats-band {
            background: var(--p);
            padding: 56px 0
        }

        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center
        }

        .stat-v {
            font-size: 44px;
            font-weight: 900;
            color: #fff;
            line-height: 1
        }

        .stat-l {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .75);
            margin-top: 6px
        }

        /* STORY */
        .story-bg {
            background: var(--bg)
        }

        .timeline {
            max-width: 700px;
            margin: 60px auto 0;
            position: relative
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--p), #3B82F6)
        }

        .tl-item {
            display: flex;
            gap: 24px;
            margin-bottom: 40px;
            position: relative
        }

        .tl-dot {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
            border: 3px solid #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1)
        }

        .tl-body {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            flex: 1
        }

        .tl-year {
            font-size: 11px;
            font-weight: 700;
            color: var(--p);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 5px
        }

        .tl-body h4 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 6px
        }

        .tl-body p {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.6
        }

        /* TEAM */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 60px
        }

        .team-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            text-align: center;
            transition: all .3s
        }

        .team-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .07)
        }

        .team-av {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 800;
            color: #fff
        }

        .team-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px
        }

        .team-role {
            font-size: 13px;
            color: var(--p);
            font-weight: 600;
            margin-bottom: 8px
        }

        .team-bio {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6
        }

        .team-links {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 14px
        }

        .team-lnk {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 14px;
            text-decoration: none;
            transition: all .2s
        }

        .team-lnk:hover {
            background: var(--pl);
            color: var(--p)
        }

        /* VALUES */
        .val-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 60px
        }

        .val-card {
            border-radius: 18px;
            padding: 28px;
            border: 1px solid var(--border);
            transition: all .3s;
            position: relative;
            overflow: hidden
        }

        .val-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--p-c, var(--p));
            transform: scaleX(0);
            transform-origin: left;
            transition: .3s
        }

        .val-card:hover::after {
            transform: scaleX(1)
        }

        .val-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, .07)
        }

        .val-ic {
            font-size: 32px;
            margin-bottom: 14px
        }

        .val-card h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px
        }

        .val-card p {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.7
        }

        /* CTA */
        .cta-sec {
            background: linear-gradient(135deg, var(--p), var(--pd));
            padding: 90px 0;
            text-align: center
        }

        .cta-sec h2 {
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 900;
            color: #fff;
            margin-bottom: 14px
        }

        .cta-sec p {
            font-size: 16px;
            color: rgba(255, 255, 255, .8);
            margin-bottom: 36px
        }

        .cta-btns {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap
        }

        .bw {
            background: #fff;
            color: var(--p)
        }

        .bw:hover {
            background: var(--pl)
        }

        .bwo {
            border: 2px solid rgba(255, 255, 255, .6);
            color: #fff;
            background: transparent
        }

        .bwo:hover {
            background: rgba(255, 255, 255, .1)
        }

        /* FOOTER */
        .ft2 {
            background: #0F172A;
            padding: 70px 0 0
        }

        .fi2 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px 60px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 50px
        }

        .fb2 p {
            font-size: 13.5px;
            color: #64748B;
            line-height: 1.7;
            margin: 14px 0 22px
        }

        .logo-tx2 {
            font-size: 18px;
            font-weight: 800;
            color: #fff
        }

        .fso {
            display: flex;
            gap: 10px
        }

        .fsb {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748B;
            font-size: 14px;
            text-decoration: none;
            transition: all .2s
        }

        .fsb:hover {
            background: var(--p);
            color: #fff;
            border-color: var(--p)
        }

        .fc2 h4 {
            font-size: 12px;
            font-weight: 700;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 18px
        }

        .fc2 ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px
        }

        .fc2 ul li a {
            text-decoration: none;
            font-size: 13.5px;
            color: #64748B;
            transition: color .2s
        }

        .fc2 ul li a:hover {
            color: var(--p)
        }

        .fbot {
            border-top: 1px solid rgba(255, 255, 255, .06);
            padding: 22px 24px;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px
        }

        .fbot p {
            font-size: 12.5px;
            color: #475569
        }

        /* RESPONSIVE */
        @media(max-width:900px) {

            .mission-grid,
            .team-grid,
            .val-grid {
                grid-template-columns: 1fr 1fr
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .fi2 {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:600px) {

            .mission-grid,
            .team-grid,
            .val-grid,
            .fi2 {
                grid-template-columns: 1fr
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .nl,
            .na {
                display: none
            }
        }
    </style>
</head>

<body>

    @include('header')

    <!-- HERO -->
    <div class="ph">
        <div class="ph-blob pb1"></div>
        <div class="ph-blob pb2"></div>
        <div class="ph-inner">
            <div class="ph-badge"><i class="fa-solid fa-heart"></i> Notre histoire</div>
            <h1>L'app automobile<br><span>née en Côte d'Ivoire</span></h1>
            <p>Nous avons créé GoCarbu pour résoudre un problème que nous vivions tous : trouver du carburant pas
                cher, garder ses documents à jour, trouver un bon garage de confiance.</p>
        </div>
    </div>

    <!-- MISSION -->
    <section>
        <div class="ct">
            <div class="mission-grid">
                <div class="mission-txt">
                    <div class="sbg"><i class="fa-solid fa-bullseye"></i> Notre mission</div>
                    <h2 class="stl">Simplifier la vie des <span>automobilistes ivoiriens</span></h2>
                    <p>En Côte d'Ivoire, plus de <strong>3 millions de véhicules</strong> circulent chaque jour.
                        Pourtant, trouver la station la moins chère, suivre ses entretiens ou renouveler ses documents à
                        temps reste un vrai casse-tête.</p>
                    <p>GoCarbu rassemble <strong>tout ce dont un conducteur a besoin</strong> en une seule
                        application : prix carburant en temps réel, carnet d'entretien numérique, alertes documents,
                        réseau de garages de confiance.</p>
                    <p>Notre ambition est simple : <strong>faire économiser du temps et de l'argent</strong> à chaque
                        automobiliste ivoirien, chaque jour.</p>
                </div>
                <div class="mission-vis">
                    <div class="mv-card">
                        <div class="mv-ic" style="background:#FFF0EB"><i class="fa-solid fa-gas-pump"
                                style="color:#FF6B35"></i></div>
                        <div class="mv-tx">
                            <h4>Prix en temps réel</h4>
                            <p>Comparez carburant dans 240+ stations partenaires</p>
                        </div>
                    </div>
                    <div class="mv-card">
                        <div class="mv-ic" style="background:#D1FAE5"><i class="fa-solid fa-file-shield"
                                style="color:#10B981"></i></div>
                        <div class="mv-tx">
                            <h4>Zéro amende</h4>
                            <p>Alertes automatiques avant expiration de vos documents</p>
                        </div>
                    </div>
                    <div class="mv-card">
                        <div class="mv-ic" style="background:#EDE9FE"><i class="fa-solid fa-wrench"
                                style="color:#8B5CF6"></i></div>
                        <div class="mv-tx">
                            <h4>Garages de confiance</h4>
                            <p>450+ garages vérifiés avec avis d'utilisateurs réels</p>
                        </div>
                    </div>
                    <div class="mv-card">
                        <div class="mv-ic" style="background:#DBEAFE"><i class="fa-solid fa-chart-line"
                                style="color:#3B82F6"></i></div>
                        <div class="mv-tx">
                            <h4>Maîtrisez vos dépenses</h4>
                            <p>Statistiques détaillées pour optimiser votre budget</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <div class="stats-band">
        <div class="stats-grid">
            <div>
                <div class="stat-v">50 000+</div>
                <div class="stat-l">Automobilistes actifs</div>
            </div>
            <div>
                <div class="stat-v">240+</div>
                <div class="stat-l">Stations partenaires</div>
            </div>
            <div>
                <div class="stat-v">450+</div>
                <div class="stat-l">Garages référencés</div>
            </div>
            <div>
                <div class="stat-v">8</div>
                <div class="stat-l">Villes couvertes</div>
            </div>
        </div>
    </div>

    <!-- HISTOIRE / TIMELINE -->
    <section class="story-bg">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-clock-rotate-left"></i> Notre parcours</div>
                <h2 class="stl">De l'idée au <span>produit</span></h2>
                <p class="ss">Une startup ivoirienne qui croit en l'innovation au service du quotidien.</p>
            </div>
            <div class="timeline">
                <div class="tl-item">
                    <div class="tl-dot" style="background:linear-gradient(135deg,#FF6B35,#FF9A6C)">💡</div>
                    <div class="tl-body">
                        <div class="tl-year">Début 2023</div>
                        <h4>L'idée naît</h4>
                        <p>Deux développeurs abidjanais, las de faire le tour des stations pour trouver du carburant pas
                            cher, décident de créer la solution qui manquait.</p>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot" style="background:linear-gradient(135deg,#3B82F6,#1D4ED8)">🛠️</div>
                    <div class="tl-body">
                        <div class="tl-year">Mi 2023</div>
                        <h4>Développement du MVP</h4>
                        <p>Première version de l'application avec la localisation de stations et les prix carburant.
                            Tests avec 200 bêta-testeurs à Abidjan-Cocody.</p>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot" style="background:linear-gradient(135deg,#10B981,#059669)">🚀</div>
                    <div class="tl-body">
                        <div class="tl-year">Janvier 2024</div>
                        <h4>Lancement officiel</h4>
                        <p>GoCarbu est officiellement lancée sur Google Play et l'App Store. 5 000 téléchargements
                            lors de la première semaine.</p>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot" style="background:linear-gradient(135deg,#8B5CF6,#6D28D9)">📈</div>
                    <div class="tl-body">
                        <div class="tl-year">Mi 2024</div>
                        <h4>Expansion & nouvelles fonctionnalités</h4>
                        <p>Ajout du carnet d'entretien, des documents numériques, des statistiques carburant. Extension
                            à Bouaké, Daloa et Yamoussoukro.</p>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot" style="background:linear-gradient(135deg,#F59E0B,#D97706)">⭐</div>
                    <div class="tl-body">
                        <div class="tl-year">2025 — Aujourd'hui</div>
                        <h4>50 000 utilisateurs & Premium</h4>
                        <p>Lancement de l'offre Premium, de l'espace partenaire Pro, et couverture de 8 villes en Côte
                            d'Ivoire. La communauté ne cesse de grandir.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VALUES -->
    <section>
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-star"></i> Nos valeurs</div>
                <h2 class="stl">Ce qui nous <span>guide</span></h2>
            </div>
            <div class="val-grid">
                <div class="val-card" style="--p-c:#FF6B35">
                    <div class="val-ic">🤝</div>
                    <h3>Confiance</h3>
                    <p>Chaque information affichée est vérifiée. Nous ne publions que des données fiables, validées par
                        nos équipes ou nos partenaires certifiés.</p>
                </div>
                <div class="val-card" style="--p-c:#10B981">
                    <div class="val-ic">🌍</div>
                    <h3>Local d'abord</h3>
                    <p>Conçu pour la Côte d'Ivoire, par des Ivoiriens. Nous comprenons les réalités du terrain et
                        adaptons chaque fonctionnalité au contexte local.</p>
                </div>
                <div class="val-card" style="--p-c:#3B82F6">
                    <div class="val-ic">⚡</div>
                    <h3>Simplicité</h3>
                    <p>L'application doit être utilisable par tout le monde, pas seulement les technophiles. Chaque
                        fonctionnalité est pensée pour être intuitive.</p>
                </div>
                <div class="val-card" style="--p-c:#8B5CF6">
                    <div class="val-ic">🔒</div>
                    <h3>Vie privée</h3>
                    <p>Vos données vous appartiennent. Nous ne les vendons pas, ne les louons pas. Transparence totale
                        sur leur utilisation.</p>
                </div>
                <div class="val-card" style="--p-c:#F59E0B">
                    <div class="val-ic">💡</div>
                    <h3>Innovation</h3>
                    <p>Nous améliorons constamment l'application en écoutant notre communauté. Chaque retour utilisateur
                        compte et peut devenir une fonctionnalité.</p>
                </div>
                <div class="val-card" style="--p-c:#EF4444">
                    <div class="val-ic">🚗</div>
                    <h3>Accessibilité</h3>
                    <p>La version gratuite reste complète et utile. Le Premium amplifie l'expérience, mais personne ne
                        doit se sentir exclu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TEAM -->
    <section style="background:var(--bg)">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-users"></i> L'équipe</div>
                <h2 class="stl">Ceux qui font <span>GoCarbu</span></h2>
                <p class="ss">Une équipe passionnée basée à Abidjan, unie par la vision de moderniser l'automobile
                    en Afrique.</p>
            </div>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-av" style="background:linear-gradient(135deg,#FF6B35,#FF9A6C)">KY</div>
                    <div class="team-name">Kouamé Yao</div>
                    <div class="team-role">Co-fondateur & CEO</div>
                    <div class="team-bio">Ingénieur logiciel passionné d'automobile. A travaillé chez Orange CI avant
                        de lancer GoCarbu. Rêve de couvrir toute l'Afrique de l'Ouest.</div>
                    <div class="team-links">
                        <a href="#" class="team-lnk"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="team-lnk"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-av" style="background:linear-gradient(135deg,#3B82F6,#1D4ED8)">AK</div>
                    <div class="team-name">Awa Koné</div>
                    <div class="team-role">Co-fondatrice & CTO</div>
                    <div class="team-bio">Développeuse full-stack avec 8 ans d'expérience. Architecte de toute la
                        plateforme technique. Diplômée de l'INPHB Yamoussoukro.</div>
                    <div class="team-links">
                        <a href="#" class="team-lnk"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="team-lnk"><i class="fa-brands fa-github"></i></a>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-av" style="background:linear-gradient(135deg,#10B981,#059669)">MB</div>
                    <div class="team-name">Moussa Bamba</div>
                    <div class="team-role">Directeur Partenariats</div>
                    <div class="team-bio">Ancien commercial dans la distribution de carburant. Son réseau a permis
                        d'embarquer les 240 premières stations partenaires en moins d'un an.</div>
                    <div class="team-links">
                        <a href="#" class="team-lnk"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="team-lnk"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <div class="cta-sec">
        <div class="ct">
            <h2>Rejoignez 50 000 automobilistes</h2>
            <p>Téléchargez GoCarbu gratuitement et commencez à économiser dès aujourd'hui.</p>
            <div class="cta-btns">
                <a href="#" class="btn bw blg"><i class="fa-brands fa-google-play"></i> Google Play</a>
                <a href="#" class="btn bwo blg"><i class="fa-brands fa-apple"></i> App Store</a>
            </div>
        </div>
    </div>

    @include('footer')

    <script>
        const nb = document.getElementById('nb');
        window.addEventListener('scroll', () => nb.classList.toggle('sc', scrollY > 50));
    </script>
</body>

</html>
