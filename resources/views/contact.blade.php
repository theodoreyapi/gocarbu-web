<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact — GoCarbu</title>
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
    </style>
</head>

<body class="text-text-main overflow-x-hidden bg-bg">

    @include('header')

    <!-- ═══════════════════════════════════════════ PAGE HERO ═══════════════════════════════════════════ -->
    <div class="bg-gradient-to-br from-[#1A1A2E] via-[#16213E] to-[#0F3460] pt-[130px] pb-32 relative overflow-hidden">
        <!-- Blobs -->
        <div
            class="absolute w-[500px] h-[500px] rounded-full opacity-[0.12] blur-[80px] bg-primary -top-36 -right-24 pointer-events-none">
        </div>
        <div
            class="absolute w-[400px] h-[400px] rounded-full opacity-[0.12] blur-[80px] bg-info -bottom-24 -left-24 pointer-events-none">
        </div>

        <div class="max-w-[750px] mx-auto px-6 text-center relative z-10">
            <!-- Location badge -->
            <div
                class="inline-flex items-center gap-2 bg-white/[0.08] border border-white/15 text-white/70 text-[12px] font-semibold px-4 py-1.5 rounded-full mb-6 tracking-widest uppercase">
                <i class="fa-solid fa-location-dot text-primary text-[11px]"></i> Abidjan · Côte d'Ivoire
            </div>
            <h1 class="text-[clamp(36px,5vw,62px)] font-black text-white leading-[1.08] mb-5 tracking-tight">
                Parlons de votre <span class="text-primary">projet</span>
            </h1>
            <p class="text-[17px] text-white/65 leading-relaxed">
                Une question sur l'app, une demande de partenariat, un bug à signaler ?<br>
                L'équipe GoCarbu vous répond sous 24h ouvrées.
            </p>
        </div>

        <!-- Contact cards — overlapping hero bottom -->
        <div class="max-w-6xl mx-auto px-6 relative z-10 mt-14">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Email -->
                <a href="mailto:support@gocarbu.com"
                    class="no-underline bg-white rounded-2xl p-6 flex items-start gap-4 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(0,0,0,0.12)] transition-all duration-300 group">
                    <div
                        class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                        <i
                            class="fa-solid fa-envelope text-primary text-lg group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <div>
                        <div class="text-[15px] font-bold text-text-main mb-0.5">Email</div>
                        <div class="text-[13.5px] font-semibold text-primary mb-0.5">support@gocarbu.com</div>
                        <div class="text-[12.5px] text-muted">Réponse sous 24h</div>
                    </div>
                </a>
                <!-- Téléphone -->
                <a href="tel:+22507000000"
                    class="no-underline bg-white rounded-2xl p-6 flex items-start gap-4 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(0,0,0,0.12)] transition-all duration-300 group">
                    <div
                        class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                        <i
                            class="fa-solid fa-phone text-primary text-lg group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <div>
                        <div class="text-[15px] font-bold text-text-main mb-0.5">Téléphone</div>
                        <div class="text-[13.5px] font-semibold text-primary mb-0.5">+225 07 00 00 00 00</div>
                        <div class="text-[12.5px] text-muted">Lun–Ven, 8h–18h GMT</div>
                    </div>
                </a>
                <!-- WhatsApp -->
                <a href="https://wa.me/22507000000" target="_blank"
                    class="no-underline bg-white rounded-2xl p-6 flex items-start gap-4 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(0,0,0,0.12)] transition-all duration-300 group">
                    <div
                        class="w-11 h-11 bg-primary-light rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                        <i
                            class="fa-brands fa-whatsapp text-primary text-lg group-hover:text-white transition-colors duration-300"></i>
                    </div>
                    <div>
                        <div class="text-[15px] font-bold text-text-main mb-0.5">WhatsApp</div>
                        <div class="text-[13.5px] font-semibold text-primary mb-0.5">Chat instantané</div>
                        <div class="text-[12.5px] text-muted">Réponse rapide en journée</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════ FORM + SIDEBAR ═══════════════════════════════════════════ -->
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-8 items-start">

                <!-- ── Contact Form ── -->
                <div class="bg-white rounded-2xl border border-border p-8 shadow-sm">
                    <h2 class="text-[22px] font-black text-text-main mb-1.5">Envoyez-nous un message</h2>
                    <p class="text-[14px] text-muted mb-7">Remplissez le formulaire — nous revenons vers vous au plus
                        vite.</p>

                    <form id="contact-form" onsubmit="handleSubmit(event)" novalidate>
                        <!-- Name + Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-[13px] font-semibold text-text-main mb-1.5">Nom
                                    complet</label>
                                <input type="text" id="name" placeholder="Awa Koffi"
                                    class="w-full px-4 py-2.5 rounded-xl border border-border text-[13.5px] text-text-main placeholder-gray-300 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all" />
                                <p class="text-[11.5px] text-red-500 mt-1 hidden" id="err-name">Ce champ est requis.
                                </p>
                            </div>
                            <div>
                                <label class="block text-[13px] font-semibold text-text-main mb-1.5">Email</label>
                                <input type="email" id="email" placeholder="vous@exemple.com"
                                    class="w-full px-4 py-2.5 rounded-xl border border-border text-[13.5px] text-text-main placeholder-gray-300 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all" />
                                <p class="text-[11.5px] text-red-500 mt-1 hidden" id="err-email">Email invalide.</p>
                            </div>
                        </div>

                        <!-- Subject -->
                        <div class="mb-4">
                            <label class="block text-[13px] font-semibold text-text-main mb-1.5">Sujet</label>
                            <input type="text" id="subject" placeholder="Partenariat, bug, question..."
                                class="w-full px-4 py-2.5 rounded-xl border border-border text-[13.5px] text-text-main placeholder-gray-300 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all" />
                            <p class="text-[11.5px] text-red-500 mt-1 hidden" id="err-subject">Ce champ est requis.
                            </p>
                        </div>

                        <!-- Message -->
                        <div class="mb-2">
                            <label class="block text-[13px] font-semibold text-text-main mb-1.5">Message</label>
                            <textarea id="message" rows="6" placeholder="Dites-nous tout..." maxlength="1000" oninput="updateCount()"
                                class="w-full px-4 py-3 rounded-xl border border-border text-[13.5px] text-text-main placeholder-gray-300 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all resize-none"></textarea>
                            <p class="text-[11.5px] text-red-500 mt-0.5 hidden" id="err-message">Ce champ est requis.
                            </p>
                        </div>

                        <!-- Counter -->
                        <div class="text-right text-[11.5px] text-muted mb-6">
                            <span id="char-count">0</span>/1000
                        </div>

                        <!-- Submit -->
                        <button type="submit" id="submit-btn"
                            class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white font-bold py-3.5 rounded-xl text-[15px] transition-all hover:-translate-y-px active:translate-y-0">
                            <i class="fa-solid fa-paper-plane"></i> Envoyer le message
                        </button>

                        <!-- Success message -->
                        <div id="success-msg"
                            class="hidden mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 text-[13.5px] font-medium flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-ok"></i> Message envoyé ! Nous vous répondrons sous
                            24h.
                        </div>
                    </form>
                </div>

                <!-- ── Sidebar ── -->
                <div class="flex flex-col gap-4">

                    <!-- Bureau -->
                    <div class="bg-white rounded-2xl border border-border p-6 shadow-sm">
                        <div class="w-10 h-10 bg-primary-light rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-solid fa-location-dot text-primary text-lg"></i>
                        </div>
                        <h3 class="text-[16px] font-bold text-text-main mb-2">Notre bureau</h3>
                        <p class="text-[13.5px] text-muted leading-relaxed">
                            Cocody, Riviera Golf<br>Abidjan, Côte d'Ivoire
                        </p>
                    </div>

                    <!-- Horaires -->
                    <div class="bg-white rounded-2xl border border-border p-6 shadow-sm">
                        <div class="w-10 h-10 bg-primary-light rounded-xl flex items-center justify-center mb-4">
                            <i class="fa-solid fa-clock text-primary text-lg"></i>
                        </div>
                        <h3 class="text-[16px] font-bold text-text-main mb-4">Horaires support</h3>
                        <div class="flex flex-col gap-2.5">
                            <div class="flex justify-between items-center text-[13.5px]">
                                <span class="text-muted">Lundi – Vendredi</span>
                                <span class="font-semibold text-text-main">8h – 18h</span>
                            </div>
                            <div class="h-px bg-border"></div>
                            <div class="flex justify-between items-center text-[13.5px]">
                                <span class="text-muted">Samedi</span>
                                <span class="font-semibold text-text-main">9h – 13h</span>
                            </div>
                            <div class="h-px bg-border"></div>
                            <div class="flex justify-between items-center text-[13.5px]">
                                <span class="text-muted">Dimanche</span>
                                <span class="font-semibold text-red-400">Fermé</span>
                            </div>
                        </div>
                    </div>

                    <!-- Station CTA -->
                    <div class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl p-6">
                        <h3 class="text-[16px] font-bold text-white mb-2">Vous êtes une station ?</h3>
                        <p class="text-[13px] text-white/80 leading-relaxed mb-4">
                            Rejoignez le réseau GoCarbu et touchez des milliers d'automobilistes en Côte d'Ivoire.
                        </p>
                        <a href="mailto:partenaires@gocarbu.com"
                            class="inline-block bg-white/15 hover:bg-white/25 border border-white/30 text-white text-[12.5px] font-semibold px-4 py-2 rounded-lg transition-all no-underline">
                            partenaires@gocarbu.com
                        </a>
                    </div>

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
                if (!a.href.includes('/contact')) {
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

        // ── Char counter ──
        function updateCount() {
            const msg = document.getElementById('message');
            document.getElementById('char-count').textContent = msg.value.length;
        }

        // ── Form validation & submit ──
        function handleSubmit(e) {
            e.preventDefault();
            let valid = true;

            const fields = [{
                    id: 'name',
                    errId: 'err-name',
                    check: v => v.trim().length > 0
                },
                {
                    id: 'email',
                    errId: 'err-email',
                    check: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)
                },
                {
                    id: 'subject',
                    errId: 'err-subject',
                    check: v => v.trim().length > 0
                },
                {
                    id: 'message',
                    errId: 'err-message',
                    check: v => v.trim().length > 0
                },
            ];

            fields.forEach(({
                id,
                errId,
                check
            }) => {
                const input = document.getElementById(id);
                const err = document.getElementById(errId);
                if (!check(input.value)) {
                    err.classList.remove('hidden');
                    input.classList.add('border-red-400');
                    valid = false;
                } else {
                    err.classList.add('hidden');
                    input.classList.remove('border-red-400');
                }
            });

            if (!valid) return;

            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Envoi en cours…';

            setTimeout(() => {
                btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Envoyer le message';
                btn.disabled = false;
                document.getElementById('contact-form').reset();
                document.getElementById('char-count').textContent = '0';
                document.getElementById('success-msg').classList.remove('hidden');
                setTimeout(() => document.getElementById('success-msg').classList.add('hidden'), 5000);
            }, 1500);
        }
    </script>
</body>

</html>
