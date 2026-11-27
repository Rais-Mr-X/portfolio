@props([
    'titre' => 'Israël Mukadi — Développeur de solutions numériques',
    'description' => 'Développeur web basé à Kinshasa. Je transforme des problèmes métier en solutions numériques : applications web, systèmes de gestion et digitalisation des processus.',
    'image' => asset('images/portfolio/portrait-studio.webp'),
    'indexable' => true,
])

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titre }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $indexable ? 'index, follow' : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#004aad">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="Israël Mukadi">
    <meta property="og:title" content="{{ $titre }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&family=Montserrat:wght@600;700;800&display=swap">

    <script>
        if (localStorage.theme === 'sombre' || (!('theme' in localStorage) && matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $tete ?? '' }}
    @stack('donnees-structurees')
</head>
<body {{ $attributes->merge(['class' => 'min-h-screen']) }}>
    {{ $slot }}
</body>
</html>
