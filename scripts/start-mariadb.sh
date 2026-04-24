#!/usr/bin/env bash
# Starts MariaDB in the foreground for the workspace dev environment.
# Data dir lives in .data/mysql, unix socket in .data/mysql.sock.
set -e

BASEDIR="$(cd "$(dirname "$0")/.." && pwd)"
DATADIR="$BASEDIR/.data/mysql"
SOCK="$BASEDIR/.data/mysql.sock"
LOGDIR="$BASEDIR/.data"

if [ ! -d "$DATADIR/mysql" ]; then
  echo "MariaDB datadir not initialized. Run scripts/init-mariadb.sh first." >&2
  exit 1
fi

exec mariadbd \
  --no-defaults \
  --user="$USER" \
  --datadir="$DATADIR" \
  --socket="$SOCK" \
  --port=3000 \
  --bind-address=0.0.0.0 \
  --skip-log-bin \
  --innodb-buffer-pool-size=64M \
  --innodb-flush-log-at-trx-commit=2 \
  --innodb-doublewrite=0 \
  --pid-file="$LOGDIR/mariadb.pid" \
  --log-error="$LOGDIR/mariadb-error.log" \
  --console
