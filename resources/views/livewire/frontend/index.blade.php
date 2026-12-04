<div>
   <!-- Hero Section Start -->
	<div class="hero hero-slider">
        <div class="hero-slider-layout">
            <div class="swiper">
                <div class="swiper-wrapper">
                    @php
                        $homepageSliders = $sliders->isNotEmpty() ? $sliders : collect([
                            (object) ['image' => null, 'default_image' => 'asset_frontend/images/hero-bg-3.jpg', 'sous_titre' => "L'adoration", 'titre' => 'Notre device', 'description' => 'Prie, communie, sacrifie-toi, sois apotre', 'bouton_texte' => 'Ressources', 'bouton_lien' => route('ressources'), 'bouton_secondaire_texte' => 'Rejoindre la croisade eucharistique', 'bouton_secondaire_lien' => route('contact')],
                            (object) ['image' => null, 'default_image' => 'asset_frontend/images/hero-bg-4.jpg', 'sous_titre' => 'Avec le Christ!!!', 'titre' => "Rien n'est impossible", 'description' => 'Une journée sans messe est une journée sans soleil', 'bouton_texte' => 'Ressources', 'bouton_lien' => route('ressources'), 'bouton_secondaire_texte' => 'Rejoindre la croisade eucharistique', 'bouton_secondaire_lien' => route('contact')],
                        ]);
                    @endphp

                    @foreach($homepageSliders as $slider)
                    <div class="swiper-slide">
                        <div class="hero-slide">
                            <div class="hero-slider-image">
                                <img src="{{ $slider->image ? asset($slider->image) : asset($slider->default_image) }}" alt="{{ $slider->titre }}">
                            </div>
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-12">
                                        <div class="hero-content">
                                            <div class="section-title">
                                                @if($slider->sous_titre)<h3 class="wow fadeInUp">{{ $slider->sous_titre }}</h3>@endif
                                                <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $slider->titre }}</h1>
                                                @if($slider->description)<p class="wow fadeInUp" data-wow-delay="0.25s">{{ $slider->description }}</p>@endif
                                            </div>
                                            <div class="hero-content-body wow fadeInUp" data-wow-delay="0.5s">
                                                @if($slider->bouton_texte && $slider->bouton_lien)<a href="{{ $slider->bouton_lien }}" class="btn-default"><span>{{ $slider->bouton_texte }}</span></a>@endif
                                                @if($slider->bouton_secondaire_texte && $slider->bouton_secondaire_lien)<a href="{{ $slider->bouton_secondaire_lien }}" class="btn-default btn-highlighted"><span>{{ $slider->bouton_secondaire_texte }}</span></a>@endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="down-arrow">
                                <a href="#home-about"><i class="fa-solid fa-arrow-down-long"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                     
                </div>
                <div class="hero-pagination"></div>
            </div>
        </div>		
	</div>
	<!-- Hero Section End -->

    <!-- Our Scrolling Ticker Section Start -->
    <div class="our-scrolling-ticker">
        <!-- Scrolling Ticker Start -->
        <div class="scrolling-ticker-box">
            <div class="scrolling-content">
                <span></span>
                <span></span>
                  <span><img src="{{asset('asset_frontend/images/icon-sparkles.svg')}}" alt="">Niya ya mwezi :{{$this->mois}}</span>
                <span><img src="{{asset('asset_frontend/images/icon-sparkles.svg')}}" alt="">{{$this->designation}}</span>
                <span></span>
            </div>

            <div class="scrolling-content">
                <span></span>
                  <span></span>
                  <span><img src="{{asset('asset_frontend/images/icon-sparkles.svg')}}" alt="">Niya ya mwezi :{{$this->mois}}</span>
                <span><img src="{{asset('asset_frontend/images/icon-sparkles.svg')}}" alt="">{{$this->designation}}</span>
                <span></span>
            </div>
        </div>
    </div>
	<!-- Scrolling Ticker Section End -->

    <!-- About Us Section Start -->
	<div class="about-us" id="home-about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- About Image Start -->
                    <div class="about-image">
                        <div class="about-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{asset('asset_frontend/images/about-us-img-3.jpg')}}" alt="">
                            </figure>
                        </div>

                        <div class="about-img-2">
                            <figure class="image-anime reveal">
                                <img src="{{asset('asset_frontend/images/about.jpg')}}" alt="">
                            </figure>
                        </div>
                    </div>
                    <!-- About Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- About Content Start -->
                    <div class="about-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">A propos de nous</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Prie, communie, sacrifie-toi,<span>sois apotre</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.25s" style="text-align: justify;">La Croisade Eucharistique est un mouvement d’action catholique dont la spiritualité
