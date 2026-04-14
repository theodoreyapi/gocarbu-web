 <nav class="nb" id="nb">
     <div class="ni">
         <a class="logo" href="{{ url('/') }}">
             <div class="logo-ic">⛽</div><span class="logo-tx">GoCarbu</span>
         </a>
         <div class="nl">
             {{-- <a href="{{ url('about') }}" style="color:var(--p)!important;font-weight:700">À propos</a> --}}
             <a href="{{ url('about') }}">À propos</a>
             <a href="{{ url('/') }}#feat">Fonctionnalités</a>
             <a href="{{ url('/') }}#how">Comment ça marche</a>
             <a href="{{ url('/') }}#plans">Premium</a>
             <a href="{{ url('/') }}#part">Partenaires</a>
             <a href="{{ url('/') }}#faq">FAQ</a>
         </div>
         <div class="na">
             <a href="#" class="btn bo" style="font-size:13px;padding:8px 15px"><i
                     class="fa-solid fa-building"></i> Espace Pro</a>
             <a href="#" class="btn bp" style="font-size:13px;padding:8px 15px"><i
                     class="fa-solid fa-download"></i> Télécharger</a>
         </div>
         <button class="ham" onclick="toggleMM()" id="ham"><span></span><span></span><span></span></button>
     </div>
 </nav>

 {{-- <div class="mm" id="mm">
     <a href="#feat" onclick="closeM()">Fonctionnalités</a>
     <a href="#how" onclick="closeM()">Comment ça marche</a>
     <a href="#plans" onclick="closeM()">Premium</a>
     <a href="#part" onclick="closeM()">Partenaires</a>
     <a href="proapp/index.html">Espace Pro</a>
     <a href="#" style="color:var(--p)"><i class="fa-solid fa-download"></i> Télécharger l'app</a>
 </div> --}}
