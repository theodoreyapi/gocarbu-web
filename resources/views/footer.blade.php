<footer class="bg-secondary text-white pt-20 pb-10">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-14">
        <div>
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 no-underline mb-1">
                <div class="w-10 h-10 bg-primary rounded-[10px] flex items-center justify-center text-xl">⛽</div>
                <span class="text-lg font-extrabold text-white">GoCarbu</span>
            </a>
            <p class="text-[13.5px] text-white/50 leading-relaxed my-4">L'application automobile numéro 1 en Côte
                d'Ivoire. Trouvez les meilleures stations, gérez vos véhicules et économisez sur votre carburant.
            </p>
            <div class="flex gap-2.5">
                <a href="#"
                    class="w-9 h-9 bg-white/[0.08] rounded-[8px] flex items-center justify-center text-white/60 hover:bg-primary hover:text-white transition-all text-sm no-underline"><i
                        class="fa-brands fa-facebook-f"></i></a>
                <a href="#"
                    class="w-9 h-9 bg-white/[0.08] rounded-[8px] flex items-center justify-center text-white/60 hover:bg-primary hover:text-white transition-all text-sm no-underline"><i
                        class="fa-brands fa-instagram"></i></a>
                <a href="#"
                    class="w-9 h-9 bg-white/[0.08] rounded-[8px] flex items-center justify-center text-white/60 hover:bg-primary hover:text-white transition-all text-sm no-underline"><i
                        class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>
        <div>
            <h4 class="text-[12px] font-bold uppercase tracking-widest text-white/40 mb-4">Application</h4>
            <ul class="flex flex-col gap-2.5">
                <li><a href="{{ url('/') }}#feat"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Fonctionnalités</a>
                </li>
                <li><a href="{{ url('/') }}#plans"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Abonnement</a>
                </li>
                <li><a href="{{ url('/') }}#how"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Comment
                        ça marche</a></li>
                <li><a href="#"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Google
                        Play</a></li>
                <li><a href="#"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">App
                        Store</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-[12px] font-bold uppercase tracking-widest text-white/40 mb-4">Partenaires</h4>
            <ul class="flex flex-col gap-2.5">
                <li><a href="#"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Espace
                        Pro</a></li>
                <li><a href="{{ url('/') }}#part"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Devenir
                        partenaire</a></li>
                <li><a href="{{ url('/') }}#"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Plans
                        & tarifs</a></li>
                <li><a href="#"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">Support
                        partenaire</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-[12px] font-bold uppercase tracking-widest text-white/40 mb-4">Légal & Contact</h4>
            <ul class="flex flex-col gap-2.5">
                <li><a href="{{ url('about') }}"
                        class="{{ Request::is('about') ? 'text-primary' : 'text-white/60 hover:text-primary' }} text-[13.5px] no-underline transition-colors">À
                        propos</a></li>
                <li><a href="{{ url('privacy') }}"
                        class="{{ Request::is('privacy') ? 'text-primary' : 'text-white/60 hover:text-primary' }} text-[13.5px] no-underline transition-colors">Confidentialité</a>
                </li>
                <li><a href="{{ url('terms') }}"
                        class="{{ Request::is('terms') ? 'text-primary' : 'text-white/60 hover:text-primary' }} text-[13.5px] no-underline transition-colors">CGU</a>
                </li>
                <li><a href="{{ url('contact') }}"
                        class="{{ Request::is('contact') ? 'text-primary' : 'text-white/60 hover:text-primary' }} text-[13.5px] no-underline transition-colors">Nous
                        contacter</a></li>
                <li><a href="mailto:support@gocarbu.com"
                        class="text-white/60 hover:text-primary text-[13.5px] no-underline transition-colors">support@gocarbu.com</a>
                </li>
            </ul>
        </div>
    </div>
    <div
        class="max-w-6xl mx-auto px-6 mt-11 pt-5 border-t border-white/[0.08] flex justify-between items-center flex-wrap gap-2.5">
        <p class="text-[12.5px] text-white/32">© {{ date('Y') }} GoCarbu. Tous droits réservés.</p>
        <p class="text-[12.5px] text-white/32">Fait avec ❤️ en Côte d'Ivoire 🇨🇮</p>
    </div>
</footer>

