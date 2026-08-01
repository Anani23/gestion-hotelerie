<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hôtel Golfe Lomé — Votre séjour au cœur du Togo</title>
    <meta name="description" content="Hôtel Golfe Lomé : confort, gastronomie togolaise et découverte du Togo. Réservez votre séjour au bord du Golfe de Guinée.">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

    <section class="hero" style="background-image: url('{{ asset('images/home/hero-plage-lome.jpg') }}');">
        <nav class="home-nav">
            <div class="brand">
                <span class="brand-dot"></span>
                <span class="brand-name">Hôtel Golfe Lomé</span>
            </div>
            <div>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-cta">Mon espace</a>
                @else
                    <a href="{{ route('login') }}">Se connecter</a>
                    <a href="{{ route('register') }}" class="btn-cta">S'inscrire</a>
                @endauth
            </div>
        </nav>
        <div class="hero-content">
            <span class="eyebrow">Lomé, Togo — Golfe de Guinée</span>
            <h1>Bienvenue au Togo, votre nouvelle destination coup de cœur</h1>
            <p>
                Confort moderne, cuisine togolaise authentique et accès direct aux plus
                beaux sites du pays : l'Hôtel Golfe Lomé accueille les voyageurs du monde
                entier avec l'hospitalité qui fait la réputation du Togo.
            </p>
            <div class="hero-actions">
                <a href="{{ route('register') }}" class="btn btn-gold">Réserver mon séjour</a>
                <a href="#decouverte" class="btn" style="background:rgba(255,255,255,0.15); border-color:rgba(255,255,255,0.4); color:#fff;">Découvrir le Togo</a>
            </div>
        </div>
    </section>

    <section class="section" id="decouverte">
        <div class="section-header">
            <span class="kicker">Pourquoi nous choisir</span>
            <h2>Un séjour pensé pour les visiteurs venus de loin</h2>
            <p>Que vous arriviez d'Europe, d'Amérique ou d'ailleurs en Afrique, nous
                simplifions votre arrivée et votre confort du premier au dernier jour.</p>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <span class="tag">Confort</span>
                <h3>Chambres climatisées tout confort</h3>
                <p>Literie soignée, eau chaude, Wi-Fi et personnel disponible 24h/24 pour un séjour sans stress.</p>
            </div>
            <div class="feature-card">
                <span class="tag">Gastronomie</span>
                <h3>Restaurant maison</h3>
                <p>Spécialités togolaises et ouest-africaines préparées chaque jour, service en chambre disponible.</p>
            </div>
            <div class="feature-card">
                <span class="tag">Sécurité</span>
                <h3>Accueil et sécurité 24h/24</h3>
                <p>Réception et service de sécurité présents jour et nuit pour votre tranquillité d'esprit.</p>
            </div>
            <div class="feature-card">
                <span class="tag">Découverte</span>
                <h3>Excursions faciles à organiser</h3>
                <p>Notre équipe vous oriente vers les meilleurs sites touristiques et vous aide à organiser vos sorties.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="split">
            <div>
                <span class="kicker">Cuisine togolaise</span>
                <h2 style="font-size:26px; margin:8px 0 14px;">Un voyage culinaire à chaque repas</h2>
                <p style="color:var(--text-secondary); line-height:1.7;">
                    Riz sauce arachide, poulet et poisson braisés, jus de bissap et de
                    gingembre : notre restaurant met à l'honneur les saveurs togolaises et
                    ouest-africaines, avec des options adaptées à tous les palais.
                    Beaucoup de nos visiteurs internationaux repartent avec une recette
                    préférée et l'envie de revenir.
                </p>
            </div>
            <div class="split-media">
                <img src="{{ asset('images/home/cuisine-plat.jpg') }}" alt="Plat de riz jollof et poulet, spécialité ouest-africaine" loading="lazy">
            </div>
        </div>
    </section>

    <section class="section">
        <div class="split reverse">
            <div>
                <span class="kicker">Confort</span>
                <h2 style="font-size:26px; margin:8px 0 14px;">Se sentir chez soi, à des milliers de kilomètres</h2>
                <p style="color:var(--text-secondary); line-height:1.7;">
                    Nos chambres standard, deluxe et suites sont pensées pour le repos
                    après un long voyage : climatisation, salle de bain privée, espace de
                    travail et personnel attentif à chaque demande particulière.
                </p>
            </div>
            <div class="split-media">
                <img src="{{ asset('images/home/confort-chambre.jpg') }}" alt="Chambre d'hôtel confortable et lumineuse" loading="lazy">
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <span class="kicker">Sites touristiques</span>
            <h2>Le Togo à portée de main</h2>
            <p>Depuis Lomé, partez à la découverte d'un pays aux paysages variés :
                lagunes, plages, marchés animés et patrimoine colonial.</p>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('images/home/lac-togo.jpg') }}" alt="Pirogue traditionnelle sur le Lac Togo" loading="lazy">
                <div class="gallery-caption">Lac Togo — balade en pirogue et détente au bord de l'eau</div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/home/cathedrale-lome.jpg') }}" alt="Cathédrale du Sacré-Cœur et Grand Marché de Lomé" loading="lazy">
                <div class="gallery-caption">Grand Marché et Cathédrale du Sacré-Cœur de Lomé</div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <span class="kicker">Climat</span>
            <h2>Un climat tropical agréable toute l'année</h2>
            <p style="max-width:720px; margin:0 auto;">
                Lomé bénéficie d'un climat tropical chaud tempéré par la brise du Golfe
                de Guinée, avec des températures qui oscillent généralement entre 24°C
                et 31°C. La grande saison sèche (novembre à mars) est idéale pour
                découvrir le pays au soleil ; les saisons plus humides offrent une
                végétation particulièrement verdoyante.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <span class="kicker">Pourquoi venir au Togo</span>
            <h2>Une destination accueillante et abordable</h2>
        </div>
        <div class="advantage-list">
            <div class="advantage-item">
                <span class="dot"></span>
                <p>Une hospitalité réputée dans toute l'Afrique de l'Ouest, un accueil chaleureux à chaque étape du séjour.</p>
            </div>
            <div class="advantage-item">
                <span class="dot"></span>
                <p>Un coût de la vie abordable comparé à de nombreuses destinations, pour un séjour serein.</p>
            </div>
            <div class="advantage-item">
                <span class="dot"></span>
                <p>Une diversité de paysages sur un petit territoire : plages, lacs, montagnes et savanes accessibles en quelques heures de route.</p>
            </div>
            <div class="advantage-item">
                <span class="dot"></span>
                <p>Un patrimoine culturel riche : marchés traditionnels, artisanat local et sites historiques à Lomé et Aného.</p>
            </div>
            <div class="advantage-item">
                <span class="dot"></span>
                <p>Un aéroport international bien desservi depuis l'Europe et l'Afrique, facilitant l'arrivée des visiteurs.</p>
            </div>
            <div class="advantage-item">
                <span class="dot"></span>
                <p>Une équipe hôtelière habituée à accompagner une clientèle internationale, y compris la diaspora togolaise.</p>
            </div>
        </div>
    </section>

    <section class="section" id="tarifs">
        <div class="section-header">
            <span class="kicker">Tarifs</span>
            <h2>Des chambres pour chaque budget</h2>
            <p>Tarifs par nuit, petit-déjeuner togolais inclus. Aucun frais caché.</p>
        </div>
        <div class="pricing-grid">
            <div class="price-card">
                <span class="tag">Standard</span>
                <p class="price-amount">25 000 F <span>/ nuit</span></p>
                <p class="price-desc">Chambre climatisée, lit double, salle de bain privée.</p>
                <a href="{{ route('register') }}" class="btn">Réserver</a>
            </div>
            <div class="price-card featured">
                <span class="tag tag-gold">Le plus demandé</span>
                <p class="price-amount">45 000 F <span>/ nuit</span></p>
                <p class="price-desc">Chambre Deluxe avec balcon, vue mer ou jardin.</p>
                <a href="{{ route('register') }}" class="btn btn-gold">Réserver</a>
            </div>
            <div class="price-card">
                <span class="tag">Suite</span>
                <p class="price-amount">Dès 85 000 F <span>/ nuit</span></p>
                <p class="price-desc">Salon séparé, vue sur le golfe, jacuzzi pour la suite présidentielle.</p>
                <a href="{{ route('register') }}" class="btn">Réserver</a>
            </div>
        </div>
    </section>

    <section class="testimonials-band">
        <div class="section-header">
            <span class="kicker">Ils sont venus de loin</span>
            <h2>Ce qu'en disent nos clients</h2>
        </div>
        <div class="testimonials-track">
            @php
                $temoignages = [
                    ['nom' => 'Claire M.', 'origine' => 'France', 'texte' => "Un accueil chaleureux dès l'arrivée et une cuisine togolaise délicieuse. Je recommande vivement le riz sauce arachide !"],
                    ['nom' => 'James O.', 'origine' => 'États-Unis', 'texte' => "Chambre impeccable, personnel très attentionné. La visite du Lac Togo organisée par l'hôtel a été le point fort de mon séjour."],
                    ['nom' => 'Ingrid S.', 'origine' => 'Allemagne', 'texte' => "Exactement ce qu'il fallait après un long vol : calme, confort, et une équipe qui parle plusieurs langues."],
                    ['nom' => 'Kwame A.', 'origine' => 'Ghana', 'texte' => "Très bon rapport qualité-prix pour la région. Le petit-déjeuner togolais m'a beaucoup plu."],
                    ['nom' => 'Marie-Ange T.', 'origine' => 'Canada', 'texte' => "En tant que membre de la diaspora, revenir au Togo et loger ici a été une vraie bouffée de chaleur humaine."],
                ];
                $temoignages = array_merge($temoignages, $temoignages);
            @endphp
            @foreach ($temoignages as $t)
                <div class="testimonial-card">
                    <p class="quote">"{{ $t['texte'] }}"</p>
                    <div class="author">
                        <span class="avatar">{{ mb_substr($t['nom'], 0, 1) }}</span>
                        <div>
                            <p class="author-name">{{ $t['nom'] }}</p>
                            <p class="author-origin">{{ $t['origine'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="home-cta">
        <h2>Prêt à découvrir le Togo ?</h2>
        <p>Créez votre compte pour réserver une chambre ou contactez notre équipe pour organiser votre séjour.</p>
        <a href="{{ route('register') }}" class="btn btn-gold">Créer mon compte</a>
        <a href="{{ route('login') }}" class="btn">Se connecter</a>
    </section>

    <footer class="home-footer">
        <div class="footer-social">
            <a href="https://www.tiktok.com/@brgcode23" target="_blank" rel="noopener">TikTok</a>
            <a href="#" title="WhatsApp (lien à venir)">WhatsApp</a>
            <a href="#" title="Instagram (lien à venir)">Instagram</a>
            <a href="#" title="Facebook (lien à venir)">Facebook</a>
        </div>
        <p>© {{ date('Y') }} Hôtel Golfe Lomé — Lomé, Togo</p>
    </footer>

</body>
</html>
