<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titre ?? 'Israël Mukadi — Portfolio digital' }}</title>
    <meta name="description" content="Portfolio professionnel d’Israël Mukadi : projets, compétences et expériences.">
    <meta property="og:title" content="{{ $titre ?? 'Israël Mukadi — Portfolio digital' }}"><meta property="og:type" content="website">
    <script>if(localStorage.theme==='sombre'||(!('theme'in localStorage)&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100">
    <div class="min-h-screen">{{ $slot }}</div>
    <script>document.querySelectorAll('[data-theme]').forEach(b=>b.onclick=()=>{document.documentElement.classList.toggle('dark');localStorage.theme=document.documentElement.classList.contains('dark')?'sombre':'clair'})</script>
</body>
</html>
