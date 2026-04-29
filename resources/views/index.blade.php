<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GoCarbu — L'app automobile N°1 en Côte d'Ivoire</title>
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
                    animation: {
                        float0: 'float 3s ease-in-out infinite 0s',
                        float1: 'float 3s ease-in-out infinite 1.5s',
                        float2: 'float 3s ease-in-out infinite 0.75s',
                    },
                    keyframes: {
                        float: {
                            '0%,100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-8px)'
                            }
                        },
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .animate-float0 {
            animation: float 3s ease-in-out infinite 0s;
        }

        .animate-float1 {
            animation: float 3s ease-in-out infinite 1.5s;
        }

        .animate-float2 {
            animation: float 3s ease-in-out infinite 0.75s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .fc:hover::before {
            transform: scaleX(1) !important;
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

        .sc-grid::-webkit-scrollbar {
            display: none;
        }

        .sc-grid {
            scrollbar-width: none;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-scaleIn {
            animation: scaleIn 0.25s ease;
        }
    </style>
</head>

<body class="text-text-main overflow-x-hidden">

    @include('header')

    <!-- ═══════════════════════════════════════════ HERO ═══════════════════════════════════════════ -->
    <section
        class="min-h-screen bg-gradient-to-br from-[#1A1A2E] via-[#16213E] to-[#0F3460] flex items-center pt-20 relative overflow-hidden">
        <!-- Blobs -->
        <div
            class="absolute w-[600px] h-[600px] rounded-full opacity-[0.12] blur-[80px] bg-primary -top-36 -right-36 pointer-events-none">
        </div>
        <div
            class="absolute w-[500px] h-[500px] rounded-full opacity-[0.12] blur-[80px] bg-info -bottom-36 -left-36 pointer-events-none">
        </div>

        <div
            class="max-w-6xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20 items-center relative z-10">
            <!-- Left -->
            <div>
                <div
                    class="inline-flex items-center gap-2 bg-[rgba(255,107,53,0.18)] border border-[rgba(255,107,53,0.35)] text-[#FF8C61] text-[12.5px] font-semibold px-3.5 py-1.5 rounded-full mb-5">
                    <i class="fa-solid fa-star"></i> #1 Application automobile en Côte d'Ivoire
                </div>
                <h1 class="text-[clamp(34px,5vw,58px)] font-black leading-[1.1] text-white mb-4 tracking-tight">
                    Trouvez la <span class="text-primary">meilleure station</span> autour de vous
                </h1>
                <p class="text-[17px] text-white/70 leading-relaxed mb-9">
                    Comparez les prix du carburant en temps réel, localisez les garages, gérez vos documents de véhicule
                    — tout en un seul endroit.
                </p>
                <div class="flex gap-3 flex-wrap mb-11">
                    <a href="#how"
                        class="inline-flex items-center gap-2 px-8 py-4 rounded-[13px] text-base font-semibold border border-white/40 text-white bg-transparent hover:bg-white/10 transition-all">
                        <i class="fa-solid fa-circle-play"></i> Voir comment ça marche
                    </a>
                </div>
                <div class="flex gap-3 flex-wrap">
                    <a href="#"
                        class="flex items-center gap-2.5 bg-white/[0.08] border border-white/15 rounded-xl px-[18px] py-[11px] no-underline text-white hover:bg-white/[0.14] hover:-translate-y-0.5 transition-all">
                        <i class="fa-brands fa-google-play text-[22px]"></i>
                        <div class="leading-tight">
                            <span class="block text-[10px] opacity-70">Disponible sur</span>
                            <strong class="text-[13.5px] font-bold">Google Play</strong>
                        </div>
                    </a>
                    <a href="#"
                        class="flex items-center gap-2.5 bg-white/[0.08] border border-white/15 rounded-xl px-[18px] py-[11px] no-underline text-white hover:bg-white/[0.14] hover:-translate-y-0.5 transition-all">
                        <i class="fa-brands fa-apple text-[22px]"></i>
                        <div class="leading-tight">
                            <span class="block text-[10px] opacity-70">Télécharger sur</span>
                            <strong class="text-[13.5px] font-bold">App Store</strong>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right — Phone mockup -->
            <div class="flex justify-center items-center order-first lg:order-last">
                <div class="relative flex justify-center">
                    <!-- Phone -->
                    <div
                        class="w-[255px] h-[510px] bg-gradient-to-br from-[#2D2D44] to-[#1A1A2E] rounded-[38px] border-[7px] border-white/10 shadow-[0_40px_80px_rgba(0,0,0,0.5)] overflow-hidden flex flex-col">
                        <div class="flex-1 bg-bg overflow-hidden relative flex flex-col">
                            <!-- Notch -->
                            <div
                                class="absolute top-0 left-1/2 -translate-x-1/2 w-[76px] h-5 bg-[#1A1A2E] rounded-b-xl z-10">
                            </div>
                            <!-- App content -->
                            <div class="h-full flex flex-col">
                                <!-- Header -->
                                <div class="pt-7 px-3 pb-2.5 bg-gradient-to-br from-primary to-[#FF9A6C]">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="text-[9.5px] text-white/80">Bonjour 👋</div>
                                            <div class="text-sm font-bold text-white mb-2">Kouassi Aya</div>
                                        </div>
                                        <div class="relative">
                                            <div
                                                class="w-[26px] h-[26px] bg-white/20 rounded-full flex items-center justify-center">
                                                <i class="fa-solid fa-bell text-white text-[11px]"></i>
                                            </div>
                                            <div
                                                class="absolute -top-0.5 -right-0.5 w-[10px] h-[10px] bg-red-500 rounded-full border border-primary flex items-center justify-center text-[5px] text-white font-bold">
                                                3</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Body -->
                                <div class="flex-1 px-2 py-1.5 bg-bg overflow-hidden flex flex-col gap-2">
                                    <!-- Banner -->
                                    <div class="bg-gradient-to-br from-[#27AE60] to-[#2ECC71] rounded-[9px] px-3 py-2">
                                        <div class="text-[8px] font-bold text-white mb-0.5">Nouveau : Garages certifiés
                                        </div>
                                        <div class="text-[7px] text-white/80">Des professionnels vérifiés pour votre
                                            auto</div>
                                    </div>
                                    <!-- Vehicle card -->
                                    <div class="bg-white rounded-[9px] p-2 border border-gray-100">
                                        <div class="flex items-center gap-1.5 mb-1.5">
                                            <div
                                                class="w-[26px] h-[26px] bg-text-main rounded-[6px] flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-car text-white text-[10px]"></i>
                                            </div>
                                            <div class="flex-1">
                                                <div class="text-[8px] font-bold text-text-main">Toyota Corolla</div>
                                                <div class="text-[6.5px] text-gray-400">AB 1234 CI • 45 000 km</div>
                                            </div>
                                            <div
                                                class="bg-primary-light rounded px-1 py-0.5 text-[6px] font-bold text-primary">
                                                Principal</div>
                                        </div>
                                        <div class="bg-red-50 rounded px-1.5 py-1 flex items-center gap-1">
                                            <i class="fa-solid fa-triangle-exclamation text-red-500 text-[8px]"></i>
                                            <span class="text-[7px] text-red-500 font-medium">1 document à
                                                renouveler</span>
                                        </div>
                                    </div>
                                    <!-- Quick actions -->
                                    <div class="text-[8px] font-bold text-text-main">Actions rapides</div>
                                    <div class="grid grid-cols-3 gap-1">
                                        <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100">
                                            <div
                                                class="w-[22px] h-[22px] bg-primary-light rounded-full flex items-center justify-center mx-auto mb-0.5">
                                                <i class="fa-solid fa-gas-pump text-primary text-[9px]"></i>
                                            </div>
                                            <div class="text-[6.5px] font-semibold">Plein</div>
                                        </div>
                                        <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100">
                                            <div
                                                class="w-[22px] h-[22px] bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-0.5">
                                                <i class="fa-solid fa-wrench text-purple-500 text-[9px]"></i>
                                            </div>
                                            <div class="text-[6.5px] font-semibold">Entretien</div>
                                        </div>
                                        <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100">
                                            <div
                                                class="w-[22px] h-[22px] bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-0.5">
                                                <i class="fa-solid fa-file-lines text-yellow-500 text-[9px]"></i>
                                            </div>
                                            <div class="text-[6.5px] font-semibold">Documents</div>
                                        </div>
                                        <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100">
                                            <div
                                                class="w-[22px] h-[22px] bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-0.5">
                                                <i class="fa-solid fa-location-dot text-emerald-500 text-[9px]"></i>
                                            </div>
                                            <div class="text-[6.5px] font-semibold">Stations</div>
                                        </div>
                                        <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100">
                                            <div
                                                class="w-[22px] h-[22px] bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-0.5">
                                                <i class="fa-solid fa-gear text-slate-400 text-[9px]"></i>
                                            </div>
                                            <div class="text-[6.5px] font-semibold">Garages</div>
                                        </div>
                                        <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100">
                                            <div
                                                class="w-[22px] h-[22px] bg-primary-light rounded-full flex items-center justify-center mx-auto mb-0.5">
                                                <i class="fa-solid fa-book-open text-primary text-[9px]"></i>
                                            </div>
                                            <div class="text-[6.5px] font-semibold">Conseils</div>
                                        </div>
                                    </div>
                                    <!-- Nearby stations -->
                                    <div class="flex justify-between items-center">
                                        <div class="text-[8px] font-bold text-text-main">Stations proches</div>
                                        <div class="text-[6.5px] text-primary font-semibold">Voir tout</div>
                                    </div>
                                    <div class="flex gap-1.5">
                                        <div
                                            class="flex-1 bg-white rounded-[8px] border border-gray-100 overflow-hidden">
                                            <div class="h-9 bg-slate-100 flex items-center justify-center"><i
                                                    class="fa-solid fa-location-dot text-gray-300 text-sm"></i></div>
                                            <div class="p-1.5">
                                                <div class="text-[7px] font-bold text-text-main mb-0.5">Total Cocody
                                                </div>
                                                <div class="text-[6px] text-gray-400 mb-1">Bd des Martyrs</div>
                                                <div class="flex justify-between items-center">
                                                    <div class="text-[7.5px] font-bold text-[#27AE60]">615 F/L</div>
                                                    <div class="flex items-center gap-px"><i
                                                            class="fa-solid fa-star text-yellow-400 text-[6px]"></i><span
                                                            class="text-[6px] font-semibold">4.2</span></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex-1 bg-white rounded-[8px] border border-gray-100 overflow-hidden">
                                            <div class="h-9 bg-slate-100 flex items-center justify-center"><i
                                                    class="fa-solid fa-location-dot text-gray-300 text-sm"></i></div>
                                            <div class="p-1.5">
                                                <div class="text-[7px] font-bold text-text-main mb-0.5">Shell Plateau
                                                </div>
                                                <div class="text-[6px] text-gray-400 mb-1">Av. Franchet</div>
                                                <div class="flex justify-between items-center">
                                                    <div class="text-[7.5px] font-bold text-[#27AE60]">620 F/L</div>
                                                    <div class="flex items-center gap-px"><i
                                                            class="fa-solid fa-star text-yellow-400 text-[6px]"></i><span
                                                            class="text-[6px] font-semibold">3.8</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Bottom nav -->
                                <div class="bg-white border-t border-gray-100 flex py-1">
                                    <div class="flex-1 flex flex-col items-center gap-0.5 text-[5.5px] text-primary"><i
                                            class="fa-solid fa-house text-[11px]"></i>Accueil</div>
                                    <div class="flex-1 flex flex-col items-center gap-0.5 text-[5.5px] text-gray-400">
                                        <i class="fa-solid fa-map text-[11px]"></i>Carte
                                    </div>
                                    <div class="flex-1 flex flex-col items-center gap-0.5 text-[5.5px] text-gray-400">
                                        <i class="fa-solid fa-car text-[11px]"></i>Véhicules
                                    </div>
                                    <div class="flex-1 flex flex-col items-center gap-0.5 text-[5.5px] text-gray-400">
                                        <i class="fa-solid fa-gas-pump text-[11px]"></i>Stations
                                    </div>
                                    <div class="flex-1 flex flex-col items-center gap-0.5 text-[5.5px] text-gray-400">
                                        <i class="fa-solid fa-user text-[11px]"></i>Profil
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating badges -->
                    <div
                        class="animate-float0 absolute top-14 -right-8 bg-white rounded-xl px-3 py-2 shadow-[0_8px_28px_rgba(0,0,0,0.14)] flex items-center gap-2 whitespace-nowrap">
                        <div
                            class="w-[30px] h-[30px] rounded-[7px] bg-emerald-100 flex items-center justify-center text-sm">
                            💰</div>
                        <div class="leading-tight"><span class="block text-[9.5px] text-muted">Économies ce
                                mois</span><span class="block text-[12.5px] font-bold text-text-main">12 400
                                FCFA</span></div>
                    </div>
                    <div
                        class="animate-float1 absolute bottom-28 -left-11 bg-white rounded-xl px-3 py-2 shadow-[0_8px_28px_rgba(0,0,0,0.14)] flex items-center gap-2 whitespace-nowrap">
                        <div
                            class="w-[30px] h-[30px] rounded-[7px] bg-blue-100 flex items-center justify-center text-sm">
                            📍</div>
                        <div class="leading-tight"><span class="block text-[9.5px] text-muted">Stations
                                proches</span><span class="block text-[12.5px] font-bold text-text-main">24 autour de
                                vous</span></div>
                    </div>
                    <div
                        class="animate-float2 absolute top-48 -right-14 bg-white rounded-xl px-3 py-2 shadow-[0_8px_28px_rgba(0,0,0,0.14)] flex items-center gap-2 whitespace-nowrap">
                        <div
                            class="w-[30px] h-[30px] rounded-[7px] bg-yellow-100 flex items-center justify-center text-sm">
                            ⭐</div>
                        <div class="leading-tight"><span class="block text-[9.5px] text-muted">Note
                                moyenne</span><span class="block text-[12.5px] font-bold text-text-main">4.7 / 5</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ STATS BAND ═══════════════════════════════════════════ -->
    <div class="bg-primary py-11" id="stats-band">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-10 text-center">
            <div>
                <div class="text-[38px] font-black text-white leading-none stat-num" data-target="50000">0</div>
                <div class="text-[13.5px] text-white/75 mt-1">Téléchargements</div>
            </div>
            <div>
                <div class="text-[38px] font-black text-white leading-none stat-num" data-target="240">0</div>
                <div class="text-[13.5px] text-white/75 mt-1">Stations partenaires</div>
            </div>
            <div>
                <div class="text-[38px] font-black text-white leading-none stat-num" data-target="450">0</div>
                <div class="text-[13.5px] text-white/75 mt-1">Garages référencés</div>
            </div>
            <div>
                <div class="text-[38px] font-black text-white leading-none stat-num" data-target="8">0</div>
                <div class="text-[13.5px] text-white/75 mt-1">Villes couvertes</div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════ FEATURES ═══════════════════════════════════════════ -->
    <section id="feat" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-star"></i> Fonctionnalités
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] mb-3 tracking-tight">
                    Tout ce dont vous avez<br><span class="text-primary">besoin pour rouler serein</span></h2>
                <p class="text-base text-muted leading-relaxed max-w-[550px] mx-auto">Une application pensée pour les
                    automobilistes ivoiriens, avec tous les outils utiles au quotidien.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-14">
                <!-- Feature cards -->
                <div class="fc bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] hover:border-primary transition-all duration-300 relative overflow-hidden"
                    style="border-top: 3px solid transparent;">
                    <div
                        class="w-[52px] h-[52px] bg-primary-light rounded-[14px] flex items-center justify-center text-[22px] mb-4">
                        <i class="fa-solid fa-gas-pump text-primary"></i>
                    </div>
                    <div class="text-[17px] font-bold mb-2">Prix carburant temps réel</div>
                    <div class="text-[13.5px] text-muted leading-relaxed">Comparez l'essence et le gasoil dans les
                        stations autour de vous. Économisez sur chaque plein grâce aux alertes prix personnalisées.
                    </div>
                </div>
                <div
                    class="fc bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] hover:border-primary transition-all duration-300 relative overflow-hidden">
                    <div
                        class="w-[52px] h-[52px] bg-blue-100 rounded-[14px] flex items-center justify-center text-[22px] mb-4">
                        <i class="fa-solid fa-map-location-dot text-info"></i>
                    </div>
                    <div class="text-[17px] font-bold mb-2">Carte interactive</div>
                    <div class="text-[13.5px] text-muted leading-relaxed">Localisez les stations et garages sur une
                        carte avec filtres par distance, type de service et disponibilité en temps réel.</div>
                </div>
                <div
                    class="fc bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] hover:border-primary transition-all duration-300 relative overflow-hidden">
                    <div
                        class="w-[52px] h-[52px] bg-purple-100 rounded-[14px] flex items-center justify-center text-[22px] mb-4">
                        <i class="fa-solid fa-wrench text-purple-500"></i>
                    </div>
                    <div class="text-[17px] font-bold mb-2">Garages & services</div>
                    <div class="text-[13.5px] text-muted leading-relaxed">Trouvez les meilleurs garages, centres de
                        vidange, lavages auto et dépanneurs. Urgence 24h/24 disponible.</div>
                </div>
                <div
                    class="fc bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] hover:border-primary transition-all duration-300 relative overflow-hidden">
                    <div
                        class="w-[52px] h-[52px] bg-emerald-100 rounded-[14px] flex items-center justify-center text-[22px] mb-4">
                        <i class="fa-solid fa-file-shield text-ok"></i>
                    </div>
                    <div class="text-[17px] font-bold mb-2">Carnet de documents</div>
                    <div class="text-[13.5px] text-muted leading-relaxed">Stockez assurance, carte grise, visite
                        technique. Recevez des alertes automatiques avant les expirations.</div>
                </div>
                <div
                    class="fc bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] hover:border-primary transition-all duration-300 relative overflow-hidden">
                    <div
                        class="w-[52px] h-[52px] bg-yellow-100 rounded-[14px] flex items-center justify-center text-[22px] mb-4">
                        <i class="fa-solid fa-screwdriver-wrench text-warn"></i>
                    </div>
                    <div class="text-[17px] font-bold mb-2">Carnet d'entretien</div>
                    <div class="text-[13.5px] text-muted leading-relaxed">Historique complet de vos vidanges, freins,
                        pneus et révisions. Ne ratez plus aucune maintenance.</div>
                </div>
                <div
                    class="fc bg-white border border-border rounded-[18px] p-7 hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.07)] hover:border-primary transition-all duration-300 relative overflow-hidden">
                    <div
                        class="w-[52px] h-[52px] bg-red-100 rounded-[14px] flex items-center justify-center text-[22px] mb-4">
                        <i class="fa-solid fa-chart-line text-red-500"></i>
                    </div>
                    <div class="text-[17px] font-bold mb-2">Statistiques carburant</div>
                    <div class="text-[13.5px] text-muted leading-relaxed">Analysez votre consommation mensuelle,
                        calculez vos dépenses et optimisez votre budget carburant.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ HOW IT WORKS ═══════════════════════════════════════════ -->
    <section id="how" class="py-24 bg-gradient-to-br from-[#1A1A2E] to-[#16213E]">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-[rgba(255,107,53,0.15)] text-[#FF8C61] text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-circle-play"></i> Comment ça marche
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-white leading-[1.15] mb-3 tracking-tight">
                    Démarrez en <span class="text-primary">3 étapes</span> simples</h2>
                <p class="text-base text-white/65 leading-relaxed max-w-[550px] mx-auto">Pas de mot de passe, pas
                    d'email — juste votre numéro de téléphone.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-9 mt-14 relative">
                <!-- connector line (hidden on mobile) -->
                <div
                    class="hidden md:block absolute top-10 left-[calc(16.66%+20px)] right-[calc(16.66%+20px)] h-0.5 bg-[rgba(255,107,53,0.3)]">
                </div>
                <div class="text-center">
                    <div
                        class="w-[78px] h-[78px] rounded-full bg-[rgba(255,107,53,0.14)] border-2 border-[rgba(255,107,53,0.35)] flex items-center justify-center text-[26px] font-black text-primary mx-auto mb-4 relative z-10">
                        1</div>
                    <span class="text-[26px] block mb-1.5">📱</span>
                    <div class="text-[17px] font-bold text-white mb-2">Téléchargez l'app</div>
                    <div class="text-[13.5px] text-white/60 leading-relaxed">Disponible sur Google Play et l'App Store.
                        Gratuit, rapide à installer, léger.</div>
                </div>
                <div class="text-center">
                    <div
                        class="w-[78px] h-[78px] rounded-full bg-[rgba(255,107,53,0.14)] border-2 border-[rgba(255,107,53,0.35)] flex items-center justify-center text-[26px] font-black text-primary mx-auto mb-4 relative z-10">
                        2</div>
                    <span class="text-[26px] block mb-1.5">🔐</span>
                    <div class="text-[17px] font-bold text-white mb-2">Connexion par SMS</div>
                    <div class="text-[13.5px] text-white/60 leading-relaxed">Entrez votre numéro, recevez un code SMS à
                        6 chiffres. Connexion en 10 secondes.</div>
                </div>
                <div class="text-center">
                    <div
                        class="w-[78px] h-[78px] rounded-full bg-[rgba(255,107,53,0.14)] border-2 border-[rgba(255,107,53,0.35)] flex items-center justify-center text-[26px] font-black text-primary mx-auto mb-4 relative z-10">
                        3</div>
                    <span class="text-[26px] block mb-1.5">🚗</span>
                    <div class="text-[17px] font-bold text-white mb-2">Roulez serein</div>
                    <div class="text-[13.5px] text-white/60 leading-relaxed">Trouvez les meilleures stations, gérez vos
                        documents, recevez des alertes.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ SCREENS ═══════════════════════════════════════════ -->
    <section class="py-24 bg-bg">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-mobile-screen"></i> Aperçu
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] tracking-tight">Une
                    interface <span class="text-primary">pensée pour vous</span></h2>
            </div>

            <div class="sc-grid flex gap-[18px] mt-11 overflow-x-auto pb-5">
                <!-- Screen 1: Accueil -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-bg">
                        <div class="bg-gradient-to-br from-primary to-[#FF9A6C] px-2.5 py-2.5">
                            <div class="text-[7px] text-white/80">Bonjour 👋</div>
                            <div class="text-[10px] font-extrabold text-white mb-1.5">Kouassi Aya</div>
                        </div>
                        <div class="flex-1 p-1.5 flex flex-col gap-1 overflow-hidden">
                            <div class="bg-gradient-to-br from-[#27AE60] to-[#2ECC71] rounded-[7px] px-2 py-1.5">
                                <div class="text-[6.5px] font-bold text-white">Nouveau : Garages certifiés</div>
                                <div class="text-[5.5px] text-white/80">Des professionnels vérifiés</div>
                            </div>
                            <div class="bg-white rounded-[7px] p-1.5 border border-gray-100">
                                <div class="flex items-center gap-1 mb-1">
                                    <div
                                        class="w-5 h-5 bg-text-main rounded flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-car text-white text-[8px]"></i>
                                    </div>
                                    <div>
                                        <div class="text-[7px] font-bold">Toyota Corolla</div>
                                        <div class="text-[5.5px] text-gray-400">AB 1234 CI</div>
                                    </div>
                                </div>
                                <div class="bg-red-50 rounded px-1 py-0.5 flex items-center gap-1"><i
                                        class="fa-solid fa-triangle-exclamation text-red-500 text-[6px]"></i><span
                                        class="text-[5.5px] text-red-500">1 doc à renouveler</span></div>
                            </div>
                            <div class="text-[6.5px] font-bold text-text-main">Actions rapides</div>
                            <div class="grid grid-cols-3 gap-0.5">
                                <div class="bg-white rounded px-1 py-1 text-center border border-gray-100">
                                    <div
                                        class="w-4 h-4 bg-primary-light rounded-full flex items-center justify-center mx-auto mb-0.5">
                                        <i class="fa-solid fa-gas-pump text-primary text-[7px]"></i>
                                    </div>
                                    <div class="text-[5.5px] font-semibold">Plein</div>
                                </div>
                                <div class="bg-white rounded px-1 py-1 text-center border border-gray-100">
                                    <div
                                        class="w-4 h-4 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-0.5">
                                        <i class="fa-solid fa-wrench text-purple-500 text-[7px]"></i>
                                    </div>
                                    <div class="text-[5.5px] font-semibold">Entretien</div>
                                </div>
                                <div class="bg-white rounded px-1 py-1 text-center border border-gray-100">
                                    <div
                                        class="w-4 h-4 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-0.5">
                                        <i class="fa-solid fa-file-lines text-yellow-500 text-[7px]"></i>
                                    </div>
                                    <div class="text-[5.5px] font-semibold">Docs</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border-t border-gray-100 flex py-1">
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-primary"><i
                                    class="fa-solid fa-house text-[9px]"></i>Accueil</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-map text-[9px]"></i>Carte</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-car text-[9px]"></i>Véhicules</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-gas-pump text-[9px]"></i>Stations</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-user text-[9px]"></i>Profil</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Accueil</div>
                </div>

                <!-- Screen 2: Map -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-[#1A1A2E]">
                        <div class="flex-1 relative bg-gradient-to-b from-[#1a2535] via-[#162030] to-[#1d2d3e]">
                            <!-- Road lines -->
                            <div
                                class="absolute top-[54%] left-0 right-0 h-1 bg-[rgba(79,195,247,0.18)] border-t border-[rgba(79,195,247,0.3)]">
                            </div>
                            <div
                                class="absolute top-0 bottom-0 left-[54%] w-1 bg-[rgba(79,195,247,0.18)] border-l border-[rgba(79,195,247,0.3)]">
                            </div>
                            <!-- Search bar -->
                            <div
                                class="absolute top-2.5 left-2 right-2 bg-white/12 border border-white/15 rounded-[8px] px-2 py-1.5 flex items-center gap-1">
                                <i class="fa-solid fa-magnifying-glass text-white/60 text-[8px]"></i>
                                <span class="text-[7px] text-white/50">Rechercher...</span>
                            </div>
                            <!-- Markers -->
                            <div class="absolute top-[38%] left-[20%]">
                                <div class="w-[18px] h-[18px] bg-primary rounded-[50%_50%_50%_0] flex items-center justify-center shadow-[0_3px_8px_rgba(255,107,53,0.5)]"
                                    style="transform:rotate(-45deg)">
                                    <i class="fa-solid fa-gas-pump text-white text-[7px]"
                                        style="transform:rotate(45deg)"></i>
                                </div>
                            </div>
                            <div class="absolute top-[58%] left-[58%]">
                                <div class="w-4 h-4 bg-info rounded-[50%_50%_50%_0] flex items-center justify-center shadow-[0_3px_8px_rgba(59,130,246,0.5)]"
                                    style="transform:rotate(-45deg)">
                                    <i class="fa-solid fa-gas-pump text-white text-[6px]"
                                        style="transform:rotate(45deg)"></i>
                                </div>
                            </div>
                            <!-- User location -->
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                                <div
                                    class="w-3.5 h-3.5 bg-primary rounded-full border-[3px] border-white shadow-[0_0_0_4px_rgba(255,107,53,0.25)]">
                                </div>
                            </div>
                            <!-- Bottom card -->
                            <div
                                class="absolute bottom-0 left-0 right-0 bg-[rgba(26,26,46,0.95)] rounded-t-[10px] px-2.5 py-2">
                                <div class="w-6 h-[3px] bg-white/20 rounded mx-auto mb-1.5"></div>
                                <div class="flex justify-between items-center mb-1">
                                    <div class="text-[7px] font-bold text-white">Total Cocody Angré</div>
                                    <div class="bg-[#27AE60] rounded px-1 py-px text-[5.5px] text-white font-bold">
                                        Ouvert</div>
                                </div>
                                <div class="flex gap-2 items-center">
                                    <div class="text-center">
                                        <div class="text-[8.5px] font-extrabold text-primary">615F</div>
                                        <div class="text-[5.5px] text-white/50">Super</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-[8.5px] font-extrabold text-info">580F</div>
                                        <div class="text-[5.5px] text-white/50">Gasoil</div>
                                    </div>
                                    <div
                                        class="ml-auto bg-primary rounded px-1.5 py-0.5 text-[6px] text-white font-bold flex items-center gap-1">
                                        <i class="fa-solid fa-route text-[5px]"></i>Y aller
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#12121E] border-t border-white/[0.06] flex py-1">
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-house text-[9px]"></i>Accueil</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-primary"><i
                                    class="fa-solid fa-map text-[9px]"></i>Carte</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-car text-[9px]"></i>Véhicules</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-gas-pump text-[9px]"></i>Stations</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-user text-[9px]"></i>Profil</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Carte interactive</div>
                </div>

                <!-- Screen 3: Stations -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-bg">
                        <div class="bg-white px-2.5 py-2.5 border-b border-gray-100">
                            <div class="flex justify-between items-center mb-1.5">
                                <div class="text-[10px] font-extrabold text-text-main">Stations-service</div>
                                <div class="text-[6.5px] text-primary font-semibold flex items-center gap-0.5"><i
                                        class="fa-solid fa-location-dot text-[7px]"></i>Carte</div>
                            </div>
                            <div class="bg-gray-100 rounded px-1.5 py-1 flex items-center gap-1 mb-1.5"><i
                                    class="fa-solid fa-magnifying-glass text-gray-400 text-[7px]"></i><span
                                    class="text-[6.5px] text-gray-400">Rechercher...</span></div>
                            <div class="flex gap-1">
                                <div class="bg-primary rounded-full px-2 py-0.5 text-[6px] text-white font-bold">Toutes
                                </div>
                                <div class="bg-gray-100 rounded-full px-2 py-0.5 text-[6px] text-gray-500">Total</div>
                                <div class="bg-gray-100 rounded-full px-2 py-0.5 text-[6px] text-gray-500">Shell</div>
                            </div>
                        </div>
                        <div class="flex-1 overflow-hidden p-1.5 flex flex-col gap-1">
                            <div class="bg-white rounded-[8px] p-2 border border-gray-100">
                                <div class="flex items-center gap-1 mb-1">
                                    <div
                                        class="w-6 h-6 bg-primary-light rounded flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-gas-pump text-primary text-[9px]"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-[7.5px] font-bold">Total Cocody Angré</div>
                                        <div class="text-[6px] text-gray-400">0.3 km · Abidjan</div>
                                    </div>
                                    <div class="text-[7.5px] font-extrabold text-primary">615F</div>
                                </div>
                                <div class="flex gap-1 mb-1">
                                    <div class="bg-gray-100 rounded px-1 py-px text-[5.5px]">Lavage</div>
                                    <div class="bg-gray-100 rounded px-1 py-px text-[5.5px]">ATM</div>
                                    <div
                                        class="ml-auto bg-green-100 rounded px-1 py-px text-[5.5px] text-[#27AE60] font-bold">
                                        Ouvert</div>
                                </div>
                                <div
                                    class="bg-primary-light rounded px-2 py-1 flex items-center justify-center gap-1 text-[6px] text-primary font-bold">
                                    <i class="fa-solid fa-route text-[6px]"></i>Itinéraire
                                </div>
                            </div>
                            <div class="bg-white rounded-[8px] p-2 border border-gray-100 flex items-center gap-1">
                                <div class="w-6 h-6 bg-blue-50 rounded flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-gas-pump text-info text-[9px]"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="text-[7.5px] font-bold">Shell Plateau</div>
                                    <div class="text-[6px] text-gray-400">0.7 km</div>
                                </div>
                                <div class="text-[7.5px] font-extrabold text-primary">620F</div>
                            </div>
                            <div class="bg-white rounded-[8px] p-2 border border-gray-100 flex items-center gap-1">
                                <div
                                    class="w-6 h-6 bg-emerald-100 rounded flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-gas-pump text-ok text-[9px]"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="text-[7.5px] font-bold">Petroci Yopougon</div>
                                    <div class="text-[6px] text-gray-400">1.2 km</div>
                                </div>
                                <div class="text-[7.5px] font-extrabold text-primary">610F</div>
                            </div>
                        </div>
                        <div class="bg-white border-t border-gray-100 flex py-1">
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-house text-[9px]"></i>Accueil</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-map text-[9px]"></i>Carte</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-car text-[9px]"></i>Véhicules</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-primary"><i
                                    class="fa-solid fa-gas-pump text-[9px]"></i>Stations</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-user text-[9px]"></i>Profil</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Stations & prix</div>
                </div>

                <!-- Screen 4: Garages -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-[#141414]">
                        <div class="bg-[#1E1E1E] px-2.5 py-2.5">
                            <div class="text-[10px] font-extrabold text-white mb-1.5">Garages & Services</div>
                            <div class="bg-[#252525] rounded px-1.5 py-1 flex items-center gap-1 mb-1.5"><i
                                    class="fa-solid fa-magnifying-glass text-[#555] text-[7px]"></i><span
                                    class="text-[6.5px] text-[#555]">Rechercher un garage...</span></div>
                            <div class="flex gap-1">
                                <div class="bg-primary rounded-[8px] p-1 flex flex-col items-center gap-px w-8"><i
                                        class="fa-solid fa-screwdriver-wrench text-white text-[9px]"></i><span
                                        class="text-[5px] text-white font-bold">Tous</span></div>
                                <div class="bg-[#252525] rounded-[8px] p-1 flex flex-col items-center gap-px w-8"><i
                                        class="fa-solid fa-garage text-yellow-700 text-[9px]"></i><span
                                        class="text-[5px] text-[#555]">Garage</span></div>
                                <div class="bg-[#252525] rounded-[8px] p-1 flex flex-col items-center gap-px w-8"><i
                                        class="fa-solid fa-oil-can text-blue-600 text-[9px]"></i><span
                                        class="text-[5px] text-[#555]">Vidange</span></div>
                                <div class="bg-[#252525] rounded-[8px] p-1 flex flex-col items-center gap-px w-8"><i
                                        class="fa-solid fa-car-wash text-teal-600 text-[9px]"></i><span
                                        class="text-[5px] text-[#555]">Lavage</span></div>
                            </div>
                        </div>
                        <div
                            class="bg-[#2A1A1A] border border-[rgba(255,107,53,0.3)] rounded-[8px] mx-2 my-1.5 px-2 py-1.5 flex items-center gap-1.5">
                            <div
                                class="w-[22px] h-[22px] bg-[rgba(255,107,53,0.15)] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-bolt text-primary text-[9px]"></i>
                            </div>
                            <div class="flex-1">
                                <div class="text-[6.5px] font-bold text-primary">Assistance urgente</div>
                                <div class="text-[5.5px] text-[#777]">Mécanicien disponible</div>
                            </div>
                            <div class="bg-primary rounded px-1.5 py-0.5 text-[6px] text-white font-bold">SOS</div>
                        </div>
                        <div class="flex-1 overflow-hidden px-2 flex flex-col gap-1">
                            <div class="bg-[#1E1E1E] border border-[#2A2A2A] rounded-[8px] p-2">
                                <div class="flex items-center gap-1 mb-1">
                                    <div
                                        class="w-6 h-6 bg-purple-900/30 rounded flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-wrench text-purple-500 text-[9px]"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-[7.5px] font-bold text-white">Garage Central Auto</div>
                                        <div class="text-[6px] text-[#555]">0.5 km · ⭐ 4.9</div>
                                    </div>
                                </div>
                                <div class="text-[7.5px] font-extrabold text-primary">À partir de 5 000 F</div>
                            </div>
                            <div
                                class="bg-[#1E1E1E] border border-[#2A2A2A] rounded-[8px] p-2 flex items-center gap-1">
                                <div
                                    class="w-6 h-6 bg-blue-900/30 rounded flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-oil-can text-blue-600 text-[9px]"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="text-[7.5px] font-bold text-white">Flash Vidange Express</div>
                                    <div class="text-[6px] text-[#555]">0.8 km · ⭐ 4.7</div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#12121E] border-t border-white/[0.06] flex py-1">
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-house text-[9px]"></i>Accueil</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-map text-[9px]"></i>Carte</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-car text-[9px]"></i>Véhicules</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-500"><i
                                    class="fa-solid fa-gas-pump text-[9px]"></i>Stations</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-primary"><i
                                    class="fa-solid fa-user text-[9px]"></i>Profil</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Garages</div>
                </div>

                <!-- Screen 5: Vehicle -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-bg">
                        <div class="bg-white px-2.5 pt-2.5 border-b border-gray-100">
                            <div class="text-[10px] font-extrabold text-text-main mb-2">Toyota Corolla</div>
                            <div class="bg-gray-100 rounded-[8px] px-2 py-1.5 flex items-center gap-1.5 mb-2">
                                <div
                                    class="w-7 h-7 bg-text-main rounded-[7px] flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-car text-white text-[11px]"></i>
                                </div>
                                <div>
                                    <div class="text-[8px] font-bold">Toyota Corolla 2020</div>
                                    <div class="text-[6px] text-gray-400">AB 1234 CI</div>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-1 mb-2">
                                <div class="bg-gray-100 rounded text-center p-1">
                                    <div class="text-[5.5px] text-gray-400">Kilométrage</div>
                                    <div class="text-[8px] font-extrabold">45 000</div>
                                </div>
                                <div class="bg-gray-100 rounded text-center p-1">
                                    <div class="text-[5.5px] text-gray-400">Carburant</div>
                                    <div class="text-[8px] font-extrabold">Essence</div>
                                </div>
                                <div class="bg-gray-100 rounded text-center p-1">
                                    <div class="text-[5.5px] text-gray-400">Pleins</div>
                                    <div class="text-[8px] font-extrabold">6</div>
                                </div>
                            </div>
                            <div class="flex border-b border-gray-100">
                                <div
                                    class="flex-1 text-center pb-1.5 text-[7px] font-bold text-primary border-b-2 border-primary">
                                    Documents</div>
                                <div class="flex-1 text-center pb-1.5 text-[7px] text-gray-400">Entretiens</div>
                                <div class="flex-1 text-center pb-1.5 text-[7px] text-gray-400">Carburant</div>
                            </div>
                        </div>
                        <div class="flex-1 overflow-hidden p-1.5 flex flex-col gap-1">
                            <div class="bg-white rounded-[7px] p-1.5 flex items-center border border-gray-100">
                                <div class="flex-1">
                                    <div class="text-[7px] font-bold">Assurance NSIA</div>
                                    <div class="text-[6px] text-gray-400">Expire le 15/04/2026</div>
                                </div>
                                <div class="bg-yellow-50 rounded px-1.5 py-px text-[6px] text-warn font-bold">Bientôt
                                </div>
                            </div>
                            <div class="bg-white rounded-[7px] p-1.5 flex items-center border border-gray-100">
                                <div class="flex-1">
                                    <div class="text-[7px] font-bold">Visite technique</div>
                                    <div class="text-[6px] text-gray-400">Expire le 20/08/2026</div>
                                </div>
                                <div class="bg-green-50 rounded px-1.5 py-px text-[6px] text-[#27AE60] font-bold">
                                    Valide</div>
                            </div>
                            <div class="bg-white rounded-[7px] p-1.5 flex items-center border border-gray-100">
                                <div class="flex-1">
                                    <div class="text-[7px] font-bold">Vignette 2026</div>
                                    <div class="text-[6px] text-gray-400">Expire le 31/12/2026</div>
                                </div>
                                <div class="bg-green-50 rounded px-1.5 py-px text-[6px] text-[#27AE60] font-bold">
                                    Valide</div>
                            </div>
                        </div>
                        <div class="bg-white border-t border-gray-100 flex py-1">
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-house text-[9px]"></i>Accueil</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-map text-[9px]"></i>Carte</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-primary"><i
                                    class="fa-solid fa-car text-[9px]"></i>Véhicules</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-gas-pump text-[9px]"></i>Stations</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-user text-[9px]"></i>Profil</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Mon véhicule</div>
                </div>

                <!-- Screen 6: Documents -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-bg">
                        <div class="bg-white px-2.5 pt-2.5 border-b border-gray-100">
                            <div class="text-[10px] font-extrabold text-text-main mb-2">Ajouter un document</div>
                            <div class="grid grid-cols-3 gap-1">
                                <div class="bg-text-main rounded-[7px] px-1 py-1.5 text-center"><i
                                        class="fa-solid fa-file text-white text-[10px] block mb-0.5"></i>
                                    <div class="text-[6px] text-white font-bold">Carte Grise</div>
                                </div>
                                <div class="bg-gray-100 rounded-[7px] px-1 py-1.5 text-center"><i
                                        class="fa-solid fa-shield-halved text-gray-500 text-[10px] block mb-0.5"></i>
                                    <div class="text-[6px] text-gray-500">Assurance</div>
                                </div>
                                <div class="bg-gray-100 rounded-[7px] px-1 py-1.5 text-center"><i
                                        class="fa-solid fa-id-card text-gray-500 text-[10px] block mb-0.5"></i>
                                    <div class="text-[6px] text-gray-500">Permis</div>
                                </div>
                            </div>
                        </div>
                        <div class="flex-1 overflow-hidden p-2 flex flex-col gap-1.5">
                            <div>
                                <div class="text-[6.5px] font-bold mb-0.5">Numéro du document</div>
                                <div
                                    class="bg-gray-100 border border-gray-200 rounded-[7px] px-2 py-1.5 text-[6.5px] text-gray-400">
                                    Ex: AB-123-CD</div>
                            </div>
                            <div>
                                <div class="text-[6.5px] font-bold mb-0.5">Date d'expiration</div>
                                <div
                                    class="bg-gray-100 border border-gray-200 rounded-[7px] px-2 py-1.5 text-[6.5px] text-gray-400 flex justify-between">
                                    JJ/MM/AAAA <i class="fa-solid fa-calendar text-primary text-[8px]"></i></div>
                            </div>
                            <div>
                                <div class="text-[6.5px] font-bold mb-1">Photos du document</div>
                                <div class="grid grid-cols-2 gap-1">
                                    <div
                                        class="bg-gray-100 border-2 border-dashed border-gray-300 rounded-[7px] py-2 text-center">
                                        <i class="fa-solid fa-camera text-gray-400 text-[12px] block mb-0.5"></i>
                                        <div class="text-[6px] font-semibold">Recto</div>
                                    </div>
                                    <div
                                        class="bg-gray-100 border-2 border-dashed border-gray-300 rounded-[7px] py-2 text-center">
                                        <i class="fa-solid fa-camera text-gray-400 text-[12px] block mb-0.5"></i>
                                        <div class="text-[6px] font-semibold">Verso</div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-100 rounded-[7px] px-2 py-1.5 flex items-center gap-1">
                                <i class="fa-solid fa-bell text-primary text-[9px]"></i>
                                <div class="flex-1">
                                    <div class="text-[6.5px] font-bold">Rappel automatique</div>
                                    <div class="text-[5.5px] text-gray-400">30 jours avant</div>
                                </div>
                                <div class="w-[22px] h-[13px] bg-primary rounded-full relative flex-shrink-0">
                                    <div class="absolute right-0.5 top-0.5 w-[9px] h-[9px] bg-white rounded-full">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-2 bg-white border-t border-gray-100">
                            <div class="bg-primary rounded-[8px] py-2 text-center text-[7.5px] font-bold text-white">
                                Enregistrer le document</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Documents</div>
                </div>

                <!-- Screen 7: Stats -->
                <div
                    class="flex-shrink-0 w-[195px] bg-white rounded-[18px] border border-border p-3.5 text-center hover:-translate-y-1.5 hover:shadow-[0_20px_40px_rgba(0,0,0,0.09)] transition-all duration-300 cursor-pointer">
                    <div class="h-[310px] rounded-xl mb-2.5 overflow-hidden flex flex-col bg-bg">
                        <div class="bg-white px-2.5 pt-2.5 border-b border-gray-100">
                            <div class="text-[10px] font-extrabold text-text-main mb-2">Statistiques</div>
                            <div class="flex border-b border-gray-100">
                                <div
                                    class="flex-1 text-center pb-1.5 text-[7px] font-bold text-primary border-b-2 border-primary">
                                    ⛽ Carburant</div>
                                <div class="flex-1 text-center pb-1.5 text-[7px] text-gray-400">🔧 Entretiens</div>
                            </div>
                        </div>
                        <div class="flex-1 overflow-hidden p-1.5 flex flex-col gap-1">
                            <div class="grid grid-cols-3 gap-1">
                                <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100"><i
                                        class="fa-solid fa-gas-pump text-primary text-[9px]"></i>
                                    <div class="text-[9px] font-extrabold text-primary mt-0.5">232</div>
                                    <div class="text-[5.5px] text-gray-400">Litres</div>
                                </div>
                                <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100"><i
                                        class="fa-solid fa-money-bill text-primary text-[9px]"></i>
                                    <div class="text-[9px] font-extrabold text-primary mt-0.5">142k</div>
                                    <div class="text-[5.5px] text-gray-400">FCFA</div>
                                </div>
                                <div class="bg-white rounded-[7px] p-1.5 text-center border border-gray-100"><i
                                        class="fa-solid fa-arrow-trend-down text-ok text-[9px]"></i>
                                    <div class="text-[9px] font-extrabold text-ok mt-0.5">51</div>
                                    <div class="text-[5.5px] text-gray-400">F/km</div>
                                </div>
                            </div>
                            <div class="bg-white rounded-[8px] p-2 border border-gray-100">
                                <div class="text-[7px] font-bold mb-2">Dépenses mensuelles</div>
                                <div class="flex items-end gap-0.5 h-[52px] mb-1">
                                    <div class="flex-1 bg-[#FFCDB5] rounded-t" style="height:24px"></div>
                                    <div class="flex-1 bg-[#FFCDB5] rounded-t" style="height:28px"></div>
                                    <div class="flex-1 bg-[#FFCDB5] rounded-t" style="height:22px"></div>
                                    <div class="flex-1 bg-primary rounded-t" style="height:50px"></div>
                                    <div class="flex-1 bg-primary rounded-t" style="height:52px"></div>
                                    <div class="flex-1 bg-primary rounded-t" style="height:48px"></div>
                                </div>
                                <div class="flex gap-px">
                                    <div class="flex-1 text-center text-[5px] text-gray-400">Oct</div>
                                    <div class="flex-1 text-center text-[5px] text-gray-400">Nov</div>
                                    <div class="flex-1 text-center text-[5px] text-gray-400">Déc</div>
                                    <div class="flex-1 text-center text-[5px] text-gray-400">Jan</div>
                                    <div class="flex-1 text-center text-[5px] text-gray-400">Fév</div>
                                    <div class="flex-1 text-center text-[5px] text-primary font-bold">Mar</div>
                                </div>
                            </div>
                            <div class="bg-white rounded-[8px] p-2 border border-gray-100">
                                <div class="text-[7px] font-bold mb-1.5">Stations fréquentées</div>
                                <div>
                                    <div class="flex justify-between mb-0.5">
                                        <div class="text-[6.5px]">Total Cocody</div>
                                        <div class="text-[6.5px] font-bold text-primary">48 800 F</div>
                                    </div>
                                    <div class="h-1 bg-gray-100 rounded">
                                        <div class="h-1 bg-primary rounded" style="width:68%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white border-t border-gray-100 flex py-1">
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-house text-[9px]"></i>Accueil</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-map text-[9px]"></i>Carte</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-primary"><i
                                    class="fa-solid fa-car text-[9px]"></i>Véhicules</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-gas-pump text-[9px]"></i>Stations</div>
                            <div class="flex-1 flex flex-col items-center gap-px text-[5px] text-gray-400"><i
                                    class="fa-solid fa-user text-[9px]"></i>Profil</div>
                        </div>
                    </div>
                    <div class="text-[12.5px] font-semibold text-text-main">Statistiques</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ PLANS ═══════════════════════════════════════════ -->
    <section id="plans" class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-crown"></i> Abonnement
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] mb-3 tracking-tight">
                    Choisissez votre <span class="text-primary">plan</span></h2>
                <p class="text-base text-muted leading-relaxed max-w-[550px] mx-auto">Commencez gratuitement, passez en
                    Premium quand vous êtes prêt.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-14 max-w-sm md:max-w-none mx-auto">
                <!-- Free -->
                <div class="rounded-[22px] p-8 border-2 border-border">
                    <div class="text-[13px] font-semibold uppercase tracking-widest text-muted mb-3">Gratuit</div>
                    <div class="text-[38px] font-black leading-none mb-1">0 <span
                            class="text-[15px] font-medium">FCFA</span></div>
                    <div class="text-[12.5px] text-muted mb-7">Pour toujours</div>
                    <ul class="flex flex-col gap-3 mb-7">
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>1 véhicule</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Localisation stations</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Prix carburant</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Articles & conseils</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-xmark text-gray-300 text-[15px]"></i>Documents illimités</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-xmark text-gray-300 text-[15px]"></i>Alertes prix</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-xmark text-gray-300 text-[15px]"></i>Stats avancées</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-xmark text-gray-300 text-[15px]"></i>Sans publicité</li>
                    </ul>
                    <a href="javascript:void(0)" onclick="openPopup('downloadPopup')"
                        class="block text-center py-2.5 border-2 border-border text-muted rounded-[10px] font-semibold hover:bg-bg transition-all">Commencer</a>
                </div>
                <!-- Premium -->
                <div
                    class="rounded-[22px] p-8 border-2 border-primary bg-gradient-to-br from-[#1A1A2E] to-[#16213E] text-white scale-[1.04] relative">
                    <div
                        class="absolute -top-3 left-1/2 -translate-x-1/2 bg-primary text-white text-[11px] font-bold px-4 py-1 rounded-full">
                        ⭐ Plus populaire</div>
                    <div class="text-[13px] font-semibold uppercase tracking-widest text-primary mb-3">Premium</div>
                    <div class="text-[38px] font-black leading-none mb-1 text-white">2 000 <span
                            class="text-[15px] font-medium text-white/70">FCFA</span></div>
                    <div class="text-[12.5px] text-white/60 mb-7">par mois</div>
                    <ul class="flex flex-col gap-3 mb-7">
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Véhicules illimités</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Documents illimités</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Alertes prix carburant</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Statistiques avancées</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Carnet d'entretien complet</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Sans publicité</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Assistance prioritaire</li>
                        <li class="flex items-center gap-2 text-[13.5px] text-white/85"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Réductions partenaires</li>
                    </ul>
                    <a href="javascript:void(0)" onclick="openPopup('downloadPopup')"
                        class="flex items-center justify-center gap-1.5 bg-primary text-white py-2.5 rounded-[10px] font-semibold hover:bg-primary-dark transition-all"><i
                            class="fa-solid fa-crown"></i> Passer en Premium</a>
                </div>
                <!-- Annual -->
                <div class="rounded-[22px] p-8 border-2 border-border">
                    <div class="text-[13px] font-semibold uppercase tracking-widest text-primary mb-3">Premium Annuel
                    </div>
                    <div class="text-[38px] font-black leading-none mb-1">18 000 <span
                            class="text-[15px] font-medium">FCFA</span></div>
                    <div class="text-[12.5px] text-muted mb-7">par an — <strong class="text-ok">2 mois
                            offerts</strong></div>
                    <ul class="flex flex-col gap-3 mb-7">
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Tout ce qu'inclut Premium</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Économisez 22%</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Nouvelles fonctionnalités en
                            avant-première</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Support dédié</li>
                        <li class="flex items-center gap-2 text-[13.5px]"><i
                                class="fa-solid fa-check text-ok text-[15px]"></i>Badge Premium exclusif</li>
                    </ul>
                    <a href="javascript:void(0)" onclick="openPopup('downloadPopup')"
                        class="flex items-center justify-center gap-1.5 bg-primary text-white py-2.5 rounded-[10px] font-semibold hover:bg-primary-dark transition-all">Souscrire
                        annuellement</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ TESTIMONIALS ═══════════════════════════════════════════ -->
    <section class="py-24 bg-bg">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-comment"></i> Avis
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] tracking-tight">Ce que
                    disent nos <span class="text-primary">utilisateurs</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-14">
                <div
                    class="bg-white border border-border rounded-[18px] p-6 hover:shadow-[0_10px_30px_rgba(0,0,0,0.07)] hover:-translate-y-1 transition-all">
                    <div class="text-warn mb-3 tracking-widest text-[15px]">★★★★★</div>
                    <div class="text-[14.5px] text-text-main leading-relaxed mb-4 italic">"Depuis GoCarbu, j'économise
                        en moyenne 8 000 FCFA par mois sur mon carburant. L'app me trouve toujours la station la moins
                        chère autour de moi !"</div>
                    <div class="flex items-center gap-3">
                        <div
                            class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-primary to-[#FF9A6C] flex items-center justify-center text-[15px] font-bold text-white flex-shrink-0">
                            KA</div>
                        <div>
                            <div class="font-bold text-[13.5px]">Kouassi Aya</div>
                            <div class="text-[11.5px] text-muted">Commerçante, Abidjan-Cocody</div>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white border border-border rounded-[18px] p-6 hover:shadow-[0_10px_30px_rgba(0,0,0,0.07)] hover:-translate-y-1 transition-all">
                    <div class="text-warn mb-3 tracking-widest text-[15px]">★★★★★</div>
                    <div class="text-[14.5px] text-text-main leading-relaxed mb-4 italic">"Les rappels d'expiration de
                        l'assurance m'ont sauvé deux fois. Et le carnet d'entretien numérique est tellement pratique
                        pour suivre ma voiture."</div>
                    <div class="flex items-center gap-3">
                        <div
                            class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-info to-blue-800 flex items-center justify-center text-[15px] font-bold text-white flex-shrink-0">
                            BK</div>
                        <div>
                            <div class="font-bold text-[13.5px]">Bamba Koné</div>
                            <div class="text-[11.5px] text-muted">Chauffeur VTC, Bouaké</div>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white border border-border rounded-[18px] p-6 hover:shadow-[0_10px_30px_rgba(0,0,0,0.07)] hover:-translate-y-1 transition-all">
                    <div class="text-warn mb-3 tracking-widest text-[15px]">★★★★☆</div>
                    <div class="text-[14.5px] text-text-main leading-relaxed mb-4 italic">"L'appli de dépannage
                        d'urgence m'a trouvé un garage à 2h du matin quand ma voiture est tombée en panne. Vraiment
                        indispensable !"</div>
                    <div class="flex items-center gap-3">
                        <div
                            class="w-[42px] h-[42px] rounded-full bg-gradient-to-br from-ok to-emerald-700 flex items-center justify-center text-[15px] font-bold text-white flex-shrink-0">
                            NA</div>
                        <div>
                            <div class="font-bold text-[13.5px]">N'Guessan Ahou</div>
                            <div class="text-[11.5px] text-muted">Cadre, Yamoussoukro</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ PARTNERS CTA ═══════════════════════════════════════════ -->
    <section id="part" class="py-24 bg-gradient-to-br from-primary to-primary-dark">
        <div class="max-w-[880px] mx-auto px-6 text-center">
            <h2 class="text-[clamp(26px,4vw,42px)] font-black text-white mb-4">Vous gérez une station ou un garage ?
            </h2>
            <p class="text-base text-white/80 mb-10 leading-relaxed">Rejoignez le réseau GoCarbu et boostez votre
                visibilité. Des milliers d'automobilistes cherchent vos services chaque jour depuis l'application.</p>
            <div class="flex gap-3 justify-center flex-wrap mb-14">
                <a href="javascript:void(0)" onclick="openPopup('proPopup')"
                    class="inline-flex items-center gap-1.5 bg-white text-primary px-6 py-3 rounded-xl text-[15px] font-semibold hover:bg-primary-light transition-all"><i
                        class="fa-solid fa-building"></i> Accéder à l'Espace Pro</a>
                <a href="{{ url('contact') }}"
                    class="inline-flex items-center gap-1.5 border-2 border-white text-white px-6 py-3 rounded-xl text-[15px] font-semibold hover:bg-white/10 transition-all"><i
                        class="fa-solid fa-envelope"></i> Nous contacter</a>
            </div>
            <div class="flex gap-7 justify-center flex-wrap items-center">
                <div
                    class="bg-white/14 border border-white/25 rounded-xl px-5 py-3 text-white text-[13.5px] font-bold">
                    ⛽ Station Pro — 12 500 F/mois</div>
                <div
                    class="bg-white/14 border border-white/25 rounded-xl px-5 py-3 text-white text-[13.5px] font-bold">
                    ⭐ Station Premium — 32 500 F/mois</div>
                <div
                    class="bg-white/14 border border-white/25 rounded-xl px-5 py-3 text-white text-[13.5px] font-bold">
                    🔧 Garage Pro — 12 500 F/mois</div>
                <div
                    class="bg-white/14 border border-white/25 rounded-xl px-5 py-3 text-white text-[13.5px] font-bold">
                    🏆 Garage Premium — 32 500 F/mois</div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════ FAQ ═══════════════════════════════════════════ -->
    <section id="faq" class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center">
                <div
                    class="inline-flex items-center gap-1.5 bg-primary-light text-primary text-[11.5px] font-bold px-3 py-1 rounded-full mb-4 uppercase tracking-widest">
                    <i class="fa-solid fa-question"></i> FAQ
                </div>
                <h2 class="text-[clamp(26px,4vw,42px)] font-black text-text-main leading-[1.15] tracking-tight">
                    Questions <span class="text-primary">fréquentes</span></h2>
            </div>
            <div class="max-w-[700px] mx-auto mt-14">
                <div class="faq-item border-b border-border py-5">
                    <div class="faq-q flex justify-between items-center cursor-pointer font-semibold text-[14.5px] gap-4"
                        onclick="toggleFaq(this)">
                        <span>L'application est-elle gratuite ?</span>
                        <i
                            class="faq-icon fa-solid fa-plus text-primary flex-shrink-0 transition-transform duration-300"></i>
                    </div>
                    <div class="faq-answer text-[13.5px] text-muted leading-relaxed">Oui, la version de base est
                        entièrement gratuite et inclut la localisation de stations, les prix carburant et la liste des
                        garages. La version Premium à 2 000 FCFA/mois débloque les fonctionnalités avancées.</div>
                </div>
                <div class="faq-item border-b border-border py-5">
                    <div class="faq-q flex justify-between items-center cursor-pointer font-semibold text-[14.5px] gap-4"
                        onclick="toggleFaq(this)">
                        <span>Comment les prix carburant sont-ils mis à jour ?</span>
                        <i
                            class="faq-icon fa-solid fa-plus text-primary flex-shrink-0 transition-transform duration-300"></i>
                    </div>
                    <div class="faq-answer text-[13.5px] text-muted leading-relaxed">Les prix sont mis à jour par les
                        propriétaires de stations partenaires directement depuis leur espace professionnel. Notre équipe
                        vérifie les données régulièrement pour garantir leur exactitude.</div>
                </div>
                <div class="faq-item border-b border-border py-5">
                    <div class="faq-q flex justify-between items-center cursor-pointer font-semibold text-[14.5px] gap-4"
                        onclick="toggleFaq(this)">
                        <span>Quelles villes sont couvertes ?</span>
                        <i
                            class="faq-icon fa-solid fa-plus text-primary flex-shrink-0 transition-transform duration-300"></i>
                    </div>
                    <div class="faq-answer text-[13.5px] text-muted leading-relaxed">Abidjan, Bouaké, Daloa,
                        Yamoussoukro, San-Pédro, Korhogo, Man et Gagnoa. Nous agrandissons notre réseau chaque mois.
                    </div>
                </div>
                <div class="faq-item border-b border-border py-5">
                    <div class="faq-q flex justify-between items-center cursor-pointer font-semibold text-[14.5px] gap-4"
                        onclick="toggleFaq(this)">
                        <span>Comment fonctionne la connexion par SMS ?</span>
                        <i
                            class="faq-icon fa-solid fa-plus text-primary flex-shrink-0 transition-transform duration-300"></i>
                    </div>
                    <div class="faq-answer text-[13.5px] text-muted leading-relaxed">Entrez votre numéro de téléphone,
                        recevez un code à 6 chiffres par SMS. Pas de mot de passe à retenir. Compatible avec tous les
                        opérateurs CI.</div>
                </div>
                <div class="faq-item border-b border-border py-5">
                    <div class="faq-q flex justify-between items-center cursor-pointer font-semibold text-[14.5px] gap-4"
                        onclick="toggleFaq(this)">
                        <span>Comment référencer mon établissement ?</span>
                        <i
                            class="faq-icon fa-solid fa-plus text-primary flex-shrink-0 transition-transform duration-300"></i>
                    </div>
                    <div class="faq-answer text-[13.5px] text-muted leading-relaxed">Visitez notre Espace Pro ou
                        remplissez le formulaire de demande partenaire depuis l'application. Notre équipe vous contacte
                        dans les 48h.</div>
                </div>
            </div>
        </div>
    </section>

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
            h1.classList.toggle('bg-text-main', sc);
            h1.classList.toggle('bg-white', !sc);
            h2.classList.toggle('bg-text-main', sc);
            h2.classList.toggle('bg-white', !sc);
            h3.classList.toggle('bg-text-main', sc);
            h3.classList.toggle('bg-white', !sc);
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

        // ── FAQ accordion ──
        function toggleFaq(el) {
            el.parentElement.classList.toggle('open');
        }

        // ── Stats counter animation ──
        const statsBand = document.getElementById('stats-band');
        let done = false;
        new IntersectionObserver(entries => {
            if (entries[0].isIntersecting && !done) {
                done = true;
                document.querySelectorAll('.stat-num').forEach(el => {
                    const target = +el.dataset.target;
                    const duration = 2000;
                    const start = performance.now();
                    (function update(now) {
                        const progress = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        const value = Math.floor(eased * target);
                        el.textContent = value >= 1000 ?
                            value.toLocaleString('fr-FR') + '+' :
                            value + (target < 20 ? '' : '+');
                        if (progress < 1) requestAnimationFrame(update);
                    })(start);
                });
            }
        }, {
            threshold: 0.3
        }).observe(statsBand);

        // ── Smooth scroll for anchor links ──
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const href = a.getAttribute('href');
                if (href === '#') return;
                e.preventDefault();
                document.querySelector(href)?.scrollIntoView({
                    behavior: 'smooth'
                });
                closeMM();
            });
        });
    </script>
</body>

</html>
