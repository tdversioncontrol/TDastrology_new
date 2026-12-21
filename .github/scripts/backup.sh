#!/bin/bash
# Runs on the live server. Saves the site files and database to ~/site-backups,
# which is outside the web folder. Prints no credentials: the logs are public.
set -euo pipefail
umask 077
site="$HOME/$1"
name="astrology-$(date +%Y%m%d-%H%M%S)"
dest="$HOME/site-backups/$name"
complete=
# Any failure, expected or not, removes the unfinished backup.
trap '[ -n "$complete" ] || rm -rf "$dest"' EXIT
fail() { echo "BACKUP FAILED: $1"; exit 1; }
[ -f "$site/.env" ] || { echo "BACKUP FAILED: live site not found"; exit 1; }
mkdir -p "$dest"

env_value() {
  { grep -E "^$1=" "$site/.env" || true; } | tail -n 1 | cut -d= -f2- | tr -d '\r' \
    | sed -e 's/[[:space:]]*$//' -e 's/^"\(.*\)"$/\1/' -e "s/^'\(.*\)'\$/\1/"
}
db=$(env_value DB_DATABASE); user=$(env_value DB_USERNAME); pass=$(env_value DB_PASSWORD)
host=$(env_value DB_HOST); port=$(env_value DB_PORT)
[ -n "$db" ] && [ -n "$user" ] || fail "database settings not found in the live .env"
dump=$(command -v mariadb-dump || command -v mysqldump) || fail "no database dump tool on the server"

MYSQL_PWD="$pass" "$dump" --host="${host:-localhost}" --port="${port:-3306}" --user="$user" \
  --single-transaction --quick --no-tablespaces --triggers "$db" 2>/dev/null \
  | gzip > "$dest/database.sql.gz" || fail "the database could not be exported"
gzip -dc "$dest/database.sql.gz" | tail -n 3 | grep -q "Dump completed" || fail "the database export is incomplete"
tables=$(gzip -dc "$dest/database.sql.gz" | grep -c '^CREATE TABLE') || fail "the database export has no tables"

# Stop rather than fill the hosting account, which would break live sites.
need=$(du -sm --exclude=.git "$site" | awk '{ print $1 }')
free=$(quota -w 2>/dev/null | awk '$1 ~ /^\// && $3+0 > 0 { gsub(/\*/, "", $2); print int(($3 - $2) / 1024); exit }' || true)
if [ -n "$free" ] && [ "$free" -lt $((need + 100)) ]; then
  fail "not enough free space on the hosting account"
fi

# The live folder's .git is a broken leftover, so it is skipped.
# tar returns 1 when a file (such as a log) changes while it is being read.
code=0
tar --exclude="$(basename "$site")/.git" -czf "$dest/files.tar.gz" -C "$(dirname "$site")" "$(basename "$site")" 2>/dev/null || code=$?
[ "$code" -le 1 ] || fail "the site files could not be saved (is the disk full?)"
files=$(tar -tzf "$dest/files.tar.gz" | wc -l | tr -d ' ') || fail "the files archive is damaged"

size=$(du -sh "$dest" | cut -f1 | tr -d ' ')
complete=yes
echo "BACKUP OK: ~/site-backups/$name ($tables tables, $files files and folders, $size)"