est centrée sur l’Eucharistie. Mouvement pontifical à vocation apostolique, elle vise à
contribuer à la vie de l’Église par la formation d’une véritable École primaire de
l’action catholique.</p>
                            <p class="wow fadeInUp" data-wow-delay="0.5s" style="text-align: justify;">
                                Fidèle à sa spiritualité et à son charisme, la Croisade Eucharistique trouve son
activité principale dans <b>la célébration de la Messe</b> et <b>l’adoration du Saint-Sacrement</b>, considérées comme le cœur de sa mission. Cette culture eucharistique
confère au mouvement un caractère à la fois contemplatif et sacerdotal, tout en
demeurant actif et ludique. Elle a 4 sections : 

                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Content List Start -->
                        <div class="about-content-body">
                            <!-- About List Item Start -->
                            <div class="about-list-item wow fadeInUp">
                                <div class="icon-box">
                                    <img src="{{asset('asset_frontend/images/icon-about-list-1.svg')}}" alt="">
                                </div>
                                {{-- les enfants (6-12 ans), les adolescents (13-17 ans), les jeunes (18-35 ans) et les adultes (36 ans et plus). --}}
                                <div class="about-list-item-content">
                                    <h3>A.	La Section des Croisillons et Croisillonne (4-10 ans)</h3>
                                </div>
                            </div>
                            <!-- About List Item End -->

                            <!-- About List Item Start -->
                            <div class="about-list-item wow fadeInUp" data-wow-delay="0.25s">
                                <div class="icon-box">
                                    <img src="{{asset('asset_frontend/images/icon-about-list-2.svg')}}" alt="">
                                </div>
                                <div class="about-list-item-content">
                                    <h3>B.	La section des Feux Nouveaux (11-14 ans)</h3>
                                </div>
                            </div>
                            <!-- About List Item End -->

                            <!-- About List Item Start -->
                            <div class="about-list-item wow fadeInUp" data-wow-delay="0.5s">
                                <div class="icon-box">
                                    <img src="{{asset('asset_frontend/images/icon-about-list-3.svg')}}" alt="">
                                </div>
                                <div class="about-list-item-content">
                                    <h3>C.	La section des Cadets (tes) (15-25 ans)</h3>
                                </div>
                            </div>
                            <!-- About List Item End -->

                            <!-- About List Item Start -->
                            <div class="about-list-item wow fadeInUp" data-wow-delay="0.75s">
                                <div class="icon-box">
                                    <img src="{{asset('asset_frontend/images/icon-about-list-4.svg')}}" alt="">
                                </div>
                                <div class="about-list-item-content">
                                    <h3>D.	La section apostolique (Equap) (26 ans et plus)</h3>
                                </div>
                            </div>
                            <!-- About List Item End -->
                        </div>
                        <!-- About Content List End -->


                        <!-- About Us Footer Start -->
                        <div class="about-us-footer wow fadeInUp" data-wow-delay="1s">
                            <a href="{{ route('aboutus') }}" class="btn-default">En savoir plus</a>
                        </div>
                        <!-- About Us Footer End -->
                    </div>
                    <!-- About Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    
     <!-- Our Mission Section Start -->
    <div class="join-worship">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="mission-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">SILAHA ZETU</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Sala, sadaka <span>Komunio, na Kitume</span></h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Mission Content Body Start -->
                        <div class="mission-content-body">
                            <h3 class="wow fadeInUp" data-wow-delay="0.25s">UKOMO WETU</h3>
                            <p class="wow fadeInUp" data-wow-delay="0.5s"> Ukomo wetu ni kulinganisha maisha yetu
