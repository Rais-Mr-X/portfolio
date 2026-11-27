/**
 * Interactions du portfolio : thème, menu mobile, en-tête au défilement,
 * apparitions au défilement et pistes de circuit qui se dessinent.
 * Aucune dépendance : le site doit rester léger sur une connexion moyenne.
 */

const racine = document.documentElement;

function initialiserBasculeTheme() {
    document.querySelectorAll('[data-bascule-theme]').forEach((bouton) => {
        bouton.addEventListener('click', () => {
            const estSombre = racine.classList.toggle('dark');
            localStorage.theme = estSombre ? 'sombre' : 'clair';
        });
    });
}

function initialiserMenuMobile() {
    const bouton = document.querySelector('[data-bouton-menu]');
    const menu = document.querySelector('[data-menu-mobile]');

    if (!bouton || !menu) {
        return;
    }

    const fermer = () => {
        menu.classList.add('hidden');
        bouton.setAttribute('aria-expanded', 'false');
    };

    bouton.addEventListener('click', () => {
        const estOuvert = menu.classList.toggle('hidden') === false;
        bouton.setAttribute('aria-expanded', String(estOuvert));
    });

    menu.querySelectorAll('a').forEach((lien) => lien.addEventListener('click', fermer));
    document.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'Escape') {
            fermer();
        }
    });
}

function initialiserEnTete() {
    const entete = document.querySelector('[data-entete]');

    if (!entete) {
        return;
    }

    const mettreAJour = () => entete.toggleAttribute('data-defile', window.scrollY > 8);
    mettreAJour();
    window.addEventListener('scroll', mettreAJour, { passive: true });
}

function initialiserApparitions() {
    const elements = document.querySelectorAll('[data-apparition], [data-piste]');

    if (!('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('est-visible'));

        return;
    }

    const observateur = new IntersectionObserver(
        (entrees) => {
            entrees.forEach((entree) => {
                if (entree.isIntersecting) {
                    entree.target.classList.add('est-visible');
                    observateur.unobserve(entree.target);
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px' },
    );

    elements.forEach((element) => {
        const delai = element.dataset.delai;

        if (delai) {
            element.style.animationDelay = `${delai}ms`;
        }

        observateur.observe(element);
    });
}

function initialiserProgression() {
    const barre = document.querySelector('[data-progression]');
    const boutonHaut = document.querySelector('[data-retour-haut]');

    const mettreAJour = () => {
        const hauteur = document.documentElement.scrollHeight - window.innerHeight;
        const progression = hauteur > 0 ? window.scrollY / hauteur : 0;

        barre?.style.setProperty('--progression', progression.toFixed(4));
        boutonHaut?.toggleAttribute('data-visible', window.scrollY > 800);
    };

    mettreAJour();
    window.addEventListener('scroll', mettreAJour, { passive: true });
    boutonHaut?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

initialiserBasculeTheme();
initialiserProgression();
initialiserMenuMobile();
initialiserEnTete();
initialiserApparitions();
