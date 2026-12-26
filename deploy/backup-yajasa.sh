#!/usr/bin/env bash
# Skrip backup harian database MySQL + bukti foto privat YaJasa (yajasa.id)
# Pasang kredensial MySQL secara terpisah di /etc/yajasa/backup.cnf (chmod 600):
#   [client]
#   user=yajasa_backup
#   password=GANTI_DENGAN_PASSWORD_KUAT
#   host=127.0.0.1
#
# Jadwalkan di cron (02:00 WIB):
#   0 2 * * * /bin/bash /var/www/yajasa.id/deploy/backup-yajasa.sh >> /var/log/yajasa-backup.log 2>&1

set -euo pipefail
umask 077

APP_DIR="${APP_DIR:-/var/www/yajasa.id}"
BACKUP_ROOT="${BACKUP_ROOT:-/var/backups/yajasa}"
DB_NAME="${DB_NAME:-yajasa_prod}"
MYSQL_CNF="${MYSQL_CNF:-/etc/yajasa/backup.cnf}"
RETENTION_DAYS="${RETENTION_DAYS:-14}"
STAMP="$(date +%F_%H%M%S)"

mkdir -p "${BACKUP_ROOT}/db" "${BACKUP_ROOT}/evidence"
chmod 700 "${BACKUP_ROOT}" "${BACKUP_ROOT}/db" "${BACKUP_ROOT}/evidence"

echo "[$(date -Is)] Memulai backup database ${DB_NAME}..."
if [[ -f "${MYSQL_CNF}" ]]; then
    mysqldump --defaults-extra-file="${MYSQL_CNF}" \
        --single-transaction --routines --triggers --quick \
        "${DB_NAME}" | gzip -9 > "${BACKUP_ROOT}/db/db-${STAMP}.sql.gz"
    chmod 600 "${BACKUP_ROOT}/db/db-${STAMP}.sql.gz"
else
    echo "ERROR: File kredensial ${MYSQL_CNF} tidak ditemukan." >&2
    exit 1
fi

EVIDENCE_DIR="${APP_DIR}/storage/app/private/evidence"
if [[ -d "${EVIDENCE_DIR}" ]]; then
    echo "[$(date -Is)] Memulai backup bukti foto privat..."
    tar -czf "${BACKUP_ROOT}/evidence/evidence-${STAMP}.tar.gz" -C "${APP_DIR}/storage/app/private" evidence
    chmod 600 "${BACKUP_ROOT}/evidence/evidence-${STAMP}.tar.gz"
fi

echo "[$(date -Is)] Membersihkan backup lebih lama dari ${RETENTION_DAYS} hari..."
find "${BACKUP_ROOT}/db" -name 'db-*.sql.gz' -type f -mtime +"${RETENTION_DAYS}" -delete
find "${BACKUP_ROOT}/evidence" -name 'evidence-*.tar.gz' -type f -mtime +"${RETENTION_DAYS}" -delete

echo "[$(date -Is)] Backup YaJasa selesai."