na ya yesu kristu “nime ishi ila si mimi tena ni kristu anaye
ishi ndani mwangu” sherti kuangaliya njiya saba (7 piste) na
namna saba (7 moyens) kwa kufikiya ukomo wa croisade
eucharistique</p>
                        </div>
                        <!-- Mission Content Body End -->
                        <div class="mission-content-body">
                            <h3 class="wow fadeInUp" data-wow-delay="0.25s">LES 7 PISTE D’UN CROISE / NJIYA 7 ZA MUCROISE</h3>
                            <p class="wow fadeInUp" data-wow-delay="0.5s"> 
                                1. Kukombowa roho zinazo gandamizwa na shetani kuzileta kwake yesu.<br>
                                2. Kufata umoja wa wandugu wa kristu wote piya makanisa zote.<br>
                                3. Kuishi maisha ya uusiano na yesu kristu katinda vikundi vya sala .<br>
                                4. Kwa kipekee kuishi maisha ya sala na ushirika kwa kuchangiya neno la yesu na wengine wa kristu.<br>
                                5. Kusikiya uito wamatendo ya roho mtakatifu ndani ya maisha yako kila siku na ndani ya tukiyo ya histoire yako.<br>
                                6. Kuishi kama vile mitume wa sasa.<br>
                                7. Kuishi mwenyi heri kwakuendelesha maisha ya kristu.<br>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <!-- Mission Image Start -->
                    <div class="mission-image">
                        <!-- Mission Image Start -->
                        <div class="mission-img">
                            <figure class="image-anime reveal">
                                <img src="{{asset('asset_frontend/images/hero-bg-5.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- Mission Image End -->

                        <!-- Mission Life Circle Start -->
                        <div class="mission-life-circle">
                            <img src="{{asset('asset_frontend/images/CElogs.png')}}" alt="">
                        </div>
                        <!-- Mission Life Circle End -->
                    </div>
                    <!-- Mission Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Mission Section End -->

    <!-- Our Counter Section Start -->
    <div class="our-counter">
        <div class="container">
            <div class="row counter-box">
                <div class="col-lg-3 col-md-6">
                    <!-- Counter Item Start -->
                    <div class="counter-item">
                        <!-- Counter Title Start -->
                        <div class="counter-title">
                            <h2><span class="counter">{{$count_croisions}}</span>+</h2>
                        </div>
                        <!-- Counter Title End -->                     

                        <!-- Counter Content Start -->
                        <div class="counter-content">
                            <h3>Croisillons</h3>
                            <p>sur {{$total_ce}} croises du Diocese de Goma</p>
                        </div>
                        <!-- Counter Content End -->
                    </div>
                    <!-- Counter Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Counter Item Start -->
                    <div class="counter-item">
                        <!-- Counter Title Start -->
                        <div class="counter-title">
                            <h2><span class="counter">{{$count_feunouveau}}</span>+</h2>
                        </div>
                        <!-- Counter Title End -->                     

                        <!-- Counter Content Start -->
                        <div class="counter-content">                            
                            <h3>Feux nouveaux</h3>
                            <p>sur {{$total_ce}} croises du Diocese de Goma</p>
                        </div>
                        <!-- Counter Content End -->
                    </div>
                    <!-- Counter Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Counter Item Start -->
                    <div class="counter-item">
                        <!-- Counter Title Start -->
                        <div class="counter-title">
                            <h2><span class="counter">{{$count_cadets}}</span>+</h2>
                        </div>
                        <!-- Counter Title End -->                     

                        <!-- Counter Content Start -->
                        <div class="counter-content">
                            <h3>Cadet(te)s</h3>
                           <p>sur {{$total_ce}} croises du Diocese de Goma</p>
                        </div>
                        <!-- Counter Content End -->
                    </div>
                    <!-- Counter Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Counter Item Start -->
                    <div class="counter-item">
                        <!-- Counter Title Start -->
                        <div class="counter-title">
                            <h2><span class="counter">{{$count_equaps}}</span>+</h2>
                        </div>
                        <!-- Counter Title End -->                     

                        <!-- Counter Content Start -->
                        <div class="counter-content">
                            <h3>Equaps</h3>
                           <p>sur {{$total_ce}} croises du Diocese de Goma</p>
                        </div>
                        <!-- Counter Content End -->
                    </div>
                    <!-- Counter Item End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Counter Section End -->

   

    <!-- Our Services Section Start -->
    <div class="our-services">
        <div class="container">
            <div class="row section-row">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h2 class="text-anime-style-2" data-cursor="-opaque">LES ENGAGEMENTS(MAAGANO)<span></span></h2>
                </div>
                <!-- Section Title End -->
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp">
                        <!-- Icon Box Start -->
                        <div class="icon-box">
                            <img src="{{asset('asset_frontend/images/icon-service-1.svg')}}" alt="">
                        </div>
                        <!-- Icon Box End -->

                        <!-- Service Body Start -->
                        <div class="service-body">
                            <p style="text-align: justify;">
                        Ibada ya ahadi ya kupokelewa kama mwanamemba mpya wa C.E inaanza na wimbo wa  <b>( veni creator)</b> na kumalizika na <b>( hymne : je suis croise)</b>. Inafanyika ndani ya ibada ya missa takatifu, kiisha homelia ya padri, kwani  
