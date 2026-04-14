<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de confidentialité — GoCarbu</title>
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
            --ac: #1565C0;
            --acl: #EFF6FF;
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
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 50%, var(--ac) 100%);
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
            background: var(--ac);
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
            background: rgba(21, 101, 192, .25);
            border: 1px solid rgba(21, 101, 192, .4);
            color: #90CAF9;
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
            color: var(--ac)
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

        .info-box {
            background: var(--acl);
            border: 1px solid #BFDBFE;
            border-radius: 12px;
            padding: 14px;
            font-size: 13px;
            color: var(--ac);
            line-height: 1.6
        }

        .info-box strong {
            display: block;
            margin-bottom: 4px
        }

        /* CONTENT */
        .content-area {}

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
            border-color: #BFDBFE;
            box-shadow: 0 8px 24px rgba(21, 101, 192, .08)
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
            color: #1E40AF;
            line-height: 1.6;
            font-weight: 500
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
            <div class="ph-badge"><i class="fa-solid fa-shield-halved"></i> Vie privée</div>
            <h1>Politique de confidentialité</h1>
            <div class="ph-meta">
                <span><i class="fa-solid fa-calendar"></i> Mise à jour : 1er janvier 2026</span>
                <span><i class="fa-solid fa-file"></i> Version 1.0.0</span>
                <span><i class="fa-solid fa-clock"></i> Lecture : ~5 min</span>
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
                        <li><a href="#s1" class="active"><span class="toc-num">1</span>Introduction</a></li>
                        <li><a href="#s2"><span class="toc-num">2</span>Données collectées</a></li>
                        <li><a href="#s3"><span class="toc-num">3</span>Utilisation</a></li>
                        <li><a href="#s4"><span class="toc-num">4</span>Stockage & sécurité</a></li>
                        <li><a href="#s5"><span class="toc-num">5</span>Vos droits</a></li>
                        <li><a href="#s6"><span class="toc-num">6</span>Cookies & localisation</a></li>
                        <li><a href="#s7"><span class="toc-num">7</span>Modifications</a></li>
                    </ul>
                </div>
                <div class="info-box">
                    <strong><i class="fa-solid fa-envelope"></i> Contact DPO</strong>
                    privacy@GoCarbu.ci<br>
                    Réponse sous 72h
                </div>
            </aside>

            <!-- CONTENT -->
            <main class="content-area">

                <div class="legal-section" id="s1">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">1</div>
                        <h2>Introduction</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Bienvenue sur GoCarbu. Nous accordons une grande importance à la protection de vos
                            données personnelles. Cette politique explique comment nous collectons, utilisons et
                            protégeons vos informations lorsque vous utilisez notre application mobile et notre site
                            web.</p>
                        <p>En utilisant GoCarbu, vous acceptez les pratiques décrites dans ce document. Si vous
                            n'acceptez pas cette politique, veuillez ne pas utiliser nos services.</p>
                        <div class="highlight-box"><i class="fa-solid fa-shield-check"></i> &nbsp;Nous nous engageons à
                            ne jamais vendre, louer ou partager vos données personnelles à des tiers à des fins
                            commerciales.</div>
                    </div>
                </div>

                <div class="legal-section" id="s2">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">2</div>
                        <h2>Données collectées</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Nous collectons uniquement les données nécessaires au bon fonctionnement d'GoCarbu :</p>
                        <ul>
                            <li>Informations de compte : nom, numéro de téléphone, ville de résidence</li>
                            <li>Données véhicules : marque, modèle, kilométrage, type de carburant</li>
                            <li>Historique carburant et entretiens que vous saisissez volontairement</li>
                            <li>Documents : photos des assurances, cartes grises, permis (stockés de manière chiffrée)
                            </li>
                            <li>Localisation GPS (uniquement si vous l'autorisez) pour trouver les stations et garages
                                proches</li>
                            <li>Données d'utilisation anonymisées pour améliorer l'application</li>
                        </ul>
                        <p>Nous ne collectons pas vos informations financières, votre historique de navigation externe
                            ou vos contacts téléphoniques.</p>
                    </div>
                </div>

                <div class="legal-section" id="s3">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">3</div>
                        <h2>Utilisation des données</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Vos données sont utilisées exclusivement pour :</p>
                        <ul>
                            <li>Fournir les fonctionnalités de l'application (suivi véhicule, rappels, prix carburant)
                            </li>
                            <li>Vous envoyer des notifications de rappel que vous avez configurées</li>
                            <li>Améliorer nos services grâce à des statistiques anonymes</li>
                            <li>Répondre à vos demandes de support technique</li>
                            <li>Calculer votre itinéraire vers une station ou un garage</li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-ban"></i> &nbsp;Nous ne vendons, ne louons et
                            ne partageons jamais vos données personnelles avec des tiers à des fins commerciales ou
                            publicitaires.</div>
                    </div>
                </div>

                <div class="legal-section" id="s4">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">4</div>
                        <h2>Stockage & sécurité</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Vos données sont stockées sur des serveurs sécurisés situés en Côte d'Ivoire et en Europe.
                            Nous utilisons le chiffrement SSL/TLS pour toutes les transmissions de données entre votre
                            appareil et nos serveurs.</p>
                        <ul>
                            <li>Chiffrement de bout en bout pour vos données sensibles (documents, photos)</li>
                            <li>Sauvegardes régulières et sécurisées avec redondance</li>
                            <li>Accès aux données restreint uniquement aux membres autorisés de notre équipe</li>
                            <li>Authentification forte requise pour accéder à votre compte</li>
                            <li>Audits de sécurité réguliers par des prestataires indépendants</li>
                        </ul>
                        <p>En cas de violation de données susceptible de vous affecter, nous vous en informerons dans
                            les 72 heures conformément à la réglementation applicable.</p>
                    </div>
                </div>

                <div class="legal-section" id="s5">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">5</div>
                        <h2>Vos droits</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Conformément à la réglementation sur la protection des données, vous disposez des droits
                            suivants :</p>
                        <ul>
                            <li><strong>Droit d'accès</strong> : consulter toutes les données que nous détenons sur vous
                            </li>
                            <li><strong>Droit de rectification</strong> : corriger des données inexactes ou incomplètes
                            </li>
                            <li><strong>Droit à l'effacement</strong> : supprimer votre compte et toutes vos données
                                associées</li>
                            <li><strong>Droit à la portabilité</strong> : exporter vos données dans un format lisible
                                (JSON, CSV)</li>
                            <li><strong>Droit d'opposition</strong> : refuser certaines utilisations spécifiques de vos
                                données</li>
                            <li><strong>Droit à la limitation</strong> : demander la restriction du traitement de vos
                                données</li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-envelope"></i> &nbsp;Pour exercer ces droits,
                            contactez notre DPO à <strong>privacy@GoCarbu.ci</strong>. Nous répondons sous 72
                            heures ouvrables.</div>
                    </div>
                </div>

                <div class="legal-section" id="s6">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">6</div>
                        <h2>Cookies & localisation</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>GoCarbu utilise uniquement des cookies techniques essentiels au fonctionnement de
                            l'application (authentification, préférences). Aucun cookie publicitaire ou de tracking
                            n'est utilisé.</p>
                        <ul>
                            <li>La localisation GPS n'est activée que si vous l'autorisez explicitement via votre
                                téléphone</li>
                            <li>Vous pouvez désactiver la localisation à tout moment dans Profil → Sécurité &
                                confidentialité</li>
                            <li>Sans localisation, les fonctionnalités de base (prix, documents) restent accessibles
                            </li>
                            <li>Nous n'enregistrons pas votre historique de déplacements</li>
                        </ul>
                    </div>
                </div>

                <div class="legal-section" id="s7">
                    <div class="sec-header" onclick="toggle(this)">
                        <div class="sec-num">7</div>
                        <h2>Modifications de cette politique</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle"></i>
                    </div>
                    <div class="sec-body">
                        <p>Nous pouvons mettre à jour cette politique de confidentialité à tout moment. En cas de
                            changement substantiel affectant vos droits, vous serez notifié par :</p>
                        <ul>
                            <li>Une notification push dans l'application GoCarbu</li>
                            <li>Un bandeau d'information au prochain lancement de l'app</li>
                            <li>Un email si vous nous avez communiqué votre adresse</li>
                        </ul>
                        <div class="highlight-box"><i class="fa-solid fa-info-circle"></i> &nbsp;Version actuelle :
                            <strong>1.0.0</strong> — Mise à jour le <strong>1er janvier 2026</strong>. L'utilisation
                            continue de l'application après modification vaut acceptation.</div>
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
            // Active TOC item
            document.querySelectorAll('.legal-section').forEach((sec, i) => {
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