<div id="downloadPopup"
    class="fixed inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-50 hidden p-4">
    <div
        class="bg-white rounded-[2rem] p-8 max-w-md w-full relative animate-scaleIn shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-gray-100">

        <button onclick="closePopup('downloadPopup')"
            class="absolute top-5 right-5 text-gray-400 hover:text-black transition-colors bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-blue-50 rounded-3xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                <i class="fa-solid fa-car-side text-4xl text-blue-600"></i>
            </div>
            <h3 class="text-3xl font-black text-gray-900 tracking-tight">Télécharger <span
                    class="text-blue-600">GoCarbu</span></h3>
            <p class="text-gray-500 mt-2 font-medium">
                L'expérience GoCarbu complète dans votre poche.
            </p>
        </div>

        <div class="space-y-4 mb-8">
            <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-gray-50 transition">
                <div class="text-blue-500 bg-blue-50 w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-gas-pump"></i>
                </div>
                <span class="text-sm text-gray-700"><b>Prix en temps réel</b> & alertes intelligentes</span>
            </div>
            <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-gray-50 transition">
                <div class="text-green-500 bg-green-50 w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <span class="text-sm text-gray-700"><b>Carte interactive</b> haute précision</span>
            </div>
            <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-gray-50 transition">
                <div
                    class="text-purple-500 bg-purple-50 w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <span class="text-sm text-gray-700"><b>Rappels d'entretien</b> & documents</span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3">
            <a href="#"
                class="flex items-center justify-center gap-3 bg-gray-900 text-white py-4 rounded-2xl font-bold hover:bg-black transition-all transform hover:-translate-y-1 shadow-lg">
                <i class="fa-brands fa-apple text-xl"></i> App Store
            </a>
            <a href="#"
                class="flex items-center justify-center gap-3 bg-[#34A853] text-white py-4 rounded-2xl font-bold hover:opacity-90 transition-all transform hover:-translate-y-1 shadow-lg">
                <i class="fa-brands fa-google-play text-lg"></i> Google Play
            </a>
        </div>

        <p class="text-[11px] text-center text-gray-400 mt-6 uppercase tracking-widest font-bold">
            ✨ Gratuit pour tous les utilisateurs
        </p>
    </div>
</div>

<div id="proPopup" class="fixed inset-0 bg-black/90 backdrop-blur-md flex items-center justify-center z-50 hidden p-4">
    <div
        class="bg-gradient-to-b from-[#1e293b] to-[#0f172a] text-white rounded-[2rem] p-8 max-w-md w-full relative animate-scaleIn shadow-[0_0_50px_rgba(30,144,255,0.2)] border border-white/10">

        <button onclick="closePopup('proPopup')"
            class="absolute top-5 right-5 text-white/30 hover:text-white transition-colors bg-white/5 rounded-full w-8 h-8 flex items-center justify-center">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="text-center mb-8">
            <div
                class="w-20 h-20 bg-blue-600/20 rounded-3xl flex items-center justify-center mx-auto mb-4 border border-blue-500/30">
                <i class="fa-solid fa-briefcase text-4xl text-blue-400"></i>
            </div>
            <h3
                class="text-3xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">
                Espace Business
            </h3>
            <p class="text-blue-100/60 mt-2 font-medium">
                Boostez la visibilité de votre établissement
            </p>
        </div>

        <div class="space-y-2 mb-8">
            <div class="flex items-center gap-4 p-3 bg-white/5 rounded-2xl border border-white/5">
                <i class="fa-solid fa-chart-line text-blue-400 w-5"></i>
                <span class="text-sm font-medium text-blue-50/90">Statistiques de fréquentation</span>
            </div>
            <div class="flex items-center gap-4 p-3 bg-white/5 rounded-2xl border border-white/5">
                <i class="fa-solid fa-pen-to-square text-cyan-400 w-5"></i>
                <span class="text-sm font-medium text-blue-50/90">Mise à jour des prix prioritaire</span>
            </div>
            <div class="flex items-center gap-4 p-3 bg-white/5 rounded-2xl border border-white/5">
                <i class="fa-solid fa-bullhorn text-orange-400 w-5"></i>
                <span class="text-sm font-medium text-blue-50/90">Campagnes de promotion ciblées</span>
            </div>
        </div>

        <div class="space-y-3">
            <a href="#"
                class="flex items-center justify-center gap-3 bg-white text-navy-900 py-4 rounded-2xl font-bold text-gray-900 hover:bg-blue-50 transition-all shadow-[0_0_20px_rgba(255,255,255,0.1)]">
                Accéder à la console Pro
            </a>
            <div class="flex gap-3">
                <a href="#"
                    class="flex-1 flex items-center justify-center gap-2 bg-white/10 py-3 rounded-xl text-xs font-bold hover:bg-white/20 transition">
                    <i class="fa-brands fa-apple text-lg"></i> iOS
                </a>
                <a href="#"
                    class="flex-1 flex items-center justify-center gap-2 bg-white/10 py-3 rounded-xl text-xs font-bold hover:bg-white/20 transition">
                    <i class="fa-brands fa-google-play text-lg"></i> Android
                </a>
            </div>
        </div>

        <p class="text-[10px] text-center text-white/30 mt-6 uppercase tracking-[0.2em]">
            🔒 Solution sécurisée pour partenaires
        </p>
    </div>
</div>

<script>
    function openPopup(id) {
        document.getElementById(id).classList.remove("hidden");
    }

    function closePopup(id) {
        document.getElementById(id).classList.add("hidden");
    }
</script>
