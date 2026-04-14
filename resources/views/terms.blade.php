<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions d'utilisation — GoCarbu</title>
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
            --ac: #37474F;
            --acl: #ECEFF1;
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
            background: var(--pd)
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

        /* HERO */
        .ph {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 50%, #263238 100%);
            padding: 140px 0 80px;
            position: relative;
            overflow: hidden
        }

        .ph-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .15
        }

        .pb1 {
            width: 400px;
            height: 400px;
            background: #455A64;
            top: -100px;
            right: -80px
        }

        .pb2 {
            width: 300px;
            height: 300px;
            background: var(--p);
            bottom: -80px;
            left: -80px
        }

        .ph-inner {
            max-width: 700px;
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
            background: rgba(69, 90, 100, .35);
            border: 1px solid rgba(69, 90, 100, .5);
            color: #B0BEC5;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 99px;
            margin-bottom: 20px
        }

        .ph h1 {
            font-size: clamp(30px, 4vw, 50px);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 16px
        }

        .ph-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 20px
        }

        .ph-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: rgba(255, 255, 255, .65)
        }

        /* LAYOUT */
        .page-layout {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 24px 80px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 48px;
            align-items: start
        }

        .sidebar {
            position: sticky;
            top: 90px
        }

        .sidebar-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 16px
        }

        .sidebar-card h3 {
            font-size: 12px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 14px
        }

        .toc-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 2px
        }

        .toc-list li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13.5px;
            color: var(--muted);
            transition: all .2s;
            font-weight: 500
        }

        .toc-list li a:hover,
        .toc-list li a.active {
            background: var(--acl);
            color: var(--ac);
            font-weight: 600
        }

        .toc-list li a .toc-num {
            width: 20px;
            height: 20px;
            border-radius: 5px;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            flex-shrink: 0;
            transition: all .2s
        }

        .toc-list li a:hover .toc-num,
        .toc-list li a.active .toc-num {
            background: var(--ac);
            color: #fff
        }

        .warn-box {
            background: #FEF3C7;
            border: 1px solid #FCD34D;
            border-radius: 12px;
            padding: 14px;
            font-size: 13px;
            color: #92400E;
            line-height: 1.6
        }

        .warn-box strong {
            display: block;
            margin-bottom: 4px;
            font-size: 13.5px
        }

        /* CONTENT */
        .legal-section {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 20px;
            transition: all .3s;
            scroll-margin-top: 90px
        }

        .legal-section:hover {
            border-color: #CFD8DC;
            box-shadow: 0 8px 24px rgba(55, 71, 79, .08)
        }

        .sec-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            cursor: pointer;
            user-select: none
        }

        .sec-num {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--ac);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0
        }

        .sec-header h2 {
            font-size: 18px;
            font-weight: 700;
            flex: 1
        }

        .sec-toggle {
            color: var(--muted);
            transition: transform .3s
        }

        .sec-body p {
            font-size: 14.5px;
            color: #334155;
            line-height: 1.8;
            margin-bottom: 14px
        }

        .sec-body p:last-child {
            margin-bottom: 0
        }

        .sec-body ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 14px
        }

        .sec-body ul li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14.5px;
            color: #334155;
            line-height: 1.6
        }

        .sec-body ul li::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ac);
            flex-shrink: 0;
            margin-top: 7px
        }

        .highlight-box {
            background: var(--acl);
            border-left: 4px solid var(--ac);
            border-radius: 0 10px 10px 0;
            padding: 14px 16px;
            margin: 16px 0;
            font-size: 14px;
            color: #37474F;
            line-height: 1.6;
            font-weight: 500
        }

        .alert-box {
            background: #FEF2F2;
            border-left: 4px solid #EF4444;
            border-radius: 0 10px 10px 0;
            padding: 14px 16px;
            margin: 16px 0;
            font-size: 14px;
            color: #991B1B;
            line-height: 1.6;
            font-weight: 500
        }

        .price-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin: 14px 0
        }

        .price-card {
            background: var(--acl);
            border: 1px solid #CFD8DC;
            border-radius: 10px;
            padding: 14px;
            text-align: center
        }

        .price-card .pc-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--ac);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 6px
        }

        .price-card .pc-price {
            font-size: 22px;
            font-weight: 900;
            color: var(--text)
        }

        .price-card .pc-per {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px
        }

        .sec-body.collapsed {
            display: none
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

        @media(max-width:900px) {
            .page-layout {
                grid-template-columns: 1fr
            }

            .sidebar {
                position: static
            }

            .price-grid {
                grid-template-columns: 1fr
            }

            .fi2 {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:600px) {

            .nl,
            .na {
                display: none
            }

            .fi2 {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>

    @include('header')

    <div class="ph">
        <div class="ph-blob pb1"></div>
        <div class="ph-blob pb2"></div>
        <div class="ph-inner">
            <div class="ph-badge"><i class="fa-solid fa-gavel"></i> Légal</div>
            <h1>Conditions d'utilisation</h1>
            <div class="ph-meta">
                <span><i class="fa-solid fa-calendar"></i> Mise à jour : 1er janvier 2026</span>
                <span><i class="fa-solid fa-file"></i> Version 1.0.0</span>
                <span><i class="fa-solid fa-clock"></i> Lecture : ~7 min</span>
            </div>
        </div>
    </div>

    <div style="background:var(--bg)">
        <div class="page-layout">

            <!-- SIDEBAR -->
            <aside class="sidebar">
                <div class="sidebar-card">
                    <h3>Table des matières</h3>
                    <ul class="toc-list">
                        <li><a href="#s1" class="active"><span class="toc-num">1</span>Acceptation</a></li>
                        <li><a href="#s2"><span class="toc-num">2</span>Description du service</a></li>
                        <li><a href="#s3"><span class="toc-num">3</span>Compte utilisateur</a></li>
                        <li><a href="#s4"><span class="toc-num">4</span>Abonnement Premium</a></li>
                        <li><a href="#s5"><span class="toc-num">5</span>Propriété intellectuelle</a></li>
                        <li><a href="#s6"><span class="toc-num">6</span>Responsabilités</a></li>
                        <li><a href="#s7"><span class="toc-num">7</span>Résiliation</a></li>
                        <li><a href="#s8"><span class="toc-num">8</span>Droit applicable</a></li>
                    </ul>
                </div>
                <div class="warn-box">
                    <strong><i class="fa-solid fa-triangle-exclamation"></i> À noter</strong>
                    En utilisant GoCarbu, vous acceptez l'intégralité de ces conditions.
                </div>
            </aside>

            <!-- CONTENT -->
            <main>

                <div class="legal-section" id="s1">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">1</div>
                        <h2>Acceptation des conditions</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>En téléchargeant, installant ou utilisant l'application GoCarbu, vous acceptez sans
                            réserve les présentes conditions d'utilisation. Si vous n'acceptez pas ces conditions,
                            veuillez ne pas utiliser l'application.</p>
                        <p>GoCarbu est une application de gestion automobile développée et éditée par
                            <strong>GoCarbu SAS</strong>, société de droit ivoirien basée à Abidjan, Plateau, Côte
                            d'Ivoire.
                        </p>
                        <div class="highlight-box"><i class="fa-solid fa-info-circle"></i> &nbsp;Ces conditions peuvent
                            être mises à jour. Vous serez notifié de tout changement substantiel. L'utilisation continue
                            vaut acceptation des nouvelles conditions.</div>
                    </div>
                </div>

                <div class="legal-section" id="s2">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">2</div>
                        <h2>Description du service</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>GoCarbu offre les services suivants aux automobilistes :</p>
                        <ul>
                            <li>Suivi et gestion de vos véhicules (carburant, entretien, documents)</li>
                            <li>Localisation des stations-service et garages à proximité avec prix en temps réel</li>
                            <li>Alertes et rappels personnalisés pour l'expiration de documents</li>
                            <li>Statistiques de consommation et de dépenses automobile</li>
                            <li>Mise en relation avec des partenaires vérifiés (stations, garages)</li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-circle-info"></i> &nbsp;GoCarbu se réserve
                            le droit de modifier, suspendre ou arrêter tout ou partie du service, avec notification
                            préalable sauf en cas d'urgence technique.</div>
                    </div>
                </div>

                <div class="legal-section" id="s3">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">3</div>
                        <h2>Compte utilisateur</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Pour utiliser GoCarbu, vous devez créer un compte avec votre numéro de téléphone. Vous
                            vous engagez à :</p>
                        <ul>
                            <li>Fournir des informations exactes et à jour lors de votre inscription</li>
                            <li>Maintenir la confidentialité de vos identifiants de connexion</li>
                            <li>Notifier immédiatement GoCarbu de toute utilisation non autorisée de votre compte
                            </li>
                            <li>Ne pas créer plusieurs comptes pour un même utilisateur</li>
                            <li>Ne pas utiliser l'application à des fins illégales ou frauduleuses</li>
                        </ul>
                        <div class="alert-box"><i class="fa-solid fa-triangle-exclamation"></i> &nbsp;Vous êtes
                            entièrement responsable de toutes les activités réalisées depuis votre compte. GoCarbu
                            ne peut être tenu responsable des accès non autorisés résultant de la compromission de vos
                            identifiants.</div>
                    </div>
                </div>

                <div class="legal-section" id="s4">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">4</div>
                        <h2>Abonnement Premium</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>GoCarbu propose une version gratuite complète et une version Premium à fonctionnalités
                            avancées.</p>
                        <div class="price-grid">
                            <div class="price-card">
                                <div class="pc-label">Mensuel</div>
                                <div class="pc-price">1 500 F</div>
                                <div class="pc-per">FCFA / mois</div>
                            </div>
                            <div class="price-card">
                                <div class="pc-label">Annuel</div>
                                <div class="pc-price">14 000 F</div>
                                <div class="pc-per">FCFA / an — 2 mois offerts</div>
                            </div>
                        </div>
                        <ul>
                            <li>Le paiement est prélevé via Orange Money, MTN MoMo ou Wave lors de la souscription</li>
                            <li>L'abonnement se renouvelle automatiquement sauf résiliation avant la date de
                                renouvellement</li>
                            <li>Vous pouvez annuler à tout moment depuis Profil → Abonnement Premium</li>
                            <li>La résiliation prend effet à la fin de la période en cours (pas de remboursement au
                                prorata)</li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-crown"></i> &nbsp;La version gratuite reste
                            disponible après résiliation du Premium. Aucune donnée n'est perdue lors du passage en
                            Gratuit.</div>
                    </div>
                </div>

                <div class="legal-section" id="s5">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">5</div>
                        <h2>Propriété intellectuelle</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>L'application GoCarbu, son contenu, son interface, ses fonctionnalités et son code
                            source sont la propriété exclusive d'GoCarbu SAS et sont protégés par les lois
                            ivoiriennes et internationales sur la propriété intellectuelle.</p>
                        <ul>
                            <li>Il est interdit de copier, modifier, décompiler ou distribuer tout ou partie de
                                l'application sans autorisation écrite préalable</li>
                            <li>Il est interdit d'utiliser nos marques, logos ou visuels sans autorisation écrite</li>
                            <li>Il est interdit de créer des œuvres dérivées à partir de notre application</li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-check-circle"></i> &nbsp;Les données que vous
                            saisissez dans l'application (véhicules, entretiens, documents) vous appartiennent et
                            restent votre propriété. GoCarbu ne revendique aucun droit sur vos données
                            personnelles.</div>
                    </div>
                </div>

                <div class="legal-section" id="s6">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">6</div>
                        <h2>Responsabilités & limites</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>GoCarbu met tout en œuvre pour assurer l'exactitude et la disponibilité du service, mais
                            ne peut garantir :</p>
                        <ul>
                            <li>L'exactitude en temps réel des prix carburant affichés (mis à jour par les partenaires)
                            </li>
                            <li>La disponibilité ininterrompue du service (maintenance, incidents techniques)</li>
                            <li>L'absence totale d'erreurs dans l'application</li>
                            <li>La disponibilité des garages et stations partenaires listés</li>
                        </ul>
                        <div class="alert-box"><i class="fa-solid fa-triangle-exclamation"></i> &nbsp;GoCarbu ne
                            peut être tenu responsable des dommages directs ou indirects résultant de l'utilisation ou
                            de l'impossibilité d'utiliser le service, des données inexactes affichées, ou des
                            prestations des partenaires référencés.</div>
                    </div>
                </div>

                <div class="legal-section" id="s7">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">7</div>
                        <h2>Résiliation du compte</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Vous pouvez supprimer votre compte à tout moment depuis <strong>Profil → Sécurité → Supprimer
                                mon compte</strong>. Toutes vos données seront effacées définitivement dans un délai de
                            30 jours.</p>
                        <ul>
                            <li>La suppression du compte met fin automatiquement à tout abonnement Premium actif</li>
                            <li>Les données supprimées ne peuvent pas être récupérées</li>
                            <li>Un export de vos données est possible avant suppression (Profil → Mes données)</li>
                        </ul>
                        <p>GoCarbu peut suspendre ou résilier votre compte sans préavis en cas de violation
                            manifeste des présentes conditions, d'utilisation frauduleuse ou d'activité illégale.</p>
                    </div>
                </div>

                <div class="legal-section" id="s8">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">8</div>
                        <h2>Droit applicable & litiges</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Les présentes conditions d'utilisation sont régies par le droit de la République de Côte
                            d'Ivoire. Tout litige relatif à leur interprétation ou à leur exécution sera soumis à la
                            juridiction compétente ivoirienne.</p>
                        <ul>
                            <li>Juridiction compétente : Tribunal de commerce d'Abidjan</li>
                            <li>Loi applicable : Droit ivoirien (OHADA pour les aspects commerciaux)</li>
                            <li>Les parties s'engagent à rechercher une solution amiable avant tout recours judiciaire
                            </li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-envelope"></i> &nbsp;Pour toute question
                            légale : <strong>legal@GoCarbu.ci</strong><br>Version : <strong>1.0.0</strong> — Mise à
                            jour le <strong>1er janvier 2026</strong></div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    @include('footer')

    <script>
        const nb = document.getElementById('nb');
        window.addEventListener('scroll', () => {
            nb.classList.toggle('sc', scrollY > 50);
            document.querySelectorAll('.legal-section').forEach(sec => {
                const rect = sec.getBoundingClientRect();
                if (rect.top <= 100 && rect.bottom > 100) {
                    document.querySelectorAll('.toc-list a').forEach(a => a.classList.remove('active'));
                    const link = document.querySelector(`.toc-list a[href="#${sec.id}"]`);
                    if (link) link.classList.add('active');
                }
            });
        });

        function toggle(header) {
            const body = header.nextElementSibling;
            const icon = header.querySelector('.sec-toggle');
            body.classList.toggle('collapsed');
            icon.style.transform = body.classList.contains('collapsed') ? 'rotate(180deg)' : '';
        }
    </script>
</body>

</html>
