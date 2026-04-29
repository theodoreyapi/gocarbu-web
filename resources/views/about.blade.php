<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>À propos — GoCarbu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF6B35',
                        'primary-dark': '#E55A26',
                        'primary-light': '#FFF0EB',
                        secondary: '#1A1A2E',
                        ok: '#10B981',
                        warn: '#F59E0B',
                        info: '#3B82F6',
                        'text-main': '#1E293B',
                        muted: '#64748B',
                        border: '#E2E8F0',
                        bg: '#F8FAFC',
                    },
                    fontFamily: {
                        inter: ['Inter', 'sans-serif']
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s, padding .3s;
        }

        .faq-item.open .faq-answer {
            max-height: 200px;
            padding-top: 13px;
        }

        .faq-item.open .faq-icon {
            transform: rotate(45deg);
        }

        .timeline-line::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #FF6B35, #3B82F6);
        }

        .val-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--accent, #FF6B35);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .3s;
        }

        .val-card:hover::after {
            transform: scaleX(1);
        }
    </style>
</head>

<body class="text-text-main overflow-x-hidden">

    @include('header')

    <!-- ═══════════════════════════════════════════ PAGE HERO ═══════════════════════════════════════════ -->
    <div class="bg-gradient-to-br from-[#1A1A2E] via-[#16213E] to-[#0F3460] pt-[140px] pb-24 relative overflow-hidden">
        <div
            class="absolute w-[500px] h-[500px] rounded-full opacity-[0.12] blur-[80px] bg-primary -top-36 -right-24 pointer-events-none">
        </div>
        <div
            class="absolute w-[400px] h-[400px] rounded-full opacity-[0.12] blur-[80px] bg-info -bottom-24 -left-24 pointer-events-none">
        </div>
        <div class="max-w-[800px] mx-auto px-6 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 bg-[rgba(255,107,53,0.18)] border border-[rgba(255,107,53,0.35)] text-[#FF8C61] text-[12.5px] font-semibold px-3.5 py-1.5 rounded-full mb-5">
                <i class="fa-solid fa-heart"></i> Notre histoire
            </div>
            <h1 class="text-[clamp(36px,5vw,60px)] font-black text-white leading-[1.1] mb-4 tracking-tight">
                L'app automobile<br><span class="text-primary">née en Côte d'Ivoire</span>
            </h1>
            <p class="text-[17px] text-white/70 leading-relaxed">
                Nous avons créé GoCarbu pour résoudre un problème que nous vivions tous : trouver du carburant pas cher,
                garder ses documents à jour, trouver un bon garage de confiance.
            </p>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════ MISSION ═══════════════════════════════════════════ -->
    <section class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20 items-center mt-0">
                <!-- Text -->
                <div>
                    <div
                        class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                        <i class="fa-solid fa-bullseye"></i> Notre mission
                    </div>
                    <h2
                        class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] mb-4 tracking-tight">
                        Simplifier la vie des <span class="text-primary">automobilistes ivoiriens</span>
                    </h2>
                    <p class="text-[15.5px] text-muted leading-[1.8] mb-4">
                        En Côte d'Ivoire, plus de <strong class="text-text-main font-bold">3 millions de
                            véhicules</strong> circulent chaque jour. Pourtant, trouver la station la moins chère,
                        suivre ses entretiens ou renouveler ses documents à temps reste un vrai casse-tête.
                    </p>
                    <p class="text-[15.5px] text-muted leading-[1.8] mb-4">
                        GoCarbu rassemble <strong class="text-text-main font-bold">tout ce dont un conducteur a
                            besoin</strong> en une seule application : prix carburant en temps réel, carnet d'entretien
                        numérique, alertes documents, réseau de garages de confiance.
                    </p>
                    <p class="text-[15.5px] text-muted leading-[1.8]">
                        Notre ambition est simple : <strong class="text-text-main font-bold">faire économiser du temps
                            et de l'argent</strong> à chaque automobiliste ivoirien, chaque jour.
                    </p>
                </div>
                <!-- Cards -->
                <div class="flex flex-col gap-3.5">
                    <div
                        class="bg-white border border-border rounded-2xl p-5 flex items-center gap-4 hover:translate-x-1.5 hover:border-primary hover:shadow-[0_8px_24px_rgba(255,107,53,0.12)] transition-all duration-300">
                        <div
                            class="w-[46px] h-[46px] bg-primary-light rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fa-solid fa-gas-pump text-primary"></i>
                        </div>
                        <div>
                            <h4 class="text-[14.5px] font-bold mb-0.5">Prix en temps réel</h4>
                            <p class="text-[13px] text-muted leading-snug">Comparez carburant dans 240+ stations
                                partenaires</p>
                        </div>
                    </div>
                    <div
                        class="bg-white border border-border rounded-2xl p-5 flex items-center gap-4 hover:translate-x-1.5 hover:border-primary hover:shadow-[0_8px_24px_rgba(255,107,53,0.12)] transition-all duration-300">
                        <div
                            class="w-[46px] h-[46px] bg-emerald-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fa-solid fa-file-shield text-ok"></i>
                        </div>
                        <div>
                            <h4 class="text-[14.5px] font-bold mb-0.5">Zéro amende</h4>
                            <p class="text-[13px] text-muted leading-snug">Alertes automatiques avant expiration de vos
                                documents</p>
                        </div>
                    </div>
                    <div
                        class="bg-white border border-border rounded-2xl p-5 flex items-center gap-4 hover:translate-x-1.5 hover:border-primary hover:shadow-[0_8px_24px_rgba(255,107,53,0.12)] transition-all duration-300">
                        <div
                            class="w-[46px] h-[46px] bg-purple-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fa-solid fa-wrench text-purple-500"></i>
                        </div>
                        <div>
                            <h4 class="text-[14.5px] font-bold mb-0.5">Garages de confiance</h4>
                            <p class="text-[13px] text-muted leading-snug">450+ garages vérifiés avec avis
                                d'utilisateurs réels</p>
                        </div>
                    </div>
                    <div
                        class="bg-white border border-border rounded-2xl p-5 flex items-center gap-4 hover:translate-x-1.5 hover:border-primary hover:shadow-[0_8px_24px_rgba(255,107,53,0.12)] transition-all duration-300">
                        <div
                            class="w-[46px] h-[46px] bg-blue-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fa-solid fa-chart-line text-info"></i>
                        </div>
                        <div>
                            <h4 class="text-[14.5px] font-bold mb-0.5">Maîtrisez vos dépenses</h4>
                            <p class="text-[13px] text-muted leading-snug">Statistiques détaillées pour optimiser votre
                                budget</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ STATS ═══════════════════════════════════════════ -->
    <div class="bg-primary py-14">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-10 text-center">
            <div>
                <div class="text-[44px] font-black text-white leading-none">50 000+</div>
                <div class="text-[13.5px] text-white/75 mt-1.5">Automobilistes actifs</div>
            </div>
            <div>
                <div class="text-[44px] font-black text-white leading-none">240+</div>
                <div class="text-[13.5px] text-white/75 mt-1.5">Stations partenaires</div>
            </div>
            <div>
                <div class="text-[44px] font-black text-white leading-none">450+</div>
                <div class="text-[13.5px] text-white/75 mt-1.5">Garages référencés</div>
            </div>
            <div>
                <div class="text-[44px] font-black text-white leading-none">8</div>
                <div class="text-[13.5px] text-white/75 mt-1.5">Villes couvertes</div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════ TIMELINE ═══════════════════════════════════════════ -->
    <section class="py-24 bg-bg">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-clock-rotate-left"></i> Notre parcours
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] mb-3 tracking-tight">
                    De l'idée au <span class="text-primary">produit</span>
                </h2>
                <p class="text-base text-muted leading-relaxed max-w-[550px] mx-auto">Une startup ivoirienne qui croit
                    en l'innovation au service du quotidien.</p>
            </div>

            <div class="max-w-[700px] mx-auto mt-14 relative timeline-line">
                <!-- Item 1 -->
                <div class="flex gap-6 mb-10 relative">
                    <div
                        class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-primary to-[#FF9A6C] flex items-center justify-center text-base flex-shrink-0 relative z-10 border-[3px] border-white shadow-[0_4px_12px_rgba(0,0,0,0.1)]">
                        💡</div>
                    <div class="bg-white border border-border rounded-2xl px-5 py-4 flex-1">
                        <div class="text-[11px] font-bold text-primary uppercase tracking-widest mb-1">Début 2023</div>
                        <h4 class="text-[15px] font-bold mb-1.5">L'idée naît</h4>
                        <p class="text-[13.5px] text-muted leading-relaxed">Deux développeurs abidjanais, las de faire
                            le tour des stations pour trouver du carburant pas cher, décident de créer la solution qui
                            manquait.</p>
                    </div>
                </div>
                <!-- Item 2 -->
                <div class="flex gap-6 mb-10 relative">
                    <div
                        class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-info to-blue-800 flex items-center justify-center text-base flex-shrink-0 relative z-10 border-[3px] border-white shadow-[0_4px_12px_rgba(0,0,0,0.1)]">
                        🛠️</div>
                    <div class="bg-white border border-border rounded-2xl px-5 py-4 flex-1">
                        <div class="text-[11px] font-bold text-primary uppercase tracking-widest mb-1">Mi 2023</div>
                        <h4 class="text-[15px] font-bold mb-1.5">Développement du MVP</h4>
                        <p class="text-[13.5px] text-muted leading-relaxed">Première version de l'application avec la
                            localisation de stations et les prix carburant. Tests avec 200 bêta-testeurs à
                            Abidjan-Cocody.</p>
                    </div>
                </div>
                <!-- Item 3 -->
                <div class="flex gap-6 mb-10 relative">
                    <div
                        class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-ok to-emerald-700 flex items-center justify-center text-base flex-shrink-0 relative z-10 border-[3px] border-white shadow-[0_4px_12px_rgba(0,0,0,0.1)]">
                        🚀</div>
                    <div class="bg-white border border-border rounded-2xl px-5 py-4 flex-1">
                        <div class="text-[11px] font-bold text-primary uppercase tracking-widest mb-1">Janvier 2024
                        </div>
                        <h4 class="text-[15px] font-bold mb-1.5">Lancement officiel</h4>
                        <p class="text-[13.5px] text-muted leading-relaxed">GoCarbu est officiellement lancée sur
                            Google Play et l'App Store. 5 000 téléchargements lors de la première semaine.</p>
                    </div>
                </div>
                <!-- Item 4 -->
                <div class="flex gap-6 mb-10 relative">
                    <div
                        class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-purple-500 to-purple-800 flex items-center justify-center text-base flex-shrink-0 relative z-10 border-[3px] border-white shadow-[0_4px_12px_rgba(0,0,0,0.1)]">
                        📈</div>
                    <div class="bg-white border border-border rounded-2xl px-5 py-4 flex-1">
                        <div class="text-[11px] font-bold text-primary uppercase tracking-widest mb-1">Mi 2024</div>
                        <h4 class="text-[15px] font-bold mb-1.5">Expansion & nouvelles fonctionnalités</h4>
                        <p class="text-[13.5px] text-muted leading-relaxed">Ajout du carnet d'entretien, des documents
                            numériques, des statistiques carburant. Extension à Bouaké, Daloa et Yamoussoukro.</p>
                    </div>
                </div>
                <!-- Item 5 -->
                <div class="flex gap-6 mb-0 relative">
                    <div
                        class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-warn to-yellow-600 flex items-center justify-center text-base flex-shrink-0 relative z-10 border-[3px] border-white shadow-[0_4px_12px_rgba(0,0,0,0.1)]">
                        ⭐</div>
                    <div class="bg-white border border-border rounded-2xl px-5 py-4 flex-1">
                        <div class="text-[11px] font-bold text-primary uppercase tracking-widest mb-1">2025 —
                            Aujourd'hui</div>
                        <h4 class="text-[15px] font-bold mb-1.5">50 000 utilisateurs & Premium</h4>
                        <p class="text-[13.5px] text-muted leading-relaxed">Lancement de l'offre Premium, de l'espace
                            partenaire Pro, et couverture de 8 villes en Côte d'Ivoire. La communauté ne cesse de
                            grandir.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ VALUES ═══════════════════════════════════════════ -->
    <section class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-star"></i> Nos valeurs
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] tracking-tight">
                    Ce qui nous <span class="text-primary">guide</span>
                </h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-14">
                <div class="val-card bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(0,0,0,0.07)] transition-all duration-300 relative overflow-hidden"
                    style="--accent:#FF6B35">
                    <div class="text-[32px] mb-3.5">🤝</div>
                    <h3 class="text-base font-bold mb-2">Confiance</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed">Chaque information affichée est vérifiée. Nous
                        ne publions que des données fiables, validées par nos équipes ou nos partenaires certifiés.</p>
                </div>
                <div class="val-card bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(0,0,0,0.07)] transition-all duration-300 relative overflow-hidden"
                    style="--accent:#10B981">
                    <div class="text-[32px] mb-3.5">🌍</div>
                    <h3 class="text-base font-bold mb-2">Local d'abord</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed">Conçu pour la Côte d'Ivoire, par des Ivoiriens.
                        Nous comprenons les réalités du terrain et adaptons chaque fonctionnalité au contexte local.</p>
                </div>
                <div class="val-card bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(0,0,0,0.07)] transition-all duration-300 relative overflow-hidden"
                    style="--accent:#3B82F6">
                    <div class="text-[32px] mb-3.5">⚡</div>
                    <h3 class="text-base font-bold mb-2">Simplicité</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed">L'application doit être utilisable par tout le
                        monde, pas seulement les technophiles. Chaque fonctionnalité est pensée pour être intuitive.</p>
                </div>
                <div class="val-card bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(0,0,0,0.07)] transition-all duration-300 relative overflow-hidden"
                    style="--accent:#8B5CF6">
                    <div class="text-[32px] mb-3.5">🔒</div>
                    <h3 class="text-base font-bold mb-2">Vie privée</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed">Vos données vous appartiennent. Nous ne les
                        vendons pas, ne les louons pas. Transparence totale sur leur utilisation.</p>
                </div>
                <div class="val-card bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(0,0,0,0.07)] transition-all duration-300 relative overflow-hidden"
                    style="--accent:#F59E0B">
                    <div class="text-[32px] mb-3.5">💡</div>
                    <h3 class="text-base font-bold mb-2">Innovation</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed">Nous améliorons constamment l'application en
                        écoutant notre communauté. Chaque retour utilisateur compte et peut devenir une fonctionnalité.
                    </p>
                </div>
                <div class="val-card bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1 hover:shadow-[0_16px_36px_rgba(0,0,0,0.07)] transition-all duration-300 relative overflow-hidden"
                    style="--accent:#EF4444">
                    <div class="text-[32px] mb-3.5">🚗</div>
                    <h3 class="text-base font-bold mb-2">Accessibilité</h3>
                    <p class="text-[13.5px] text-muted leading-relaxed">La version gratuite reste complète et utile. Le
                        Premium amplifie l'expérience, mais personne ne doit se sentir exclu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ TEAM ═══════════════════════════════════════════ -->
    <section class="py-24 bg-bg">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-users"></i> L'équipe
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] mb-3 tracking-tight">
                    Ceux qui font <span class="text-primary">GoCarbu</span>
                </h2>
                <p class="text-base text-muted leading-relaxed max-w-[550px] mx-auto">Une équipe passionnée basée à
                    Abidjan, unie par la vision de moderniser l'automobile en Afrique.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-14">
                <!-- Member 1 -->
                <div
                    class="bg-white border border-border rounded-[18px] p-7 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] transition-all duration-300">
                    <div
                        class="w-[72px] h-[72px] rounded-full bg-gradient-to-br from-primary to-[#FF9A6C] mx-auto mb-4 flex items-center justify-center text-[26px] font-extrabold text-white">
                        KY</div>
                    <div class="text-base font-bold mb-1">Kouamé Yao</div>
                    <div class="text-[13px] text-primary font-semibold mb-2">Co-fondateur & CEO</div>
                    <div class="text-[13px] text-muted leading-relaxed">Ingénieur logiciel passionné d'automobile. A
                        travaillé chez Orange CI avant de lancer GoCarbu. Rêve de couvrir toute l'Afrique de l'Ouest.
                    </div>
                    <div class="flex justify-center gap-2.5 mt-3.5">
                        <a href="#"
                            class="w-8 h-8 rounded-[8px] bg-bg flex items-center justify-center text-muted text-sm hover:bg-primary-light hover:text-primary transition-all no-underline"><i
                                class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded-[8px] bg-bg flex items-center justify-center text-muted text-sm hover:bg-primary-light hover:text-primary transition-all no-underline"><i
                                class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>
                <!-- Member 2 -->
                <div
                    class="bg-white border border-border rounded-[18px] p-7 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] transition-all duration-300">
                    <div
                        class="w-[72px] h-[72px] rounded-full bg-gradient-to-br from-info to-blue-800 mx-auto mb-4 flex items-center justify-center text-[26px] font-extrabold text-white">
                        AK</div>
                    <div class="text-base font-bold mb-1">Awa Koné</div>
                    <div class="text-[13px] text-primary font-semibold mb-2">Co-fondatrice & CTO</div>
                    <div class="text-[13px] text-muted leading-relaxed">Développeuse full-stack avec 8 ans
                        d'expérience. Architecte de toute la plateforme technique. Diplômée de l'INPHB Yamoussoukro.
                    </div>
                    <div class="flex justify-center gap-2.5 mt-3.5">
                        <a href="#"
                            class="w-8 h-8 rounded-[8px] bg-bg flex items-center justify-center text-muted text-sm hover:bg-primary-light hover:text-primary transition-all no-underline"><i
                                class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded-[8px] bg-bg flex items-center justify-center text-muted text-sm hover:bg-primary-light hover:text-primary transition-all no-underline"><i
                                class="fa-brands fa-github"></i></a>
                    </div>
                </div>
                <!-- Member 3 -->
                <div
                    class="bg-white border border-border rounded-[18px] p-7 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] transition-all duration-300">
                    <div
                        class="w-[72px] h-[72px] rounded-full bg-gradient-to-br from-ok to-emerald-700 mx-auto mb-4 flex items-center justify-center text-[26px] font-extrabold text-white">
                        MB</div>
                    <div class="text-base font-bold mb-1">Moussa Bamba</div>
                    <div class="text-[13px] text-primary font-semibold mb-2">Directeur Partenariats</div>
                    <div class="text-[13px] text-muted leading-relaxed">Ancien commercial dans la distribution de
                        carburant. Son réseau a permis d'embarquer les 240 premières stations partenaires en moins d'un
                        an.</div>
                    <div class="flex justify-center gap-2.5 mt-3.5">
                        <a href="#"
                            class="w-8 h-8 rounded-[8px] bg-bg flex items-center justify-center text-muted text-sm hover:bg-primary-light hover:text-primary transition-all no-underline"><i
                                class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#"
                            class="w-8 h-8 rounded-[8px] bg-bg flex items-center justify-center text-muted text-sm hover:bg-primary-light hover:text-primary transition-all no-underline"><i
                                class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ CTA ═══════════════════════════════════════════ -->
    <div class="py-24 bg-gradient-to-br from-primary to-primary-dark text-center">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-[clamp(26px,4vw,40px)] font-black text-white mb-3">Rejoignez 50 000 automobilistes</h2>
            <p class="text-base text-white/80 mb-9">Téléchargez GoCarbu gratuitement et commencez à économiser dès
                aujourd'hui.</p>
            <div class="flex gap-3 justify-center flex-wrap">
                <a href="#"
                    class="inline-flex items-center gap-1.5 bg-white text-primary px-6 py-3 rounded-xl text-[15px] font-semibold hover:bg-primary-light transition-all">
                    <i class="fa-brands fa-google-play"></i> Google Play
                </a>
                <a href="#"
                    class="inline-flex items-center gap-1.5 border-2 border-white/60 text-white px-6 py-3 rounded-xl text-[15px] font-semibold hover:bg-white/10 transition-all">
                    <i class="fa-brands fa-apple"></i> App Store
                </a>
            </div>
        </div>
    </div>

    @include('footer')

    <script>
        // ── Navbar scroll ──
        const nb = document.getElementById('nb');
        const logoTx = document.getElementById('logo-tx');
        const nlLinks = document.querySelectorAll('#nl a');
        const h1 = document.getElementById('h1'),
            h2 = document.getElementById('h2'),
            h3 = document.getElementById('h3');

        window.addEventListener('scroll', () => {
            const sc = scrollY > 50;
            nb.classList.toggle('bg-white/95', sc);
            nb.classList.toggle('backdrop-blur-xl', sc);
            nb.classList.toggle('shadow-[0_1px_20px_rgba(0,0,0,0.08)]', sc);
            nb.classList.toggle('py-3', sc);
            nb.classList.toggle('py-[18px]', !sc);
            logoTx.classList.toggle('text-text-main', sc);
            logoTx.classList.toggle('text-white', !sc);
            nlLinks.forEach(a => {
                if (!a.href.includes('/about')) {
                    a.classList.toggle('text-muted', sc);
                    a.classList.toggle('text-white/85', !sc);
                }
            });
            [h1, h2, h3].forEach(h => {
                h.classList.toggle('bg-text-main', sc);
                h.classList.toggle('bg-white', !sc);
            });
        });

        // ── Mobile menu ──
        function toggleMM() {
            const mm = document.getElementById('mm');
            mm.classList.toggle('hidden');
            mm.classList.toggle('flex');
        }

        function closeMM() {
            const mm = document.getElementById('mm');
            mm.classList.add('hidden');
            mm.classList.remove('flex');
        }
    </script>
</body>

</html>