« mbali ya kanisa hakuna wokovu wowote »  ( mtakatifu Augistino ) 
Ibada hii inaelekea wanamemba wapya ( bila tafauti ya mikasama) ambamo wame kwisha kuonesha ushunjaa wao na kuhuzuria kama desturi 
mafundisho ya kuelekea kawaida ya chama, ikiwezekana, muda ya myezi sita.
 Ndiyo kusema Ibada hii ya weza ku fanyika tu mara mbili kwa mwaka katika parokia, secteur, ao sous-secteur fulani fulani. 

                            </p>
                        </div>
                        <!-- Service Body End -->

                        <!-- Service Footer Start -->
                        <div class="service-footer">
                            <div class="service-content">
                                <h3>Aspirant croisé(kukopelewa upya)</h3>
                            </div>
                            <div class="service-btn">
                                <a href="#" class="readmore-btn"><img src="{{asset('asset_frontend/images/arrow-white.svg')}}" alt=""></a>
                            </div>
                        </div>
                        <!-- Service Footer End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.25s">
                        <!-- Icon Box Start -->
                        <div class="icon-box">
                            <img src="{{asset('asset_frontend/images/icon-service-2.svg')}}" alt="">
                        </div>
                        <!-- Icon Box End -->

                        <!-- Service Body Start -->
                        <div class="service-body">
                            <p style="text-align: justify;">Ibada ya ahadi ya kupewa daraja la umiliki inaanza na wimbo wa
                                <b>kuomba nguvu ya Roho Mtakatifu</b> na kumalizika na hymne <b>“Debout fils de l’Eglise”</b>
Ibada hii ni matengeneo ambayo hupatia mpenzi wa Ukaristia umiliki wa kupewa madaraka ya uongozi ndani ya mkasama moja. Shabaa kubwa ni kwamba waongozi hawa wafikie hali ya kujenga ushirikiano ao uhusiano bora na utengeneo wa kweli ndani ya chama cha Croisade Eucharistique ;  hasa kusaidia kufasiriya wanamemba wote mambo yanayo unda samani yetu kama, kwa Eklezia, moja na vyama vilivyo shamba la miche kwa mwito mbali mbali.
 
	Ibada hii, inatolewa vile ndani ya ibada ya Misa Takatifu kiisha Homelia ya Padri 
