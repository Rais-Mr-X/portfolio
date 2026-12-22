# Portfolio — Israël Mukadi

Site portfolio d'**Israël Mukadi**, Software Engineer basé à Kinshasa (RDC).
Le site présente mon parcours, mes projets et mes services. Tout son contenu se gère depuis un espace d'administration, sans toucher au code.

## Fonctionnalités

### Site public

- **Accueil** : présentation, services, projets récents et appel au contact.
- **À propos**, **Parcours** (formations, expériences, certifications) et **Projets** (une fiche par projet).
- **Services** : prestations et formules tarifaires.
- **Blog** et **Boîte à outils**.
- **Documents** à télécharger et **CV** en PDF.
- **Contact** : formulaire avec notification.
- **Référencement** : `sitemap.xml` et `robots.txt` générés automatiquement.

### Administration (`/administration`)

- Gestion des textes du site, des compétences, des expériences, des missions, des projets, des certifications, des articles, des documents et du CV.
- Messagerie de contact reliée à un mini-CRM.
- Ajout de nouveaux domaines de services et de galeries sans écrire de code.

### Sécurité

- Accès à l'administration réservé et authentifié.
- Pièges à robots sur les URL souvent scannées (`/wp-admin`, `/.env`, `/phpmyadmin`, etc.).

## Stack technique

- **Laravel 13** et **PHP 8.3**
- **Blade** et **Tailwind CSS 4**, compilés avec **Vite**
- **MySQL** (XAMPP en local)
- **PHPUnit** pour les tests

## Installation en local

```bash
git clone https://github.com/Rais-Mr-X/portfolio.git
cd portfolio
cp .env.example .env    # puis renseigner les accès MySQL (DB_*)
composer run setup      # dépendances, clé, migrations, build front
php artisan db:seed     # contenu initial du portfolio
composer run dev        # serveur Laravel + Vite
```

## Tests

```bash
php artisan test --compact
```

## Contact

- GitHub : [Rais-Mr-X](https://github.com/Rais-Mr-X)
- LinkedIn : [Israël Mukadi](https://www.linkedin.com/in/israel-mukadi-67b78b324)

© Israël Mukadi — tous droits réservés.
