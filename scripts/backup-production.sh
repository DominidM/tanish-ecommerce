#!/usr/bin/env bash
# Backup de producción para TANISH (VPS con Docker).
# Correr en el VPS, desde la raíz del repo: ./scripts/backup-production.sh
# Exporta: base de datos Laravel, configuración de despliegue y assets locales.
# NO incluye .env.production / .env.soa (secretos -> gestor de contraseñas).
set -Eeuo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
REPO_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"
ENV_FILE="${ENV_FILE:-${REPO_ROOT}/.env.production}"
SOA_ENV_FILE="${SOA_ENV_FILE:-${REPO_ROOT}/.env.soa}"
BACKUP_DIR="${BACKUP_DIR:-${REPO_ROOT}/backups}"
TIMESTAMP="$(date +%Y%m%d-%H%M%S)"

MYSQL_CONTAINER="${MYSQL_CONTAINER:-tanish-prod-mysql}"

if [[ ! -f "${ENV_FILE}" ]]; then
  echo "Falta ${ENV_FILE}. Copia .env.production.example a .env.production antes de ejecutar backups." >&2
  exit 1
fi

if [[ ! -f "${SOA_ENV_FILE}" ]]; then
  echo "Falta ${SOA_ENV_FILE}. Copia .env.soa.example a .env.soa antes de ejecutar backups." >&2
  exit 1
fi

# shellcheck disable=SC1090
set -a
source "${ENV_FILE}"
source "${SOA_ENV_FILE}"
set +a

mkdir -p "${BACKUP_DIR}"

echo "[1/2] Exportando base de datos Laravel (${LARAVEL_DB_DATABASE})..."
docker exec "${MYSQL_CONTAINER}" mysqldump \
  -u"${LARAVEL_DB_USERNAME}" -p"${LARAVEL_DB_PASSWORD}" \
  --no-tablespaces --single-transaction --routines --events --skip-comments \
  "${LARAVEL_DB_DATABASE}" | gzip > "${BACKUP_DIR}/mysql-${LARAVEL_DB_DATABASE}-${TIMESTAMP}.sql.gz"

echo "[2/2] Guardando configuración y assets locales..."
tar -czf "${BACKUP_DIR}/config-and-assets-${TIMESTAMP}.tar.gz" -C "${REPO_ROOT}" \
  docker-compose.prod.yml \
  docker-compose.soa.yml \
  .env.production.example \
  .env.soa.example \
  caddy \
  workers/tanish-proxy \
  laravel/public/images \
  laravel/public/css \
  laravel/public/js

echo "Backups creados en ${BACKUP_DIR}:"
ls -lh "${BACKUP_DIR}" | tail -n +2
echo
echo "IMPORTANTE: copia estos archivos FUERA del VPS (PC, Drive, bucket)."
echo "Los snapshots de Contabo no reemplazan un backup externo."