</p>
                        </div>
                        <!-- Service Body End -->

                        <!-- Service Footer Start -->
                        <div class="service-footer">
                            <div class="service-content">
                                <h3>Feu Aspirant croisé(daraja la umiliki)</h3>
                            </div>
                            <div class="service-btn">
                                <a href="#" class="readmore-btn"><img src="{{asset('asset_frontend/images/arrow-white.svg')}}" alt=""></a>
                            </div>
                        </div>
                        <!-- Service Footer End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.5s">
                        <!-- Icon Box Start -->
                        <div class="icon-box">
                            <img src="{{asset('asset_frontend/images/icon-service-3.svg')}}" alt="">
                        </div>
                        <!-- Icon Box End -->

                        <!-- Service Body Start -->
                        <div class="service-body">
                            <p style="text-align: justify;">Ibada hii inaanza na wimbo wa <b>« zaburi 115 »</b> na kumalizika na <b>« hymne de la promesse »</b>
Inafanyika ndani ya misa takatifu, Kiisha Komunio na yalazimisha Sacramenta ya Ukaristia takatifu.
 Ahadi ya ibada hii inatambulisha vema mpenzi wa Ukaristia katika uito wake wa pekee,
ambamo:
- Anatolea maisha yake yote kwa kuiunganisha na sadaka ya Yesu Kristu kwa ajili ya wokovu wa
dunia nzima;
- Anahaidia uaminifu ndani ya Chama cha Wapenzi wa Ukaridtia na kushika mapashwa yake:
Sala, Sadaka, Komunio na Kitume.
- Anajikusudia kujitolea bila kuchoka kwa ajili ya Wapenzi wote;
- Anajikusuida pia kupenda Misa, kufwata Misa na kuishi Misa; kuabudu Ukaristia takatifu,
kupenda na kuheshimu Mama Bikira Maria, Malkia wa Croisade Eucharistia.
</p>
                        </div>
                        <!-- Service Body End -->

                        <!-- Service Footer Start -->
                        <div class="service-footer">
                            <div class="service-content">
                                <h3>Apostolat croisé(Ahadi Ya Kuagania Uaminifu Kwa Moyo Mtakatifu Wa Yesu Na Moyo Safi Wa Bikira Maria Ndani Ya Chama)</h3>
                            </div>
                            <div class="service-btn">
                                <a href="#" class="readmore-btn"><img src="{{asset('asset_frontend/images/arrow-white.svg')}}" alt=""></a>
                            </div>
                        </div>
                        <!-- Service Footer End -->
                    </div>
                    <!-- Service Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Service Item Start -->
                    <div class="service-item wow fadeInUp" data-wow-delay="0.75s">
                        <!-- Icon Box Start -->
                        <div class="icon-box">
                            <img src="{{asset('asset_frontend/images/icon-service-4.svg')}}" alt="">
                        </div>
                        <!-- Icon Box End -->

                        <!-- Service Body Start -->
                        <div class="service-body">
                            <p style="text-align: justify;"> Ibada hii inaanza na wimbo wa <b>« zaburi 115 »</b> na kumalizika na <b>« hymne de la promesse »</b>
Inafanyika ndani ya misa takatifu, Kiisha Komunio na yalazimisha Sacramenta ya Ukaristia takatifu.
 Ahadi ya ibada hii inatambulisha vema mpenzi wa Ukaristia katika uito wake wa pekee,
