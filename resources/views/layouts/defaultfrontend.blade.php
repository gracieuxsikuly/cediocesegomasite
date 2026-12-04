<!DOCTYPE html>
<html lang="fr">
<head>
    @php
        $siteName = 'Croisade Eucharistique - Diocèse de Goma';
        $defaultDescription = "Plateforme officielle de la Croisade Eucharistique du Diocèse de Goma : activités, ressources spirituelles, galerie, Radio Maria et informations du mouvement.";
        $pageTitle = isset($title) && $title ? $title . ' | ' . $siteName : $siteName;
        $pageDescription = $metaDescription ?? $defaultDescription;
        $pageKeywords = $metaKeywords ?? 'Croisade Eucharistique, Diocèse de Goma, Eucharistie, jeunes catholiques, activités catholiques, ressources spirituelles, galerie photos, Radio Maria';
        $pageImage = \App\Support\ShareImage::url($metaImage ?? null);
        $pageUrl = $metaUrl ?? url()->current();
        $pageType = $metaType ?? 'website';
        $isHome = request()->routeIs('acceuil');
        $isGallery = request()->routeIs('galleriephoto', 'detailactivite');
    @endphp
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
 <title>{{ $pageTitle }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="author" content="Croisade Eucharistique du Diocèse de Goma" />
        <meta name="keywords" content="{{ $pageKeywords }}" />
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ $pageUrl }}">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:type" content="{{ $pageType }}">
        <meta property="og:site_name" content="{{ $siteName }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ $pageUrl }}">
        <meta property="og:image" content="{{ $pageImage }}">
        <meta property="og:image:secure_url" content="{{ $pageImage }}">
        <meta property="og:image:alt" content="{{ $pageTitle }}">
        @if (str_contains($pageImage, '/uploads/share/'))
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        @endif
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ $pageUrl }}">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        <meta name="twitter:image" content="{{ $pageImage }}">
        <meta name="twitter:image:alt" content="{{ $pageTitle }}">
        <link rel="image_src" href="{{ $pageImage }}">
	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{ asset('asset_frontend/images/logoce.png') }}">
	<!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:wght@400;500;600;700;900&amp;display=swap" rel="stylesheet">
	<!-- Bootstrap Css -->
	<link href="{{asset('asset_frontend/css/bootstrap.min.css')}}" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="{{asset('asset_frontend/css/slicknav.min.css')}}" rel="stylesheet">
	@if($isHome)
	<!-- Swiper Css -->
	<link rel="stylesheet" href="{{asset('asset_frontend/css/swiper-bundle.min.css')}}">
	@endif
	<!-- Font Awesome Icon Css-->
	<link href="{{asset('asset_frontend/css/all.css')}}" rel="stylesheet" media="screen">
	<!-- Animated Css -->
	<link href="{{asset('asset_frontend/css/animate.css')}}" rel="stylesheet">
	<!-- Main Custom Css -->
	<link href="{{ asset('asset_frontend/css/custom.css') }}?v={{ filemtime(public_path('asset_frontend/css/custom.css')) }}" rel="stylesheet" media="screen">
    @livewireStyles
    @stack('styles')
</head>
<body>

    <!-- Preloader Start -->
	<div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="{{asset('asset_frontend/images/logoce.png')}}" alt=""></div>
		</div>
	</div>
	<!-- Preloader End -->

    <!-- Header Start -->
	@include('layouts.partials.headerfrontend')
	<!-- Header End -->

    {{ $slot ?? '' }}

    <!-- Footer Start -->
    @include('layouts.partials.footerfrontend')
    <!-- Footer End -->

    @include('partials.resource-viewer-modal')
    @if($isGallery)
        @include('partials.gallery-viewer-modal')
    @endif

    <!-- Jquery Library File -->
    <script src="{{asset('asset_frontend/js/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap js file -->
    <script src="{{asset('asset_frontend/js/bootstrap.min.js')}}"></script>
    <!-- SlickNav js file (menu mobile) -->
    <script src="{{asset('asset_frontend/js/jquery.slicknav.js')}}"></script>
    @if($isHome)
    <!-- Swiper + compteurs : page d'accueil uniquement -->
    <script src="{{asset('asset_frontend/js/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('asset_frontend/js/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('asset_frontend/js/jquery.counterup.min.js')}}"></script>
    @endif
    <!-- SmoothScroll -->
    <script src="{{asset('asset_frontend/js/SmoothScroll.js')}}"></script>
    <!-- Animations de texte / images -->
    <script src="{{asset('asset_frontend/js/gsap.min.js')}}"></script>
    <script src="{{asset('asset_frontend/js/SplitText.js')}}"></script>
    <script src="{{asset('asset_frontend/js/ScrollTrigger.min.js')}}"></script>
    <!-- Wow js file -->
    <script src="{{asset('asset_frontend/js/wow.js')}}"></script>
    <!-- Main Custom js file -->
    <script src="{{ asset('asset_frontend/js/function.js') }}?v={{ filemtime(public_path('asset_frontend/js/function.js')) }}"></script>
    <script src="{{ asset('asset_frontend/js/site.js') }}?v={{ filemtime(public_path('asset_frontend/js/site.js')) }}"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>