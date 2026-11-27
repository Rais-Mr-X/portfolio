#!/usr/bin/env bash
#
# Déploie le portfolio sur Alwaysdata (israel-mukadi.alwaysdata.net).
#
#   ./deployer-alwaysdata.sh            publie le dernier commit (HEAD)
#   ./deployer-alwaysdata.sh v1.0.0     publie un tag ou un commit précis
#   DRY_RUN=1 ./deployer-alwaysdata.sh  montre ce qui changerait, sans rien modifier
#   ENVOYER_ENV=1 ./deployer-alwaysdata.sh  renvoie aussi .env.production vers le serveur
#   SANS_MIGRATION=1 ./deployer-alwaysdata.sh  publie le code sans toucher à la base de données
#   ALWAYSDATA_HOTE=compte@adresse ./deployer-alwaysdata.sh  force l'hôte SSH (par exemple une IP)
#
# Le script publie le contenu exact d'un commit (jamais les fichiers non commités),
# compile les assets localement, conserve .env, vendor/ et storage/ sur le serveur,
# puis installe les dépendances, applique les migrations et met en cache la configuration.

set -euo pipefail

COMPTE="${ALWAYSDATA_COMPTE:-israel-mukadi}"
HOTE="${ALWAYSDATA_HOTE:-${COMPTE}@ssh-${COMPTE}.alwaysdata.net}"
DESTINATION_PARENTE="/home/${COMPTE}"
DESTINATION="${DESTINATION_PARENTE}/www"
REFERENCE="${1:-HEAD}"
DRY_RUN="${DRY_RUN:-0}"

cd "$(dirname "$0")"

if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
    echo "Attention : des modifications ne sont pas commitées. Seul le commit ${REFERENCE} sera publié."
fi

COMMIT="$(git rev-parse --short "${REFERENCE}")"
TEMPORAIRE="$(mktemp -d)"
trap 'rm -rf "${TEMPORAIRE}"' EXIT

echo "→ Extraction du commit ${COMMIT}"
git archive "${REFERENCE}" | tar -x -C "${TEMPORAIRE}"

echo "→ Compilation des assets (Vite)"
(cd "${TEMPORAIRE}" && npm ci --no-audit --no-fund --silent && npm run build --silent && rm -rf node_modules)

OPTIONS_RSYNC=(
    -az --delete --itemize-changes
    --exclude=/.env
    --exclude=/.htaccess
    --exclude=/vendor/
    --exclude=/storage/
    --exclude=/public/storage
    --exclude=/node_modules/
    --exclude=/tests/
    --exclude=/.agents/
    --exclude=/.claude/
    --exclude=/.codex/
    --exclude=/AGENTS.md
    --exclude=/CLAUDE.md
    --exclude=/STRUCTURE.MD
    --exclude=/.mcp.json
    --exclude=/boost.json
    --exclude=/phpunit.xml
    --exclude=/deployer-alwaysdata.sh
)

if [ "${DRY_RUN}" = "1" ]; then
    echo "→ Simulation : fichiers qui seraient modifiés"
    rsync "${OPTIONS_RSYNC[@]}" --dry-run "${TEMPORAIRE}/" "${HOTE}:${DESTINATION}/"
    exit 0
fi

if grep -q "A_REMPLIR" .env.production 2>/dev/null; then
    echo "Complétez d'abord les valeurs « A_REMPLIR » de .env.production."
    exit 1
fi

echo "→ Envoi des fichiers vers ${HOTE}:${DESTINATION}"
ssh "${HOTE}" "mkdir -p ${DESTINATION}"
rsync "${OPTIONS_RSYNC[@]}" "${TEMPORAIRE}/" "${HOTE}:${DESTINATION}/"

# Le .env de production est envoyé s'il manque sur le serveur, ou si ENVOYER_ENV=1 est précisé.
if [ -f .env.production ] && { [ "${ENVOYER_ENV:-0}" = "1" ] || ! ssh "${HOTE}" "test -f ${DESTINATION}/.env"; }; then
    echo "→ Envoi de la configuration de production (.env)"
    scp -q .env.production "${HOTE}:${DESTINATION}/.env"
    ssh "${HOTE}" "chmod 600 ${DESTINATION}/.env"
fi

echo "→ Installation et mise en service sur le serveur"
MIGRER="php artisan migrate --force"
[ "${SANS_MIGRATION:-0}" = "1" ] && MIGRER="echo 'Migrations ignorées (SANS_MIGRATION=1).'"

ssh "${HOTE}" bash -s <<DISTANT
set -euo pipefail
cd "${DESTINATION}"
test -f .env || { echo "Le fichier .env de production est absent : créez-le avant de déployer."; exit 1; }
mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
composer install --no-dev --optimize-autoloader --no-interaction --quiet
${MIGRER}
[ -L public/storage ] || php artisan storage:link
php artisan optimize || echo "Mise en cache différée."
echo "Commit ${COMMIT} en ligne."
DISTANT