ambamo:
- Anatolea maisha yake yote kwa kuiunganisha na sadaka ya Yesu Kristu kwa ajili ya wokovu wa
dunia nzima;
- Anahaidia uaminifu ndani ya Chama cha Wapenzi wa Ukaridtia na kushika mapashwa yake:
Sala, Sadaka, Komunio na Kitume.
- Anajikusudia kujitolea bila kuchoka kwa ajili ya Wapenzi wote;
- Anajikusuida pia kupenda Misa, kufwata Misa na kuishi Misa; kuabudu Ukaristia takatifu,
kupenda na kuheshimu Mama Bikira Maria, Malkia wa Croisade Eucharistia.</p>
                        </div>
                        <!-- Service Body End -->

                        <!-- Service Footer Start -->
                        <div class="service-footer">
                            <div class="service-content">
                                <h3>Feu Apostolat, Chevalier du Christ et Vrai soldat du Christ</h3>
                            </div>
                            <div class="service-btn">
                                <a href="#" class="readmore-btn"><img src="{{asset('asset_frontend/images/arrow-white.svg')}}" alt=""></a>
                            </div>
                        </div>
                        <!-- Service Footer End -->
                    </div>
                    <!-- Service Item End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Services Section End -->

    <!-- Service Ticker Start -->
	<div class="service-ticker">
		<div class="scrolling-ticker">
            <div class="scrolling-ticker-box">
                <div class="scrolling-content">
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">L'adoration</span>					
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Notre devise</span>				
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Le foulard</span>				
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Notre drapeau</span>				
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Avec le Christ</span>				
                </div>

                <div class="scrolling-content">
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Rien n'est impossible</span>					
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Dieu le veux</span>				
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Toujours plus</span>				
                    <span><img src="{{asset('asset_frontend/images/icon-asterisk.svg')}}" alt="">Toujours mieux</span>				
                </div>
            </div>
        </div>
	</div>
	<!-- Service Ticker End -->

    <!-- Our Ministries Section Start -->
    <div class="our-ministries">
         <div class="container">
            <div class="row section-row">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp"> Activités</h3>
                    <h2 class="text-anime-style-2" data-cursor="-opaque">Nos Recentes<span> Activites</span></h2>
                </div>
                <!-- Section Title End -->
            </div>

            <div class="row">
                @forelse ($activities as $activity)
                    @include('partials.activity-card', ['activity' => $activity])
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune activité pour le moment.</p>
                    </div>
                @endforelse
               
            </div>
        </div>
    </div>
    <!-- Our Ministries Section End -->

  

    <!-- Verse Church Section Start -->
    <div class="verse-church">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <!-- Verse Church Content Start -->
                    <div class="verse-church-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h2 class="text-anime-style-2" data-cursor="-opaque">MAPASHWA YA MU CROISE(Les devoirs du Croisé.)</h2>
                             <h3 class="wow fadeInUp"> KUPENDA MISA, KUFUATA NA KUSIKILIZA MISA <span>KUISHI NA KUFUASA MISA.</span></h3>
                            <p class="wow fadeInUp" data-wow-delay="0.25s" style="text-align: justify; font-size: 12px;">
                                Pour un Croisé, kupenda Misa, kufuata na kusikiliza Misa, kuishi na kufuasa Misa signifie vivre 
                                l’Eucharistie comme le centre de toute sa vie. Aimer la Messe, c’est reconnaître en elle la 
                                présence vivante de Jésus qui se donne par amour ; la suivre et l’écouter, c’est participer 
                                avec tout son cœur, son esprit et son corps, en laissant la Parole et le Sacrifice eucharistique 
                                transformer sa vie. Enfin, vivre et suivre la Messe, c’est prolonger dans le quotidien 
                                ce qu’on célèbre à l’autel : être témoin de l’amour, de la paix et du service, 
                                à l’exemple du Christ. Ainsi, pour le Croisé, la Messe n’est pas seulement un 
                                moment de prière, mais une école de vie et une mission à accomplir chaque jour.
                            </p>
                        </div>
                        <!-- Section Title End -->

                    </div>
                    <!-- Verse Church Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Verse Church Section End -->


    <!-- Our Blog Start -->
    <div class="our-blog">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                     <!-- Section Title Start -->
                     <div class="section-title">
                        <h3 class="wow fadeInUp">Derniere Ressources(themes, hymne, brochures,etc...)</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Lire ou telecharger<span> nos Ressources</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                @forelse ($resources as $resource)
                    @include('partials.resource-card', ['resource' => $resource])
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">Aucune ressource pour le moment.</p>
                    </div>
                @endforelse
                <div class="col-12 text-center">
                    <a href="{{ route('ressources') }}" class="btn-default">Toutes les ressources</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Blog End -->
</div>