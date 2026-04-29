<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Politique de confidentialité — GoCarbu</title>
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
                        accent: '#1565C0',
                        'accent-light': '#EFF6FF',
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
    <div class="bg-gradient-to-br from-[#1A1A2E] via-[#16213E] to-[#1565C0] pt-[140px] pb-20 relative overflow-hidden">
        <div
            class="absolute w-[400px] h-[400px] rounded-full opacity-[0.15] blur-[80px] bg-accent -top-24 -right-20 pointer-events-none">
        </div>
        <div
            class="absolute w-[300px] h-[300px] rounded-full opacity-[0.15] blur-[80px] bg-primary -bottom-20 -left-20 pointer-events-none">
        </div>
        <div class="max-w-[700px] mx-auto px-6 text-center relative z-10">
            <div
                class="inline-flex items-center gap-2 bg-[rgba(21,101,192,0.25)] border border-[rgba(21,101,192,0.4)] text-[#90CAF9] text-[12.5px] font-semibold px-3.5 py-1.5 rounded-full mb-5">
                <i class="fa-solid fa-shield-halved"></i> Vie privée
            </div>
            <h1 class="text-[clamp(30px,4vw,50px)] font-black text-white leading-[1.1] mb-4 tracking-tight">
                Politique de confidentialité
            </h1>
            <div class="flex items-center justify-center gap-5 flex-wrap mt-5">
                <span class="flex items-center gap-1.5 text-[13px] text-white/65"><i class="fa-solid fa-calendar"></i>
                    Mise à jour : 1er janvier 2026</span>
                <span class="flex items-center gap-1.5 text-[13px] text-white/65"><i class="fa-solid fa-file"></i>
                    Version 1.0.0</span>
                <span class="flex items-center gap-1.5 text-[13px] text-white/65"><i class="fa-solid fa-clock"></i>
                    Lecture : ~5 min</span>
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
                    <ul class="flex flex-col gap-0.5" id="toc-list">
                        <li><a href="#s1" data-toc
                                class="toc-link active flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">1</span>Introduction</a>
                        </li>
                        <li><a href="#s2" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">2</span>Données
                                collectées</a></li>
                        <li><a href="#s3" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">3</span>Utilisation</a>
                        </li>
                        <li><a href="#s4" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">4</span>Stockage
                                & sécurité</a></li>
                        <li><a href="#s5" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">5</span>Vos
                                droits</a></li>
                        <li><a href="#s6" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">6</span>Cookies
                                & localisation</a></li>
                        <li><a href="#s7" data-toc
                                class="toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl no-underline text-[13.5px] font-medium text-muted hover:bg-accent-light hover:text-accent transition-all"><span
                                    class="toc-num w-5 h-5 rounded-[5px] bg-bg flex items-center justify-center text-[10px] font-bold flex-shrink-0">7</span>Modifications</a>
                        </li>
                    </ul>
                </div>
                <!-- DPO info -->
                <div
                    class="bg-accent-light border border-[#BFDBFE] rounded-xl p-3.5 text-[13px] text-accent leading-relaxed">
                    <strong class="block mb-1"><i class="fa-solid fa-envelope"></i> Contact DPO</strong>
                    privacy@GoCarbu.ci<br>Réponse sous 72h
                </div>
            </aside>

            <!-- ── CONTENT ── -->
            <main class="flex flex-col gap-5">

                <!-- Section 1 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s1">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            1</div>
                        <h2 class="text-[18px] font-bold flex-1">Introduction</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Bienvenue sur GoCarbu. Nous
                            accordons une grande importance à la protection de vos données personnelles. Cette politique
                            explique comment nous collectons, utilisons et protégeons vos informations lorsque vous
                            utilisez notre application mobile et notre site web.</p>
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">En utilisant GoCarbu, vous
                            acceptez les pratiques décrites dans ce document. Si vous n'acceptez pas cette politique,
                            veuillez ne pas utiliser nos services.</p>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-[#1E40AF] leading-relaxed font-medium">
                            <i class="fa-solid fa-shield-check"></i> &nbsp;Nous nous engageons à ne jamais vendre,
                            louer ou partager vos données personnelles à des tiers à des fins commerciales.
                        </div>
                    </div>
                </div>

                <!-- Section 2 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s2">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            2</div>
                        <h2 class="text-[18px] font-bold flex-1">Données collectées</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Nous collectons uniquement les
                            données nécessaires au bon fonctionnement d'GoCarbu :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Informations
                                de compte : nom, numéro de téléphone, ville de résidence</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Données
                                véhicules : marque, modèle, kilométrage, type de carburant</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Historique
                                carburant et entretiens que vous saisissez volontairement</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Documents
                                : photos des assurances, cartes grises, permis (stockés de manière chiffrée)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Localisation
                                GPS (uniquement si vous l'autorisez) pour trouver les stations et garages proches</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Données
                                d'utilisation anonymisées pour améliorer l'application</li>
                        </ul>
                        <p class="text-[14.5px] text-[#334155] leading-[1.8]">Nous ne collectons pas vos informations
                            financières, votre historique de navigation externe ou vos contacts téléphoniques.</p>
                    </div>
                </div>

                <!-- Section 3 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s3">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            3</div>
                        <h2 class="text-[18px] font-bold flex-1">Utilisation des données</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Vos données sont utilisées
                            exclusivement pour :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Fournir
                                les fonctionnalités de l'application (suivi véhicule, rappels, prix carburant)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Vous
                                envoyer des notifications de rappel que vous avez configurées</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Améliorer
                                nos services grâce à des statistiques anonymes</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Répondre
                                à vos demandes de support technique</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Calculer
                                votre itinéraire vers une station ou un garage</li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-[#1E40AF] leading-relaxed font-medium">
                            <i class="fa-solid fa-ban"></i> &nbsp;Nous ne vendons, ne louons et ne partageons jamais
                            vos données personnelles avec des tiers à des fins commerciales ou publicitaires.
                        </div>
                    </div>
                </div>

                <!-- Section 4 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s4">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            4</div>
                        <h2 class="text-[18px] font-bold flex-1">Stockage & sécurité</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Vos données sont stockées sur des
                            serveurs sécurisés situés en Côte d'Ivoire et en Europe. Nous utilisons le chiffrement
                            SSL/TLS pour toutes les transmissions de données entre votre appareil et nos serveurs.</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Chiffrement
                                de bout en bout pour vos données sensibles (documents, photos)</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Sauvegardes
                                régulières et sécurisées avec redondance</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Accès
                                aux données restreint uniquement aux membres autorisés de notre équipe</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Authentification
                                forte requise pour accéder à votre compte</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Audits
                                de sécurité réguliers par des prestataires indépendants</li>
                        </ul>
                        <p class="text-[14.5px] text-[#334155] leading-[1.8]">En cas de violation de données
                            susceptible de vous affecter, nous vous en informerons dans les 72 heures conformément à la
                            réglementation applicable.</p>
                    </div>
                </div>

                <!-- Section 5 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s5">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            5</div>
                        <h2 class="text-[18px] font-bold flex-1">Vos droits</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Conformément à la réglementation
                            sur la protection des données, vous disposez des droits suivants :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span><span><strong
                                        class="font-bold text-text-main">Droit d'accès</strong> : consulter toutes les
                                    données que nous détenons sur vous</span></li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span><span><strong
                                        class="font-bold text-text-main">Droit de rectification</strong> : corriger des
                                    données inexactes ou incomplètes</span></li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span><span><strong
                                        class="font-bold text-text-main">Droit à l'effacement</strong> : supprimer
                                    votre compte et toutes vos données associées</span></li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span><span><strong
                                        class="font-bold text-text-main">Droit à la portabilité</strong> : exporter vos
                                    données dans un format lisible (JSON, CSV)</span></li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span><span><strong
                                        class="font-bold text-text-main">Droit d'opposition</strong> : refuser
                                    certaines utilisations spécifiques de vos données</span></li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span><span><strong
                                        class="font-bold text-text-main">Droit à la limitation</strong> : demander la
                                    restriction du traitement de vos données</span></li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-[#1E40AF] leading-relaxed font-medium">
                            <i class="fa-solid fa-envelope"></i> &nbsp;Pour exercer ces droits, contactez notre DPO à
                            <strong>privacy@GoCarbu.ci</strong>. Nous répondons sous 72 heures ouvrables.
                        </div>
                    </div>
                </div>

                <!-- Section 6 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s6">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            6</div>
                        <h2 class="text-[18px] font-bold flex-1">Cookies & localisation</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">GoCarbu utilise uniquement des
                            cookies techniques essentiels au fonctionnement de l'application (authentification,
                            préférences). Aucun cookie publicitaire ou de tracking n'est utilisé.</p>
                        <ul class="flex flex-col gap-2.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>La
                                localisation GPS n'est activée que si vous l'autorisez explicitement via votre téléphone
                            </li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Vous
                                pouvez désactiver la localisation à tout moment dans Profil → Sécurité & confidentialité
                            </li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Sans
                                localisation, les fonctionnalités de base (prix, documents) restent accessibles</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Nous
                                n'enregistrons pas votre historique de déplacements</li>
                        </ul>
                    </div>
                </div>

                <!-- Section 7 -->
                <div class="legal-section bg-white border border-border rounded-[18px] p-7 hover:border-[#BFDBFE] hover:shadow-[0_8px_24px_rgba(21,101,192,0.08)] transition-all duration-300 scroll-mt-24"
                    id="s7">
                    <div class="sec-header flex items-center gap-3.5 mb-5 cursor-pointer select-none"
                        onclick="toggleSec(this)">
                        <div
                            class="w-[38px] h-[38px] rounded-[10px] bg-accent flex items-center justify-center text-sm font-extrabold text-white flex-shrink-0">
                            7</div>
                        <h2 class="text-[18px] font-bold flex-1">Modifications de cette politique</h2>
                        <i class="fa-solid fa-chevron-up sec-toggle text-muted"></i>
                    </div>
                    <div class="sec-body">
                        <p class="text-[14.5px] text-[#334155] leading-[1.8] mb-3.5">Nous pouvons mettre à jour cette
                            politique de confidentialité à tout moment. En cas de changement substantiel affectant vos
                            droits, vous serez notifié par :</p>
                        <ul class="flex flex-col gap-2.5 mb-3.5">
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Une
                                notification push dans l'application GoCarbu</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Un
                                bandeau d'information au prochain lancement de l'app</li>
                            <li class="flex items-start gap-2.5 text-[14.5px] text-[#334155] leading-relaxed"><span
                                    class="w-[7px] h-[7px] rounded-full bg-accent flex-shrink-0 mt-[7px]"></span>Un
                                email si vous nous avez communiqué votre adresse</li>
                        </ul>
                        <div
                            class="bg-accent-light border-l-4 border-accent rounded-r-[10px] px-4 py-3.5 text-[14px] text-[#1E40AF] leading-relaxed font-medium">
                            <i class="fa-solid fa-info-circle"></i> &nbsp;Version actuelle : <strong>1.0.0</strong> —
                            Mise à jour le <strong>1er janvier 2026</strong>. L'utilisation continue de l'application
                            après modification vaut acceptation.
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

            // Active TOC highlight
            document.querySelectorAll('.legal-section').forEach(sec => {
                const rect = sec.getBoundingClientRect();
                if (rect.top <= 100 && rect.bottom > 100) {
                    document.querySelectorAll('[data-toc]').forEach(a => {
                        a.classList.remove('bg-accent-light', 'text-accent');
                        a.classList.add('text-muted');
                        a.querySelector('.toc-num').classList.remove('bg-accent', 'text-white');
                        a.querySelector('.toc-num').classList.add('bg-bg');
                    });
                    const active = document.querySelector(`[data-toc][href="#${sec.id}"]`);
                    if (active) {
                        active.classList.add('bg-accent-light', 'text-accent');
                        active.classList.remove('text-muted');
                        active.querySelector('.toc-num').classList.add('bg-accent', 'text-white');
                        active.querySelector('.toc-num').classList.remove('bg-bg');
                    }
                }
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

        // ── Section accordion toggle ──
        function toggleSec(header) {
            const body = header.nextElementSibling;
            const icon = header.querySelector('.sec-toggle');
            body.classList.toggle('collapsed');
            icon.style.transform = body.classList.contains('collapsed') ? 'rotate(180deg)' : '';
        }

        // ── TOC click: apply active state immediately ──
        document.querySelectorAll('[data-toc]').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelectorAll('[data-toc]').forEach(a => {
                    a.classList.remove('bg-accent-light', 'text-accent');
                    a.classList.add('text-muted');
                    a.querySelector('.toc-num').classList.remove('bg-accent', 'text-white');
                    a.querySelector('.toc-num').classList.add('bg-bg');
                });
                link.classList.add('bg-accent-light', 'text-accent');
                link.classList.remove('text-muted');
                link.querySelector('.toc-num').classList.add('bg-accent', 'text-white');
                link.querySelector('.toc-num').classList.remove('bg-bg');
            });
        });
    </script>
</body>

</html>
