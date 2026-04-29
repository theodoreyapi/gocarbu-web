 <!-- ═══════════════════════════════════════════ NAVBAR ═══════════════════════════════════════════ -->
 <nav id="nb" class="fixed top-0 left-0 right-0 z-50 py-[18px] transition-all duration-300">
     <div class="max-w-6xl mx-auto px-6 flex items-center gap-8">
         <!-- Logo -->
         <a href="{{ url('/') }}" class="flex items-center gap-2.5 no-underline flex-shrink-0">
             <div class="w-10 h-10 bg-primary rounded-[10px] flex items-center justify-center text-xl">⛽</div>
             <span id="logo-tx" class="text-lg font-extrabold text-white transition-colors duration-300">GoCarbu</span>
         </a>

         <!-- Nav links -->
         <div id="nl" class="hidden lg:flex gap-7 ml-auto">
             <a href="{{ url('about') }}" id="nl-about"
                 class="no-underline text-[13.5px] font-medium {{ Request::is('about') ? 'text-primary' : 'text-white/85 hover:text-primary' }} transition-colors">À
                 propos</a>
             <a href="{{ url('/') }}#feat" id="nl-feat"
                 class="no-underline text-[13.5px] font-medium text-white/85 hover:text-primary transition-colors">Fonctionnalités</a>
             <a href="{{ url('/') }}#how"
                 class="no-underline text-[13.5px] font-medium text-white/85 hover:text-primary transition-colors">Comment
                 ça marche</a>
             <a href="{{ url('/') }}#plans"
                 class="no-underline text-[13.5px] font-medium text-white/85 hover:text-primary transition-colors">Premium</a>
             <a href="{{ url('/') }}#part"
                 class="no-underline text-[13.5px] font-medium text-white/85 hover:text-primary transition-colors">Partenaires</a>
             <a href="{{ url('/') }}#faq"
                 class="no-underline text-[13.5px] font-medium text-white/85 hover:text-primary transition-colors">FAQ</a>
             <a href="{{ url('contact') }}"
                 class="no-underline text-[13.5px] font-medium {{ Request::is('contact') ? 'text-primary' : 'text-white/85 hover:text-primary' }} transition-colors">Contact</a>
         </div>

         <!-- CTA buttons -->
         <div id="na" class="hidden lg:flex gap-2.5">
             {{-- <a href="#"
                 class="inline-flex items-center gap-1.5 px-[15px] py-2 rounded-[10px] text-[13px] font-semibold border border-white/40 text-white bg-transparent hover:bg-white/10 transition-all">
                 <i class="fa-solid fa-building"></i> Espace Pro
             </a> --}}
             <a href="javascript:void(0)" onclick="openPopup('downloadPopup')"
                 class="inline-flex items-center gap-1.5 px-[15px] py-2 rounded-[10px] text-[13px] font-semibold bg-primary text-white hover:bg-primary-dark hover:-translate-y-px transition-all">
                 <i class="fa-solid fa-download"></i> Télécharger
             </a>
         </div>

         <!-- Hamburger -->
         <button id="ham" onclick="toggleMM()"
             class="lg:hidden flex flex-col gap-1 bg-transparent border-none cursor-pointer p-1 ml-auto">
             <span class="block w-[22px] h-[2px] bg-white rounded-sm transition-all duration-300" id="h1"></span>
             <span class="block w-[22px] h-[2px] bg-white rounded-sm transition-all duration-300" id="h2"></span>
             <span class="block w-[22px] h-[2px] bg-white rounded-sm transition-all duration-300" id="h3"></span>
         </button>
     </div>
 </nav>

 <!-- Mobile Menu -->
 <div id="mm" class="hidden fixed inset-0 bg-secondary z-[999] flex-col pt-[100px] px-8 pb-10 gap-0">
     <a href="{{ url('about') }}" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">À propos</a>
     <a href="{{ url('/') }}#feat" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">Fonctionnalités</a>
     <a href="{{ url('/') }}#how" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">Comment ça marche</a>
     <a href="{{ url('/') }}#plans" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">Premium</a>
     <a href="{{ url('/') }}#part" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">Partenaires</a>
     <a href="{{ url('/') }}#faq" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">FAQ</a>
     <a href="{{ url('contact') }}" onclick="closeMM()"
         class="no-underline text-white text-xl font-semibold py-4 border-b border-white/10">Contact</a>
 </div>
