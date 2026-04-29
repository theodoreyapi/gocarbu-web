<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Conditions d'utilisation — GoCarbu</title>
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
                        accent: '#37474F',
                        'accent-light': '#ECEFF1',
                        ok: '#10B981',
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

        .sec-body.collapsed {
            display: none;
        }

        .sec-toggle {
            transition: transform .3s;
        }
    </style>
</head>

<body class="text-text-main overflow-x-hidden bg-bg">

    @include('header')

    <!-- ═══════════════════════════════════════════ PAGE HERO ═══════════════════════════════════════════ -->
    <div class="bg-gradient-to-br from-[#1A1A2E] via-[#16213E] to-[#263238] pt-[140px] pb-20 relative overflow-hidden">
        <div
            class="absolute w-[400px] h-[400px] rounded-full opacity-[0.15] blur-[80px] bg-[#455A64] -top-24 -right-20 pointer-events-none">
        </div>
        <div
            class="absolute w-[300px] h-[300px] rounded-full opacity-[0.15] blur-[80px] bg-primary -bottom-20 -left-20 pointer-events-none">
        </div>
        <div class="max-w-[700px] mx-auto px-6 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 bg-[rgba(69,90,100,0.35)] border border-[rgba(69,90,100,0.5)] text-[#B0BEC5] text-[12.5px] font-semibold px-3.5 py-1.5 rounded-full mb-5">
                <i class="fa-solid fa-gavel"></i> Légal
            </div>
            <h1 class="text-[clamp(30px,4vw,50px)] font-black text-white leading-[1.1] mb-4 tracking-tight">
                Conditions d'utilisation
            </h1>
            <div class="flex items-center justify-center gap-5 flex-wrap mt-5">
                <span class="flex items-center gap-1.5 text-[13px] text-white/65"><i class="fa-solid fa-calendar"></i>
                    Mise à jour : 1er janvier 2026</span>
                <span class="flex items-center gap-1.5 text-[13px] text-white/65"><i class="fa-solid fa-file"></i>
                    Version 1.0.0</span>
                <span class="flex items-center gap-1.5 text-[13px] text-white/65"><i class="fa-solid fa-clock"></i>
                    Lecture : ~7 min</span>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════ LAYOUT ═══════════════════════════════════════════ -->
    <div class="bg-bg">
        <div class="max-w-6xl mx-auto px-6 py-14 pb-20 grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-12 items-start">

            <!-- ── SIDEBAR ── -->
            <aside class="lg:sticky lg:top-[90px]">
                <!-- TOC -->
                <div class="bg-white border border-border rounded-2xl p-5 mb-4">
                    <h3 class="text-[12px] font-bold text-muted uppercase tracking-widest mb-3.5">Table des matières
                    </h3>
                    <ul class="flex flex-col gap-0.5">
                        <li><a href="#s1" data-toc
                                class="toc-link active-toc flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium transition-all bg-accent-light text-accent"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-accent text-white flex items-center justify-center text-[10px] font-bold flex-shrink-0">1</span>Acceptation</a>
                        </li>
                        <li><a href="#s2" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">2</span>Description
                                du service</a></li>
                        <li><a href="#s3" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">3</span>Compte
                                utilisateur</a></li>
                        <li><a href="#s4" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">4</span>Abonnement
                                Premium</a></li>
                        <li><a href="#s5" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">5</span>Propriété
                                intellectuelle</a></li>
                        <li><a href="#s6" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">6</span>Responsabilités</a>
                        </li>
                        <li><a href="#s7" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">7</span>Résiliation</a>
                        </li>
                        <li><a href="#s8" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">8</span>Droit
                                applicable</a></li>
                    </ul>
                </div>
                <!-- Warning box -->
                <div
                    class="bg-yellow-50 border border-yellow-300 rounded-xl p-3.5 text-[13px] text-yellow-900 leading-relaxed">
                    <strong class="block mb-1 text-[13.5px]"><i class="fa-solid fa-triangle-exclamation"></i> À
                        noter</strong>
                    En utilisant GoCarbu, vous acceptez l'intégralité de ces conditions.
                </div>
            </aside>

            <!-- ── CONTENT ── -->
            <main class="flex flex-col gap-5">

                <!-- Section 1 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s1">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            1</div>
                        <h2 class="text-[18px] font-bold flex-1">Acceptation des conditions</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">En téléchargeant, installant ou
                            utilisant l'application GoCarbu, vous acceptez sans réserve les présentes conditions
                            d'utilisation. Si vous n'acceptez pas ces conditions, veuillez ne pas utiliser
                            l'application.</p>
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">GoCarbu est une application de
                            gestion automobile développée et éditée par <strong class="font-bold text-text-main">GoCarbu
                                SAS</strong>, société de droit ivoirien basée
                            à Abidjan, Plateau, Côte d'Ivoire.</p>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-accent leading-relaxed font-medium">
                            <i class="fa-solid fa-info-circle"></i> &nbsp;Ces conditions peuvent être mises à jour.
                            Vous serez notifié de tout changement substantiel. L'utilisation continue vaut acceptation
                            des nouvelles conditions.
                        </div>
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s2">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            2</div>
                        <h2 class="text-[18px] font-bold flex-1">Description du service</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">GoCarbu offre les services
                            suivants aux automobilistes :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Suivi
                                et gestion de vos véhicules (carburant, entretien, documents)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Localisation
                                des stations-service et garages à proximité avec prix en temps réel</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Alertes
                                et rappels personnalisés pour l'expiration de documents</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Statistiques
                                de consommation et de dépenses automobile</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Mise
                                en relation avec des partenaires vérifiés (stations, garages)</li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-accent leading-relaxed font-medium">
                            <i class="fa-solid fa-circle-info"></i> &nbsp;GoCarbu se réserve le droit de modifier,
                            suspendre ou arrêter tout ou partie du service, avec notification préalable sauf en cas
                            d'urgence technique.
                        </div>
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s3">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            3</div>
                        <h2 class="text-[18px] font-bold flex-1">Compte utilisateur</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Pour utiliser GoCarbu, vous devez
                            créer un compte avec votre numéro de téléphone. Vous vous engagez à :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Fournir
                                des informations exactes et à jour lors de votre inscription</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Maintenir
                                la confidentialité de vos identifiants de connexion</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Notifier
                                immédiatement GoCarbu de toute utilisation non autorisée de votre compte</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Ne pas
                                créer plusieurs comptes pour un même utilisateur</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Ne pas
                                utiliser l'application à des fins illégales ou frauduleuses</li>
                        </ul>
                        <div
                            class="bg-red-50 border-l-4 border-red-500 rounded-r-[10px] px-4 py-3.5 text-[14px] text-red-800 leading-relaxed font-medium">
                            <i class="fa-solid fa-triangle-exclamation"></i> &nbsp;Vous êtes entièrement responsable de
                            toutes les activités réalisées depuis votre compte. GoCarbu ne peut être tenu responsable
                            des accès non autorisés résultant de la compromission de vos identifiants.
                        </div>
                    </div>
                </div>

                <!-- Section 4 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s4">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            4</div>
                        <h2 class="text-[18px] font-bold flex-1">Abonnement Premium</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">GoCarbu propose une version
                            gratuite complète et une version Premium à fonctionnalités avancées.</p>
                        <!-- Price grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 my-3.5">
                            <div class="bg-accent-light border border-[#CFD8DC] rounded-[10px] p-3.5 text-center">
                                <div class="text-[11px] font-bold text-accent uppercase tracking-widest mb-1.5">Mensuel
                                </div>
                                <div class="text-[22px] font-black text-text-main">2 000 F</div>
                                <div class="text-[12px] text-muted mt-0.5">FCFA / mois</div>
                            </div>
                            <div class="bg-accent-light border border-[#CFD8DC] rounded-[10px] p-3.5 text-center">
                                <div class="text-[11px] font-bold text-accent uppercase tracking-widest mb-1.5">Annuel
                                </div>
                                <div class="text-[22px] font-black text-text-main">18 000 F</div>
                                <div class="text-[12px] text-muted mt-0.5">FCFA / an — 2 mois offerts</div>
                            </div>
                        </div>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Le
                                paiement est prélevé via Orange Money, MTN MoMo ou Wave lors de la souscription</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>L'abonnement
                                se renouvelle automatiquement sauf résiliation avant la date de renouvellement</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Vous
                                pouvez annuler à tout moment depuis Profil → Abonnement Premium</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>La
                                résiliation prend effet à la fin de la période en cours (pas de remboursement au
                                prorata)</li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-accent leading-relaxed font-medium">
                            <i class="fa-solid fa-crown"></i> &nbsp;La version gratuite reste disponible après
                            résiliation du Premium. Aucune donnée n'est perdue lors du passage en Gratuit.
                        </div>
                    </div>
                </div>

                <!-- Section 5 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s5">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            5</div>
                        <h2 class="text-[18px] font-bold flex-1">Propriété intellectuelle</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">L'application GoCarbu, son
                            contenu, son interface, ses fonctionnalités et son code source sont la propriété exclusive
                            d'GoCarbu SAS et sont protégés par les lois ivoiriennes et internationales sur la propriété
                            intellectuelle.</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Il est
                                interdit de copier, modifier, décompiler ou distribuer tout ou partie de l'application
                                sans autorisation écrite préalable</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Il est
                                interdit d'utiliser nos marques, logos ou visuels sans autorisation écrite</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Il est
                                interdit de créer des œuvres dérivées à partir de notre application</li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-accent leading-relaxed font-medium">
                            <i class="fa-solid fa-check-circle"></i> &nbsp;Les données que vous saisissez dans
                            l'application (véhicules, entretiens, documents) vous appartiennent et restent votre
                            propriété. GoCarbu ne revendique aucun droit sur vos données personnelles.
                        </div>
                    </div>
                </div>

                <!-- Section 6 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s6">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            6</div>
                        <h2 class="text-[18px] font-bold flex-1">Responsabilités & limites</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">GoCarbu met tout en œuvre pour
                            assurer l'exactitude et la disponibilité du service, mais ne peut garantir :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>L'exactitude
                                en temps réel des prix carburant affichés (mis à jour par les partenaires)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>La
                                disponibilité ininterrompue du service (maintenance, incidents techniques)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>L'absence
                                totale d'erreurs dans l'application</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>La
                                disponibilité des garages et stations partenaires listés</li>
                        </ul>
                        <div
                            class="bg-red-50 border-l-4 border-red-500 rounded-r-[10px] px-4 py-3.5 text-[14px] text-red-800 leading-relaxed font-medium">
                            <i class="fa-solid fa-triangle-exclamation"></i> &nbsp;GoCarbu ne peut être tenu
                            responsable des dommages directs ou indirects résultant de l'utilisation ou de
                            l'impossibilité d'utiliser le service, des données inexactes affichées, ou des prestations
                            des partenaires référencés.
                        </div>
                    </div>
                </div>

                <!-- Section 7 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s7">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            7</div>
                        <h2 class="text-[18px] font-bold flex-1">Résiliation du compte</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Vous pouvez supprimer votre compte
                            à tout moment depuis <strong class="font-bold text-text-main">Profil → Sécurité → Supprimer
                                mon compte</strong>. Toutes vos données seront effacées définitivement dans un délai de
                            30 jours.</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>La
                                suppression du compte met fin automatiquement à tout abonnement Premium actif</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Les
                                données supprimées ne peuvent pas être récupérées</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Un
                                export de vos données est possible avant suppression (Profil → Mes données)</li>
                        </ul>
                        <p class="text-[14.5px] text-[#334155] leading-[1.8]">GoCarbu peut suspendre ou résilier votre
                            compte sans préavis en cas de violation manifeste des présentes conditions, d'utilisation
                            frauduleuse ou d'activité illégale.</p>
                    </div>
                </div>

                <!-- Section 8 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#CFD8DC] hover:shadow-[0_8px_24px_rgba(55,71,79,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s8">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            8</div>
                        <h2 class="text-[18px] font-bold flex-1">Droit applicable & litiges</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Les présentes conditions
                            d'utilisation sont régies par le droit de la République de Côte d'Ivoire. Tout litige
                            relatif à leur interprétation ou à leur exécution sera soumis à la juridiction compétente
                            ivoirienne.</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Juridiction
                                compétente : Tribunal de commerce d'Abidjan</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Loi
                                applicable : Droit ivoirien (OHADA pour les aspects commerciaux)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Les
                                parties s'engagent à rechercher une solution amiable avant tout recours judiciaire</li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-accent leading-relaxed font-medium">
                            <i class="fa-solid fa-envelope"></i> &nbsp;Pour toute question légale :
                            <strong>legal@GoCarbu.ci</strong><br>Version : <strong>1.0.0</strong> — Mise à jour le
                            <strong>1er janvier 2026</strong>
                        </div>
                    </div>
                </div>

            </main>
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
                a.classList.toggle('text-muted', sc);
                a.classList.toggle('text-white/85', !sc);
            });
            [h1, h2, h3].forEach(h => {
                h.classList.toggle('bg-text-main', sc);
                h.classList.toggle('bg-white', !sc);
            });

            // Active TOC highlight on scroll
            document.querySelectorAll('.legal-section').forEach(sec => {
                const rect = sec.getBoundingClientRect();
                if (rect.top <= 100 && rect.bottom > 100) {
                    setActiveToc(sec.id);
                }
            });
        });

        function setActiveToc(id) {
            document.querySelectorAll('[data-toc]').forEach(a => {
                const num = a.querySelector('.toc-num');
                a.classList.remove('bg-accent-light', 'text-accent', 'font-semibold');
                a.classList.add('text-muted');
                num.classList.remove('bg-accent', 'text-white');
                num.classList.add('bg-bg');
            });
            const active = document.querySelector(`[data-toc][href="#${id}"]`);
            if (active) {
                const num = active.querySelector('.toc-num');
                active.classList.add('bg-accent-light', 'text-accent', 'font-semibold');
                active.classList.remove('text-muted');
                num.classList.add('bg-accent', 'text-white');
                num.classList.remove('bg-bg');
            }
        }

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

        // ── Section accordion ──
        function toggleSec(header) {
            const body = header.nextElementSibling;
            const icon = header.querySelector('.sec-toggle');
            body.classList.toggle('collapsed');
            icon.style.transform = body.classList.contains('collapsed') ? 'rotate(180deg)' : '';
        }

        // ── TOC click: instant active ──
        document.querySelectorAll('[data-toc]').forEach(link => {
            link.addEventListener('click', () => setActiveToc(link.getAttribute('href').slice(1)));
        });
    </script>
</body>

</html>
