<!-- FOOTER -->
<footer class="ft2">
    <div class="fi2">
        <div class="fb2">
            <a class="logo" href="#" style="margin-bottom:4px">
                <div class="logo-ic">⛽</div><span class="logo-tx">GoCarbu</span>
            </a>
            <p>L'application automobile numéro 1 en Côte d'Ivoire. Trouvez les meilleures stations, gérez vos
                véhicules et économisez sur votre carburant.</p>
            <div class="fso">
                <a class="fsb" href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a class="fsb" href="#"><i class="fa-brands fa-instagram"></i></a>
                {{-- <a class="fsb" href="#"><i class="fa-brands fa-x-twitter"></i></a> --}}
                <a class="fsb" href="#"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>
        <div class="fc2">
            <h4>Application</h4>
            <ul>
                <li><a href="#feat">Fonctionnalités</a></li>
                <li><a href="#plans">Abonnement</a></li>
                <li><a href="#how">Comment ça marche</a></li>
                <li><a href="#">Google Play</a></li>
                <li><a href="#">App Store</a></li>
            </ul>
        </div>
        <div class="fc2">
            <h4>Partenaires</h4>
            <ul>
                <li><a href="proapp/index.html">Espace Pro</a></li>
                <li><a href="#part">Devenir partenaire</a></li>
                <li><a href="#">Plans & tarifs</a></li>
                <li><a href="#">Support partenaire</a></li>
            </ul>
        </div>
        <div class="fc2">
            <h4>Légal & Contact</h4>
            <ul>
                <li><a href="{{ url('about') }}">À propos</a></li>
                <li><a href="{{ url('privacy') }}">Confidentialité</a></li>
                <li><a href="{{ url('terms') }}">CGU</a></li>
                <li><a href="#">Nous contacter</a></li>
                <li><a href="#">support@gocarbu.com</a></li>
            </ul>
        </div>
    </div>
    <div class="fbot">
        <p>© {{ date('Y') }} GoCarbu. Tous droits réservés.</p>
        <p>Fait avec ❤️ en Côte d'Ivoire 🇨🇮</p>
    </div>
</footer>
