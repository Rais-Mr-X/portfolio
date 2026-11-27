<?php

/*
 * Identité publique d'Israël Mukadi.
 *
 * Valeurs de départ vérifiées (inspirations/doc/mes reseaux sociaux.txt et réponses du propriétaire).
 * Elles seront reprises par l'administration : ne jamais inventer d'URL ou de coordonnée ici.
 */

return [

    'nom' => 'Israël Mukadi',

    'titre' => 'Développeur de solutions numériques',

    'signature' => 'Diagnostiquer. Concevoir. Développer.',

    'ville' => 'Kinshasa, RDC',

    'email' => 'mukadi.iisrael@gmail.com',

    'whatsapp' => '243974632467',

    /*
     * Compte administrateur créé par le seeder (jamais de mot de passe dans le code).
     */
    'administrateur' => [
        'email' => env('PORTFOLIO_ADMIN_EMAIL'),
        'mot_de_passe' => env('PORTFOLIO_ADMIN_MOT_DE_PASSE'),
    ],

    /*
     * Protection contre les robots, aspirateurs de site et scanners de failles.
     */
    'securite' => [
        // Durée du blocage d'une adresse IP prise dans un piège.
        'duree_blocage_heures' => (int) env('PORTFOLIO_DUREE_BLOCAGE_HEURES', 24),

        // Requêtes autorisées par minute et par adresse IP sur le site.
        'requetes_par_minute' => (int) env('PORTFOLIO_REQUETES_PAR_MINUTE', 120),

        // Fragments de « User-Agent » d'aspirateurs de sites et de robots de collecte, bloqués d'office.
        'agents_interdits' => [
            'httrack', 'webcopier', 'webzip', 'offline explorer', 'sitesucker', 'teleport', 'webreaper',
            'wget', 'scrapy', 'python-requests', 'python-urllib', 'go-http-client', 'java/', 'libwww-perl',
            'masscan', 'nikto', 'sqlmap', 'nmap', 'zgrab', 'nuclei', 'dirbuster', 'gobuster', 'wpscan',
            'mj12bot', 'dotbot', 'blexbot', 'megaindex', 'petalbot', 'bytespider', 'dataforseobot',
            'ahrefsbot', 'semrushbot', 'serpstatbot', 'ccbot', 'gptbot', 'claudebot', 'anthropic-ai', 'imagesiftbot',
        ],
    ],

    /*
     * Réseaux affichés dans l'en-tête, le pied de page et la page Contact.
     *
     * @var array<int, array{nom: string, url: string, icone: string, principal: bool}>
     */
    'reseaux' => [
        ['nom' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/israel-mukadi-67b78b324', 'icone' => 'linkedin', 'principal' => true],
        ['nom' => 'GitHub', 'url' => 'https://github.com/Rais-Mr-X', 'icone' => 'github', 'principal' => true],
        ['nom' => 'WhatsApp', 'url' => 'https://wa.me/243974632467', 'icone' => 'whatsapp', 'principal' => true],
        ['nom' => 'Facebook', 'url' => 'https://www.facebook.com/israel.mwemba.9', 'icone' => 'facebook', 'principal' => false],
        ['nom' => 'Instagram', 'url' => 'https://www.instagram.com/iamrais71', 'icone' => 'instagram', 'principal' => false],
        ['nom' => 'TikTok', 'url' => 'https://www.tiktok.com/@raismrx', 'icone' => 'tiktok', 'principal' => false],
        ['nom' => 'X', 'url' => 'https://x.com/x_rais93727', 'icone' => 'x', 'principal' => false],
        ['nom' => 'Threads', 'url' => 'https://www.threads.com/@iamrais71', 'icone' => 'threads', 'principal' => false],
        ['nom' => 'Codeur.com', 'url' => 'https://www.codeur.com/-assal_x', 'icone' => 'code', 'principal' => false],
    ],

];
