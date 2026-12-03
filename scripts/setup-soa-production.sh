#!/usr/bin/env bash
# ---------------------------------------------------------------------------
# Prepara el servicio Laravel en producción:
#   - crea el esquema y usuario MySQL exclusivos
#   - escribe .env.soa con permisos 600
#
# Uso (en el VPS, desde la raíz del repo):
#   TANISH_ADMIN_PASSWORD='...' bash scripts/setup-soa-production.sh
# ---------------------------------------------------------------------------
set -Eeuo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
ENV_FILE="${ENV_FILE:-${REPO_ROOT}/.env.production}"
SOA_ENV_FILE="${SOA_ENV_FILE:-${REPO_ROOT}/.env.soa}"

if [[ -f "${SOA_ENV_FILE}" ]]; then
  echo "Ya existe ${SOA_ENV_FILE}. No se sobrescribe."
  exit 0
fi

if [[ ! -f "${ENV_FILE}" ]]; then
  echo "Falta ${ENV_FILE}." >&2
  exit 1
fi

# shellcheck disable=SC1090
set -a
source "${ENV_FILE}"
set +a

TANISH_ADMIN_PASSWORD="${TANISH_ADMIN_PASSWORD:-}"
if [[ -z "${TANISH_ADMIN_PASSWORD}" ]]; then
  echo "Define TANISH_ADMIN_PASSWORD para crear el administrador." >&2
  exit 1
fi

IP="$(hostname -I | awk '{print $1}')"
CADDY_ADMIN_DOMAIN="${CADDY_ADMIN_DOMAIN:-http://admin.${IP}.nip.io}"
LARAVEL_URL="${LARAVEL_URL:-${CADDY_ADMIN_DOMAIN}}"
LARAVEL_DB_DATABASE="${LARAVEL_DB_DATABASE:-tanish_laravel}"
LARAVEL_DB_USERNAME="${LARAVEL_DB_USERNAME:-tanish_laravel}"
LARAVEL_DB_PASSWORD="${LARAVEL_DB_PASSWORD:-$(openssl rand -hex 16)}"
LARAVEL_APP_KEY="${LARAVEL_APP_KEY:-base64:$(openssl rand -base64 32 | tr -d '\n')}"
TANISH_WHATSAPP_NUMBER="${TANISH_WHATSAPP_NUMBER:-51975852932}"
TANISH_CURRENCY="${TANISH_CURRENCY:-PEN}"
TANISH_CURRENCY_SYMBOL="${TANISH_CURRENCY_SYMBOL:-S/}"
TANISH_CONTACT_EMAIL="${TANISH_CONTACT_EMAIL:-contacto@tanish.com}"
TANISH_ADMIN_EMAIL_TO="${TANISH_ADMIN_EMAIL_TO:-solvegrades@gmail.com}"
TANISH_CONTACT_PHONE="${TANISH_CONTACT_PHONE:-+51 999 999 999}"
TANISH_CONTACT_HOURS="${TANISH_CONTACT_HOURS:-Lun - Sáb: 9:00 AM - 6:00 PM}"
TANISH_PRODUCTS_PER_PAGE="${TANISH_PRODUCTS_PER_PAGE:-9}"
TANISH_ADMIN_USERNAME="${TANISH_ADMIN_USERNAME:-tanish_admin}"
TANISH_ADMIN_EMAIL="${TANISH_ADMIN_EMAIL:-tanish_admin@tanish.local}"
WHATSAPP_DRIVER="${WHATSAPP_DRIVER:-log}"

echo "[1/2] Creando esquema y usuario MySQL de Laravel..."
docker exec -i tanish-prod-mysql mysql -uroot -p"${MYSQL_ROOT_PASSWORD}" <<SQL
CREATE DATABASE IF NOT EXISTS \`${LARAVEL_DB_DATABASE}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${LARAVEL_DB_USERNAME}'@'%' IDENTIFIED BY '${LARAVEL_DB_PASSWORD}';
ALTER USER '${LARAVEL_DB_USERNAME}'@'%' IDENTIFIED BY '${LARAVEL_DB_PASSWORD}';
GRANT ALL PRIVILEGES ON \`${LARAVEL_DB_DATABASE}\`.* TO '${LARAVEL_DB_USERNAME}'@'%';
FLUSH PRIVILEGES;
SQL

echo "[2/2] Escribiendo ${SOA_ENV_FILE} (permisos 600)..."
umask 077
cat > "${SOA_ENV_FILE}" <<EOF
CADDY_ADMIN_DOMAIN=${CADDY_ADMIN_DOMAIN}
LARAVEL_URL=${LARAVEL_URL}
LARAVEL_APP_KEY=${LARAVEL_APP_KEY}
LARAVEL_DB_DATABASE=${LARAVEL_DB_DATABASE}
LARAVEL_DB_USERNAME=${LARAVEL_DB_USERNAME}
LARAVEL_DB_PASSWORD=${LARAVEL_DB_PASSWORD}
TANISH_WHATSAPP_NUMBER=${TANISH_WHATSAPP_NUMBER}
TANISH_CURRENCY=${TANISH_CURRENCY}
TANISH_CURRENCY_SYMBOL=${TANISH_CURRENCY_SYMBOL}
TANISH_CONTACT_EMAIL=${TANISH_CONTACT_EMAIL}
TANISH_ADMIN_EMAIL_TO=${TANISH_ADMIN_EMAIL_TO}
TANISH_CONTACT_PHONE=${TANISH_CONTACT_PHONE}
TANISH_CONTACT_HOURS=${TANISH_CONTACT_HOURS}
TANISH_PRODUCTS_PER_PAGE=${TANISH_PRODUCTS_PER_PAGE}
TANISH_ADMIN_USERNAME=${TANISH_ADMIN_USERNAME}
TANISH_ADMIN_EMAIL=${TANISH_ADMIN_EMAIL}
TANISH_ADMIN_PASSWORD=${TANISH_ADMIN_PASSWORD}
WHATSAPP_DRIVER=${WHATSAPP_DRIVER}
EOF
chmod 600 "${SOA_ENV_FILE}"

echo "Listo."
echo "  Panel:   ${LARAVEL_URL}/admin"
echo "  Usuario: ${TANISH_ADMIN_USERNAME}"
echo "  Archivo: ${SOA_ENV_FILE}"
echo
echo "Siguiente paso: bash scripts/deploy-production.sh"
