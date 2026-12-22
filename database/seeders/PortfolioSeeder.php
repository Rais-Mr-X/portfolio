<?php

namespace Database\Seeders;

use App\Enums\GroupeElementPage;
use App\Enums\NatureProjet;
use App\Enums\NiveauCompetence;
use App\Enums\StatutProjet;
use App\Enums\TypeDistinction;
use App\Enums\TypeEtapeParcours;
use App\Models\Certification;
use App\Models\Competence;
use App\Models\ConfigurationPortfolio;
use App\Models\ElementPage;
use App\Models\Experience;
use App\Models\Outil;
use App\Models\Projet;
use App\Models\ReseauSocial;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Contenu de départ du portfolio d'Israël Mukadi.
 *
 * Règle absolue : uniquement des informations fournies par le propriétaire
 * (inspirations/doc, réponses du 27/11/2026). Tout élément incomplet est créé
 * non publié, pour être vérifié puis publié depuis l'administration.
 * Le seeder est idempotent et non destructif : il ne crée que ce qui manque
 * et n'écrase jamais une modification faite dans l'administration.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->profil();
        $this->reseaux();
        $this->projets();
        $this->competences();
        $this->parcours();
        $this->distinctions();
        $this->services();
        $this->refonteDecembre2026();
        $this->elementsPage();
        $this->outils();
    }

    /**
     * Outils cités dans le profil et le dossier professionnel du propriétaire.
     */
    private function outils(): void
    {
        $outils = [
            ['Visual Studio Code', 'Développement', 'Éditeur principal pour le PHP, le JavaScript et la documentation.', 'https://code.visualstudio.com'],
            ['Git & GitHub', 'Développement', 'Versionnement du code, historique et collaboration.', 'https://github.com'],
            ['Composer', 'Développement', 'Gestion des dépendances PHP.', 'https://getcomposer.org'],
            ['Postman / Insomnia', 'Développement', 'Tester et documenter les API.', 'https://www.postman.com'],
            ['StarUML', 'Conception & modélisation', 'Diagrammes UML : cas d’utilisation, séquences, classes.', 'https://staruml.io'],
            ['DBeaver', 'Bases de données', 'Explorer, requêter et modéliser les bases MySQL.', 'https://dbeaver.io'],
            ['Laragon', 'Environnement & serveurs', 'Environnement de développement PHP local sous Windows.', 'https://laragon.org'],
            ['XAMPP', 'Environnement & serveurs', 'Serveur local Apache, PHP et MySQL.', 'https://www.apachefriends.org'],
            ['VMware', 'Environnement & serveurs', 'Machines virtuelles pour tester systèmes et serveurs.', 'https://www.vmware.com'],
        ];

        foreach ($outils as $ordre => [$nom, $categorie, $usage, $lien]) {
            Outil::query()->firstOrCreate(['nom' => $nom], ['categorie' => $categorie, 'usage' => $usage, 'lien' => $lien, 'actif' => true, 'ordre' => $ordre]);
        }
    }

    private function profil(): void
    {
        ConfigurationPortfolio::query()->firstOrCreate(['id' => 1], [
            'nom_complet' => 'Israël Mukadi',
            'titre_professionnel' => 'Software Engineer',
            'signature' => 'Diagnostiquer. Concevoir. Développer.',
            'accroche' => 'Je transforme les problèmes métier en solutions numériques.',
            'sous_accroche' => 'Beaucoup d’organisations perdent du temps avec des procédures manuelles et des informations dispersées. Je conçois des applications web et des systèmes de gestion qui simplifient leur fonctionnement, en partant toujours du problème, jamais de la technologie.',
            'biographie_courte' => 'Software Engineer basé à Kinshasa. Je transforme des problèmes réels en solutions numériques : applications web, systèmes de gestion et digitalisation des processus. Je construis, j’apprends et je partage.',
            'biographie_complete' => implode("\n\n", [
                'Je suis Software Engineer, diplômé d’une licence en Analyse et Programmation à l’École Informatique des Finances (EIFI), et actuellement en Master 1 d’informatique de gestion, orientation architecture logicielle.',
                'Ce qui m’intéresse, ce n’est pas seulement d’écrire du code. C’est de comprendre pourquoi une organisation perd du temps (procédures manuelles, fichiers Excel dispersés, registres papier, informations introuvables), puis de concevoir l’outil qui règle vraiment ce problème.',
                'Je travaille principalement en PHP et MySQL, avec une attention particulière à la conception : analyse des besoins, modélisation, architecture MVC, sécurité et documentation. J’explore en parallèle Laravel, Node.js, les applications temps réel et la blockchain, sans prétendre tout maîtriser au même niveau.',
                'Je suis au début de mon parcours professionnel, mais je construis sérieusement : chaque projet présenté ici indique son statut réel. Et je partage ce que j’apprends, parce que la technologie n’a de valeur que si elle devient accessible.',
            ]),
            'email' => config('portfolio.email'),
            'whatsapp' => config('portfolio.whatsapp'),
            'ville' => config('portfolio.ville'),
            'disponibilite' => 'Disponible pour des projets freelance et des collaborations',
        ]);
    }

    private function reseaux(): void
    {
        foreach (config('portfolio.reseaux') as $ordre => $reseau) {
            ReseauSocial::query()->firstOrCreate(['nom' => $reseau['nom']], [...$reseau, 'actif' => true, 'ordre' => $ordre]);
        }
    }

    private function projets(): void
    {
        $projets = [
            [
                'titre' => 'Informatisation des inscriptions scolaires',
                'nature' => NatureProjet::Academique,
                'statut' => StatutProjet::Termine,
                'annee' => 2025,
                'extrait' => 'Mémoire de licence : remplacer un processus d’inscription manuel par une application web qui centralise les dossiers des élèves.',
                'contexte' => 'Travail de fin de cycle de la licence en Analyse et Programmation (EIFI), réalisé sur le cas de l’ITIP Bumbu, un établissement scolaire de Kinshasa.',
                'probleme' => 'Les inscriptions se faisaient à la main : formulaires papier, registres et recopies successives. Résultat : de l’attente, des erreurs de saisie et des informations difficiles à retrouver au moment où l’administration en avait besoin.',
                'solution' => 'Une application web qui accompagne l’inscription de bout en bout : saisie des informations de l’élève et de son tuteur, gestion des utilisateurs par rôles, recherche et filtres, exports pour l’administration.',
                'fonctionnalites' => [
                    'Analyse du système existant et modélisation UML (cas d’utilisation, séquences, classes)',
                    'Formulaire d’inscription : élève, tuteur, informations administratives',
                    'Gestion des utilisateurs et des rôles',
                    'Recherche, filtres et pagination des dossiers',
                    'Exports Excel et PDF',
                ],
                'role' => 'Analyse du besoin, modélisation, conception de la base de données et développement de l’application, puis démonstration lors de la soutenance.',
                'enseignements' => 'Les décisions les plus importantes se prennent pendant l’analyse de l’existant, pas pendant le codage : un formulaire bien pensé commence par une bonne compréhension du parcours réel des parents et de l’administration.',
                'technologies' => ['PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript', 'Bootstrap', 'UML'],
                'image' => 'images/portfolio/demonstration-inscription.webp',
                'mis_en_avant' => true,
                'publie' => true,
                'ordre' => 1,
            ],
            [
                'titre' => 'Biletti — plateforme événementielle',
                'nature' => NatureProjet::Personnel,
                'statut' => StatutProjet::Prototype,
                'annee' => 2026,
                'extrait' => 'Découvrir, organiser et contrôler l’accès aux événements, avec une billetterie pensée pour le Mobile Money et les réalités congolaises.',
                'contexte' => 'Projet personnel : adapter la billetterie en ligne au contexte congolais (paiement Mobile Money, usage sur téléphone, événements publics comme privés).',
                'probleme' => 'Vendre des billets, gérer un événement et contrôler les entrées restent difficiles à digitaliser pour les organisateurs locaux, notamment à cause des moyens de paiement et du contrôle à l’entrée.',
                'solution' => 'Une plateforme web où les organisateurs publient des événements (validés avant publication), configurent leur billetterie et contrôlent les accès. Chaque billet porte un jeton difficile à deviner, vérifié côté serveur.',
                'fonctionnalites' => [
                    'Événements publics soumis à validation, événements privés sur invitation',
                    'Billetterie configurable : types de billets, vagues tarifaires, capacités',
                    'Invitations confirmables par lien sécurisé, sans création de compte',
                    'Contrôle d’accès des billets par des vérificateurs autorisés',
                    'Espace organisateur, administration et support',
                    'API v1 documentée (OpenAPI)',
                ],
                'role' => 'Conception produit (vision, périmètre du MVP), architecture et développement.',
                'impact' => 'Un MVP fonctionnel, testé et documenté. Prochaine étape : raccorder un vrai paiement Mobile Money.',
                'enseignements' => 'Découper une vision ambitieuse (réseau social, marketplace…) en un MVP réaliste, et consigner chaque décision dans un registre pour savoir pourquoi le produit est ce qu’il est.',
                'technologies' => ['PHP 8.4', 'MySQL / MariaDB', 'Architecture modulaire MVC', 'PHPUnit', 'PHPStan', 'OpenAPI'],
                'mis_en_avant' => true,
                'publie' => true,
                'ordre' => 2,
            ],
            [
                'titre' => 'Portfolio d’Israël Mukadi',
                'nature' => NatureProjet::Personnel,
                'statut' => StatutProjet::EnDeveloppement,
                'annee' => 2026,
                'extrait' => 'Un portfolio qui n’est pas qu’une vitrine : études de cas, parcours, services et messages se gèrent depuis un espace d’administration.',
                'probleme' => 'Un portfolio statique devient vite obsolète : chaque nouveau projet, service ou formation oblige à modifier le code.',
                'solution' => 'Une application Laravel avec un tableau de bord sécurisé. Le site public présente les projets comme des études de cas, avec leur statut réel, et les compétences par niveaux qualitatifs plutôt qu’en pourcentages.',
                'fonctionnalites' => [
                    'Études de cas : problème, solution, rôle, enseignements',
                    'Compétences présentées par niveau réel d’utilisation',
                    'Frise du parcours et des formations',
                    'Thème clair et sombre, identité « puces numériques »',
                    'Administration réservée et protégée',
                ],
                'role' => 'Conception, identité visuelle et développement.',
                'technologies' => ['Laravel 13', 'PHP 8.4', 'MySQL', 'Blade', 'Tailwind CSS 4', 'PHPUnit'],
                'publie' => true,
                'ordre' => 3,
            ],
            [
                'titre' => 'PIG-HOSPITAL',
                'nature' => NatureProjet::Academique,
                'statut' => StatutProjet::EnConception,
                'annee' => 2026,
                'extrait' => 'Système de gestion hospitalière intégrant notamment la pharmacie : projet académique de Master 1.',
                'contexte' => 'Projet académique de Master 1 en informatique de gestion.',
                'probleme' => 'Structurer les opérations administratives et le suivi des informations d’une institution hospitalière.',
                'role' => 'À préciser : modules réalisés, contribution personnelle, technologies.',
                'publie' => false,
                'ordre' => 10,
            ],
            [
                'titre' => 'Vérification des diplômes académiques',
                'nature' => NatureProjet::Recherche,
                'statut' => StatutProjet::EnConception,
                'annee' => 2026,
                'extrait' => 'Étude d’une solution de vérification de l’authenticité des diplômes, adaptée à l’enseignement supérieur en RDC.',
                'probleme' => 'Faciliter la vérification de l’authenticité des diplômes et renforcer la traçabilité du processus.',
                'solution' => 'Piste étudiée : le standard Blockcerts et les preuves cryptographiques, avec une gouvernance institutionnelle à définir.',
                'role' => 'À préciser : recherches, analyses et prototypes effectivement produits.',
                'technologies' => ['Blockcerts', 'Blockchain'],
                'publie' => false,
                'ordre' => 11,
            ],
            [
                'titre' => 'E-vote blockchain',
                'nature' => NatureProjet::Personnel,
                'statut' => StatutProjet::Prototype,
                'annee' => 2026,
                'extrait' => 'Application simple de vote électronique explorant les principes de la blockchain : transparence et intégrité des votes.',
                'role' => 'À préciser : fonctionnalités, technologies, lien du dépôt.',
                'technologies' => ['Blockchain'],
                'publie' => false,
                'ordre' => 12,
            ],
            [
                'titre' => 'L’histoire de la Terre — NASA Space Apps Challenge',
                'nature' => NatureProjet::Hackathon,
                'statut' => StatutProjet::Termine,
                'annee' => 2025,
                'extrait' => 'Site web interactif racontant l’histoire de la Terre, réalisé en équipe. Mention honorable.',
                'contexte' => 'NASA Space Apps Challenge, organisé localement par Sparks Connect.',
                'impact' => 'Mention honorable obtenue avec l’équipe.',
                'role' => 'À préciser : rôle dans l’équipe, lien du site.',
                'publie' => false,
                'ordre' => 13,
            ],
            [
                'titre' => 'Chat et quiz en temps réel',
                'nature' => NatureProjet::Personnel,
                'statut' => StatutProjet::Prototype,
                'extrait' => 'Deux exercices pour comprendre le temps réel : une messagerie instantanée et un quiz multijoueur.',
                'technologies' => ['Node.js', 'Socket.IO'],
                'role' => 'À préciser : liens des dépôts, captures.',
                'publie' => false,
                'ordre' => 14,
            ],
            [
                'titre' => 'AGORAVOTE',
                'nature' => NatureProjet::Personnel,
                'statut' => StatutProjet::Concept,
                'extrait' => 'Concept de plateforme électorale pour les universités : inscriptions des électeurs, candidatures, vote et résultats centralisés.',
                'publie' => false,
                'ordre' => 20,
            ],
            [
                'titre' => 'REVÍZ',
                'nature' => NatureProjet::Personnel,
                'statut' => StatutProjet::Concept,
                'extrait' => 'Concept d’application pour organiser et suivre ses révisions : chronomètre, calendrier, statistiques et heatmap de régularité.',
                'publie' => false,
                'ordre' => 21,
            ],
            [
                'titre' => 'TaCom Academy',
                'nature' => NatureProjet::Client,
                'statut' => StatutProjet::EnDeveloppement,
                'annee' => 2026,
                'extrait' => 'Plateforme de présentation, de formation et de gestion des inscriptions pour une académie digitale de Kinshasa.',
                'role' => 'Masqué en attendant l’accord du client pour publication.',
                'technologies' => ['PHP 8.3', 'MySQL', 'MVC'],
                'publie' => false,
                'ordre' => 30,
            ],
        ];

        foreach ($projets as $projet) {
            Projet::query()->firstOrCreate(['slug' => Str::slug($projet['titre'])], $projet);
        }

        $inscriptions = Projet::query()->where('slug', 'informatisation-des-inscriptions-scolaires')->first();

        foreach ([
            ['chemin' => 'images/portfolio/demonstration-inscription-2.webp', 'legende' => 'Démonstration du formulaire d’inscription'],
            ['chemin' => 'images/portfolio/travail-equipe.webp', 'legende' => 'Soutenance de la licence'],
        ] as $ordre => $image) {
            $inscriptions?->images()->firstOrCreate(['chemin' => $image['chemin']], [...$image, 'ordre' => $ordre]);
        }
    }

    private function competences(): void
    {
        $competences = [
            'Back-end' => [
                ['PHP', NiveauCompetence::Maitrise, 'PHP natif, orienté objet'],
                ['Architecture MVC', NiveauCompetence::Maitrise, null],
                ['Laravel', NiveauCompetence::EnDeveloppement, 'Ce portfolio'],
                ['Node.js', NiveauCompetence::EnApprentissage, 'Formation ODC'],
                ['Socket.IO', NiveauCompetence::EnApprentissage, 'Chat et quiz temps réel'],
            ],
            'Front-end' => [
                ['HTML', NiveauCompetence::Maitrise, null],
                ['CSS', NiveauCompetence::Maitrise, null],
                ['JavaScript', NiveauCompetence::Maitrise, null],
                ['Bootstrap', NiveauCompetence::Pratique, null],
                ['Tailwind CSS', NiveauCompetence::EnDeveloppement, null],
            ],
            'Données' => [
                ['MySQL', NiveauCompetence::Maitrise, null],
                ['SQL', NiveauCompetence::Maitrise, null],
                ['Modélisation de données', NiveauCompetence::Pratique, null],
            ],
            'Conception' => [
                ['Analyse des besoins', NiveauCompetence::Pratique, null],
                ['Programmation orientée objet', NiveauCompetence::Maitrise, null],
                ['UML', NiveauCompetence::Pratique, null],
                ['Principes SOLID', NiveauCompetence::EnDeveloppement, null],
                ['BPMN', NiveauCompetence::EnDeveloppement, null],
            ],
            'Outils' => [
                ['Git & GitHub', NiveauCompetence::Maitrise, null],
                ['VS Code', NiveauCompetence::Maitrise, null],
                ['Composer', NiveauCompetence::Pratique, null],
                ['Postman', NiveauCompetence::Pratique, null],
                ['DBeaver', NiveauCompetence::Pratique, null],
                ['StarUML', NiveauCompetence::Pratique, null],
            ],
            'Exploration' => [
                ['Blockchain', NiveauCompetence::EnApprentissage, 'Formation ODC'],
                ['Intelligence artificielle', NiveauCompetence::EnApprentissage, 'Certification Credly'],
                ['Cybersécurité', NiveauCompetence::AExplorer, null],
            ],
        ];

        $ordre = 0;

        foreach ($competences as $categorie => $elements) {
            foreach ($elements as [$nom, $niveau, $contexte]) {
                Competence::query()->firstOrCreate(['nom' => $nom], [
                    'categorie' => $categorie,
                    'niveau' => $niveau,
                    'contexte' => $contexte,
                    'ordre' => $ordre++,
                    'active' => true,
                ]);
            }
        }
    }

    private function parcours(): void
    {
        $etapes = [
            [
                'type' => TypeEtapeParcours::Formation,
                'poste' => 'Master 1 — Informatique de gestion, orientation architecture logicielle',
                'organisation' => 'HEC Kin',
                'lieu' => 'Kinshasa',
                'description' => 'Approfondissement de la conception et de l’architecture des systèmes d’information.',
                'date_debut' => '2026-01-01',
                'en_cours' => true,
            ],
            [
                'type' => TypeEtapeParcours::Terrain,
                'poste' => 'Chef d’équipe, cartographie censitaire',
                'organisation' => 'RGPH-2 — Institut National de la Statistique',
                'lieu' => 'RDC',
                'description' => 'Deuxième Recensement Général de la Population et de l’Habitat de la RDC. Formé comme opérateur cartographe, puis chef d’équipe sur le terrain. La cartographie censitaire repère les espaces habités, les voies et les infrastructures, et délimite les aires de dénombrement qui serviront aux agents recenseurs.',
                'date_debut' => '2026-09-01',
            ],
            [
                'type' => TypeEtapeParcours::Stage,
                'poste' => 'Stagiaire, Direction des Systèmes Informatiques',
                'organisation' => 'Ministère des Finances (RDC)',
                'lieu' => 'Kinshasa',
                'description' => 'Participation aux activités liées à la gestion des systèmes d’information, assistance aux tâches techniques et observation des processus informatiques d’une institution publique.',
                'date_debut' => '2026-01-01',
                'date_fin' => '2026-01-31',
            ],
            [
                'type' => TypeEtapeParcours::Formation,
                'poste' => 'Licence en Analyse et Programmation',
                'organisation' => 'École Informatique des Finances (EIFI)',
                'lieu' => 'Kinshasa',
                'description' => 'Programmation, bases de données, systèmes d’information et génie logiciel. Mémoire : informatisation du processus d’inscription des élèves (ITIP Bumbu). Diplôme remis lors de la collation des grades du 31 janvier 2026.',
                'date_debut' => '2022-10-01',
                'date_fin' => '2025-12-31',
            ],
            [
                'type' => TypeEtapeParcours::Entrepreneuriat,
                'poste' => 'Analyste-concepteur, développeur back-end, puis responsable marketing',
                'organisation' => 'Djaphar Market Congo',
                'lieu' => 'Kinshasa',
                'description' => 'Startup e-commerce congolaise. J’ai rejoint l’équipe avant le lancement comme analyste-concepteur, j’ai pris en charge le développement back-end au démarrage des activités, puis le marketing, jusqu’à l’arrêt de la startup.',
                'lecon' => 'Un produit ne décolle pas seulement grâce au code : acquisition, logistique et modèle économique comptent autant. J’ai vu de près pourquoi une startup peut s’arrêter, et c’est une leçon que je garde pour chaque projet.',
                'date_debut' => '2024-01-01',
                'date_fin' => '2025-12-31',
            ],
            [
                'type' => TypeEtapeParcours::Formation,
                'poste' => 'Diplôme d’État, option Mathématiques-Physique',
                'organisation' => 'Collège Notre-Dame du Congo (CNDC)',
                'lieu' => 'Kinshasa',
                'description' => 'Études secondaires en Mathématiques-Physique : la rigueur et le goût de la résolution de problèmes avant l’informatique.',
                'date_debut' => '2016-09-01',
                'date_fin' => '2022-07-31',
            ],
            [
                'type' => TypeEtapeParcours::Formation,
                'poste' => 'Écoles maternelle et primaire',
                'organisation' => 'Collège Erudissimo',
                'lieu' => 'Kinshasa',
                'description' => 'Les premières années d’apprentissage.',
                'date_debut' => '2009-09-01',
                'date_fin' => '2016-07-31',
            ],
        ];

        foreach ($etapes as $ordre => $etape) {
            Experience::query()->firstOrCreate(
                ['poste' => $etape['poste'], 'organisation' => $etape['organisation']],
                [...$etape, 'en_cours' => $etape['en_cours'] ?? false, 'publie' => true, 'ordre' => $ordre],
            );
        }
    }

    private function distinctions(): void
    {
        $distinctions = [
            ['type' => TypeDistinction::Hackathon, 'titre' => 'NASA Space Apps Challenge — Mention honorable', 'organisme' => 'Sparks Connect (édition locale)', 'description' => 'Site web interactif racontant l’histoire de la Terre, réalisé en équipe.', 'date_obtention' => '2025-10-01'],
            ['type' => TypeDistinction::Certification, 'titre' => 'Introduction to Artificial Intelligence', 'organisme' => 'Credly'],
            ['type' => TypeDistinction::Certification, 'titre' => 'Certification en entrepreneuriat', 'organisme' => 'JA Africa'],
            ['type' => TypeDistinction::Formation, 'titre' => 'Développement d’applications temps réel', 'organisme' => 'Orange Digital Center', 'description' => 'Formation intensive de trois jours, conclue par le développement d’un projet.', 'date_obtention' => '2026-01-01'],
            ['type' => TypeDistinction::Formation, 'titre' => 'Développement blockchain', 'organisme' => 'Orange Digital Center', 'description' => 'Formation intensive de trois jours, conclue par le développement d’un projet.', 'date_obtention' => '2026-01-01'],
            ['type' => TypeDistinction::Formation, 'titre' => 'Opérateur cartographe — RGPH-2', 'organisme' => 'Institut National de la Statistique', 'date_obtention' => '2026-09-01'],
            ['type' => TypeDistinction::Formation, 'titre' => 'Maîtriser LinkedIn : le réseau social des opportunités', 'organisme' => 'TaCom Team (formateur : Christian Lejeune)', 'description' => 'Personal branding, optimisation du profil, valorisation des compétences, contenu et réseau.', 'date_obtention' => '2026-01-01'],
            ['type' => TypeDistinction::Evenement, 'titre' => 'Semaine de la Technologie', 'organisme' => 'ATI × CTC — Hilton Kinshasa', 'description' => 'Panels, ateliers, networking, startups et CTF, du 20 au 24 juillet 2026.', 'date_obtention' => '2026-07-20'],
            ['type' => TypeDistinction::Evenement, 'titre' => 'Académie des Beaux-Arts — 4e édition VAR', 'organisme' => 'Académie des Beaux-Arts, Kinshasa', 'description' => 'Rôle à préciser avant publication.', 'date_obtention' => '2026-08-09', 'publie' => false],
        ];

        foreach ($distinctions as $ordre => $distinction) {
            Certification::query()->firstOrCreate(
                ['titre' => $distinction['titre']],
                [...$distinction, 'en_cours' => $distinction['en_cours'] ?? false, 'publie' => $distinction['publie'] ?? true, 'ordre' => $ordre],
            );
        }
    }

    /**
     * Catalogue de prestations (refonte de décembre 2026).
     *
     * Le développement passe en premier ; la communication digitale et la rédaction web
     * viennent en complément ; pas de publicité payante (SEA) pour l’instant.
     * Quatre niveaux : Starter, Business, Premium et Sur mesure. Aucun prix n’est inventé :
     * les montants inconnus restent « Sur devis » et se fixent dans l’administration.
     */
    private function services(): void
    {
        foreach ($this->catalogueServices() as $ordre => $service) {
            Service::query()->firstOrCreate(['slug' => Str::slug($service['titre'])], [...$service, 'actif' => true, 'ordre' => $ordre]);
        }
    }

    /**
     * @return list<array{domaine: string, titre: string, resume: string, exemples: list<string>, tarif_indicatif: string, formules: list<array{nom: string, prix: string, description: string}>}>
     */
    private function catalogueServices(): array
    {
        $developpement = 'Développement & solutions numériques';
        $technique = 'Mise en ligne, maintenance & audit';
        $communication = 'Communication digitale & rédaction web';
        $offresCombinees = 'Offres combinées';

        return [
            [
                'domaine' => $developpement,
                'titre' => 'Applications web & systèmes de gestion',
                'resume' => 'Des outils adaptés à votre fonctionnement, qui centralisent l’information et réduisent les doubles saisies.',
                'exemples' => ['Inscriptions et dossiers scolaires', 'Clients, ventes, stocks et facturation', 'Réservations, billetterie et rendez-vous', 'Tableaux de bord, exports Excel et PDF'],
                'tarif_indicatif' => 'À partir de 250 $',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Dès 250 $', 'description' => 'Un besoin ciblé et un périmètre fonctionnel limité.'],
                    ['nom' => 'Business', 'prix' => 'Dès 600 $', 'description' => 'Une application avec plusieurs modules et des règles de gestion plus avancées.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Périmètre étendu, rôles et permissions, intégrations (API, paiement) et accompagnement renforcé.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Un projet spécifique ou complexe : étude préalable, cahier des charges et proposition détaillée.'],
                ],
            ],
            [
                'domaine' => $developpement,
                'titre' => 'Sites web professionnels',
                'resume' => 'Une présence en ligne claire et rapide, administrable, pensée pour transformer un visiteur en contact.',
                'exemples' => ['Site vitrine ou institutionnel', 'Landing page de campagne', 'Portfolio ou blog administrable', 'Site événementiel ou catalogue'],
                'tarif_indicatif' => 'À partir de 100 $',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Dès 100 $', 'description' => 'Une page de présentation ou une landing page simple.'],
                    ['nom' => 'Business', 'prix' => 'Dès 250 $', 'description' => 'Un site vitrine de plusieurs pages, adapté au mobile, avec formulaire de contact.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Espace d’administration, blog ou catalogue, rédaction des pages et SEO de départ.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Fonctionnalités avancées, boutique en ligne ou intégrations spécifiques.'],
                ],
            ],
            [
                'domaine' => $developpement,
                'titre' => 'Digitalisation des processus',
                'resume' => 'Analyse de vos méthodes de travail, modélisation et proposition d’un processus plus simple, outillé ou non.',
                'exemples' => ['Diagnostic des points de blocage', 'Modélisation UML / BPMN', 'Automatisation des tâches répétitives', 'Plan d’amélioration priorisé'],
                'tarif_indicatif' => 'À partir de 200 $',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Dès 200 $', 'description' => 'Diagnostic ciblé et recommandations prioritaires.'],
                    ['nom' => 'Business', 'prix' => 'Dès 500 $', 'description' => 'Analyse plus complète, modélisation et plan d’amélioration.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Analyse, conception de la solution, automatisation et formation des utilisateurs.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Mission étendue ou accompagnement de transformation.'],
                ],
            ],
            [
                'domaine' => $technique,
                'titre' => 'Maintenance & accompagnement',
                'resume' => 'Corrections, mises à jour, sauvegardes et petites évolutions pour qu’une solution reste utile dans le temps.',
                'exemples' => ['Correction d’anomalies', 'Sauvegardes et mises à jour', 'Nouvelles fonctionnalités', 'Prise en main des utilisateurs'],
                'tarif_indicatif' => 'À partir de 50 $ / mois',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => '50 $ / mois', 'description' => 'Suivi de base et interventions limitées selon accord.'],
                    ['nom' => 'Business', 'prix' => '100 $ / mois', 'description' => 'Suivi régulier et priorité définie au contrat.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Évolutions planifiées chaque mois, suivi des performances et rapport d’intervention.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Support adapté aux contraintes et engagements convenus.'],
                ],
            ],
            [
                'domaine' => $technique,
                'titre' => 'Hébergement, mise en ligne & audit',
                'resume' => 'Mettre votre site ou votre application en ligne proprement, puis vérifier qu’il reste rapide, sécurisé et bien référencé.',
                'exemples' => ['Nom de domaine, DNS et HTTPS', 'Déploiement et migration', 'E-mails professionnels', 'Audit technique et de performance'],
                'tarif_indicatif' => 'Sur devis',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Sur devis', 'description' => 'Conseil d’hébergement, domaine et mise en ligne d’un site existant.'],
                    ['nom' => 'Business', 'prix' => 'Sur devis', 'description' => 'Déploiement d’une application, HTTPS, sauvegardes et e-mails professionnels.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Migration complète, audit technique et recommandations priorisées.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Infrastructure ou contraintes particulières, étudiées au cas par cas.'],
                ],
            ],
            [
                'domaine' => $communication,
                'titre' => 'Community management & réseaux sociaux',
                'resume' => 'Un domaine que je développe en complément du code : des profils cohérents, une ligne éditoriale et des publications régulières.',
                'exemples' => ['Audit de présence numérique', 'Création et optimisation des profils', 'Ligne éditoriale et calendrier', 'Publications, modération et rapport mensuel'],
                'tarif_indicatif' => 'Sur devis',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Sur devis', 'description' => 'Audit et optimisation des profils, bios et informations de contact.'],
                    ['nom' => 'Business', 'prix' => 'Sur devis', 'description' => 'Gestion mensuelle d’une ou deux plateformes : calendrier, publications et modération.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Plusieurs plateformes, carrousels et stories, animation de la communauté et rapport mensuel.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Campagne ou accompagnement spécifique, défini ensemble.'],
                ],
            ],
            [
                'domaine' => $communication,
                'titre' => 'Rédaction web & SEO',
                'resume' => 'Des textes clairs qui expliquent ce que vous faites, et des pages structurées pour être trouvées sur Google.',
                'exemples' => ['Pages d’accueil et de services', 'Articles de blog', 'Recherche de mots-clés', 'SEO technique de base et Search Console'],
                'tarif_indicatif' => 'Sur devis',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Sur devis', 'description' => 'Rédaction ou réécriture d’une page clé.'],
                    ['nom' => 'Business', 'prix' => 'Sur devis', 'description' => 'Les pages principales d’un site, optimisées pour le référencement.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Pages, articles réguliers, maillage interne et suivi dans Search Console.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Stratégie éditoriale SEO adaptée à votre activité.'],
                ],
            ],
            [
                'domaine' => $offresCombinees,
                'titre' => 'Présence numérique clé en main',
                'resume' => 'Un seul interlocuteur pour lancer votre activité en ligne : le site, ses textes et vos profils sociaux, alignés sur la même identité.',
                'exemples' => ['Site web et rédaction des pages', 'SEO de départ', 'Profils sociaux configurés', 'Plan de communication initial'],
                'tarif_indicatif' => 'Sur devis',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Sur devis', 'description' => 'Landing page, textes et deux profils sociaux optimisés.'],
                    ['nom' => 'Business', 'prix' => 'Sur devis', 'description' => 'Site vitrine, rédaction, SEO de départ et profils sociaux.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Tout le Business, plus un premier mois de publications et un rapport.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Lancement de boutique en ligne ou d’activité, défini ensemble.'],
                ],
            ],
            [
                'domaine' => $offresCombinees,
                'titre' => 'Présence digitale suivie',
                'resume' => 'Un abonnement pour que le site et les réseaux restent vivants : maintenance, contenus à jour et suivi des résultats.',
                'exemples' => ['Maintenance du site', 'Mises à jour des contenus', 'Gestion des réseaux sociaux', 'Rapport mensuel'],
                'tarif_indicatif' => 'Sur devis',
                'formules' => [
                    ['nom' => 'Starter', 'prix' => 'Sur devis', 'description' => 'Maintenance du site et mises à jour ponctuelles.'],
                    ['nom' => 'Business', 'prix' => 'Sur devis', 'description' => 'Maintenance, contenus à jour et une plateforme sociale gérée.'],
                    ['nom' => 'Premium', 'prix' => 'Sur devis', 'description' => 'Plusieurs plateformes, évolutions du site et rapport détaillé.'],
                    ['nom' => 'Sur mesure', 'prix' => 'Sur devis', 'description' => 'Accompagnement continu adapté à votre rythme.'],
                ],
            ],
        ];
    }

    /**
     * Refonte de décembre 2026 sur une base déjà remplie : ne touche qu’aux valeurs
     * encore identiques au contenu de départ, jamais à ce qui a été modifié dans l’administration.
     */
    private function refonteDecembre2026(): void
    {
        $ancienTitre = 'Développeur de solutions numériques';
        $profil = ConfigurationPortfolio::query()->find(1);

        if ($profil?->titre_professionnel === $ancienTitre) {
            $profil->update(['titre_professionnel' => 'Software Engineer']);
        }

        if ($profil && str_starts_with((string) $profil->biographie_courte, 'Développeur web basé à Kinshasa.')) {
            $profil->update(['biographie_courte' => preg_replace('/^Développeur web basé/u', 'Software Engineer basé', $profil->biographie_courte)]);
        }

        $anciensNoms = ['Essentiel' => 'Starter', 'Professionnel' => 'Business'];

        foreach ($this->catalogueServices() as $nouveau) {
            $service = Service::query()->where('slug', Str::slug($nouveau['titre']))->first();

            if (! $service || collect($service->formules)->contains('nom', 'Premium')) {
                continue;
            }

            $prixActuels = collect($service->formules)->map(fn (array $formule): array => [$anciensNoms[$formule['nom']] ?? $formule['nom'], $formule['prix']]);
            $prixDeDepart = collect($nouveau['formules'])->reject(fn (array $formule): bool => $formule['nom'] === 'Premium')->map(fn (array $formule): array => [$formule['nom'], $formule['prix']]);

            if ($prixActuels->values()->all() === $prixDeDepart->values()->all()) {
                $service->update(['formules' => $nouveau['formules'], 'exemples' => $nouveau['exemples'], 'domaine' => $nouveau['domaine']]);
            }
        }
    }

    private function elementsPage(): void
    {
        $elements = [
            [GroupeElementPage::Symptome, [
                ['titre' => 'Des inscriptions, ventes ou dossiers encore suivis sur papier.'],
                ['titre' => 'Plusieurs fichiers Excel qui ne disent jamais la même chose.'],
                ['titre' => 'Des informations difficiles à retrouver au moment où on en a besoin.'],
                ['titre' => 'Des tâches répétitives qui mobilisent toute une équipe.'],
                ['titre' => 'Aucune vue d’ensemble pour décider rapidement.'],
            ]],
            [GroupeElementPage::Methode, [
                ['titre' => 'Diagnostiquer', 'texte' => 'Comprendre votre activité, vos utilisateurs et ce qui ralentit réellement le travail. Parfois, la bonne réponse n’est même pas une application.'],
                ['titre' => 'Concevoir', 'texte' => 'Définir le périmètre, les parcours, les données et l’architecture avant d’écrire la moindre ligne de code.'],
                ['titre' => 'Développer', 'texte' => 'Construire par étapes, tester, sécuriser et documenter, avec des validations régulières de votre côté.'],
                ['titre' => 'Accompagner', 'texte' => 'Mettre en service, former les utilisateurs et faire évoluer l’outil avec votre organisation.'],
            ]],
            [GroupeElementPage::Engagement, [
                ['titre' => 'Le besoin avant la technologie', 'texte' => 'Je commence par comprendre votre fonctionnement. Je ne recommande pas systématiquement une application.'],
                ['titre' => 'Un périmètre clair', 'texte' => 'Fonctionnalités, livrables, délais et budget sont écrits et validés avant le démarrage.'],
                ['titre' => 'Une communication directe', 'texte' => 'Vous savez où en est le projet, y compris ses limites et ses risques.'],
                ['titre' => 'Une solution adaptée au terrain', 'texte' => 'Pas de copier-coller : des outils pensés pour vos utilisateurs, votre contexte et votre budget.'],
            ]],
            [GroupeElementPage::Domaine, [
                ['titre' => 'Éducation', 'texte' => 'Inscriptions, dossiers des élèves, notes, présences et paiements.'],
                ['titre' => 'Santé', 'texte' => 'Rendez-vous, dossiers, pharmacie et organisation interne.'],
                ['titre' => 'PME & commerce', 'texte' => 'Clients, stocks, ventes, employés et tableaux de bord.'],
                ['titre' => 'Organisations & associations', 'texte' => 'Membres, rapports et circulation de l’information.'],
                ['titre' => 'Événements', 'texte' => 'Billetterie, invitations et contrôle des accès.'],
            ]],
            [GroupeElementPage::Reflexion, [
                ['titre' => 'Derrière un bouton, c’est tout un système.', 'texte' => 'Un simple clic déclenche une chaîne entière : des données vérifiées, enregistrées, sécurisées puis transmises à la bonne personne. C’est cette partie invisible que je conçois avec soin.', 'image' => 'images/portfolio/post-bouton-systeme.webp'],
                ['titre' => 'Le code généré en 5 minutes peut devenir la dette technique des 5 prochaines années.', 'texte' => 'Aller vite au départ coûte souvent cher ensuite. Je préfère un code lisible, testé et documenté, que l’on peut faire évoluer sans tout reconstruire.', 'image' => 'images/portfolio/post-dette-technique.webp'],
                ['titre' => 'Un développeur est celui qui écrit du code… pas seulement !', 'texte' => 'Avant la première ligne de code, il y a l’écoute, la compréhension du métier et l’analyse du besoin. Le code n’est que la dernière étape de la solution.', 'image' => 'images/portfolio/post-developpeur.webp'],
            ]],
            [GroupeElementPage::Galerie, [
                ['titre' => 'Remise de mon diplôme de licence, EIFI', 'image' => 'images/portfolio/remise-diplome.webp'],
                ['titre' => 'Démonstration de mon projet de fin de licence', 'image' => 'images/portfolio/demonstration-inscription-2.webp'],
                ['titre' => 'Soutenance de ma licence', 'image' => 'images/portfolio/travail-equipe.webp'],
                ['titre' => 'Semaine de la Technologie ATI × CTC : conférences, ateliers et rencontres', 'image' => 'images/portfolio/semaine-technologie-ati-ctc.webp'],
                ['titre' => 'À la faculté', 'image' => 'images/portfolio/concentration-code.webp'],
            ]],
        ];

        foreach ($elements as [$groupe, $liste]) {
            foreach ($liste as $ordre => $element) {
                ElementPage::query()->firstOrCreate(
                    ['groupe' => $groupe, 'titre' => $element['titre']],
                    [...$element, 'actif' => true, 'ordre' => $ordre],
                );
            }
        }
    }
}
