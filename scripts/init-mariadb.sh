#!/usr/bin/env bash
# One-time initialization of MariaDB datadir + portfolio database + admin user.
# Idempotent: skips bootstrap if already initialized; recreates schema/seed if --force is passed.
set -e

BASEDIR="$(cd "$(dirname "$0")/.." && pwd)"
DATADIR="$BASEDIR/.data/mysql"
SHARE="/nix/store/a4jsa8kjdn3wlccj2wkvhxqza38rpxzf-mariadb-server-10.11.13/share/mysql"

if [ ! -d "$SHARE" ]; then
  SHARE="$(dirname "$(dirname "$(readlink -f "$(which mariadbd)")")")/share/mysql"
fi

mkdir -p "$BASEDIR/.data"

if [ ! -d "$DATADIR/mysql" ]; then
  echo "Bootstrapping MariaDB datadir at $DATADIR..."
  rm -rf "$DATADIR"
  mkdir -p "$DATADIR"
  TMPSQL="$BASEDIR/.data/_init.sql"
  {
    echo "CREATE DATABASE IF NOT EXISTS mysql;"
    echo "USE mysql;"
    cat "$SHARE/mysql_system_tables.sql"
    cat "$SHARE/mysql_system_tables_data.sql"
    cat "$SHARE/mysql_performance_tables.sql"
    echo "CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  } > "$TMPSQL"
  mariadbd --no-defaults --user="$USER" --datadir="$DATADIR" --bootstrap --default-storage-engine=InnoDB < "$TMPSQL"
  rm -f "$TMPSQL"
  echo "Datadir bootstrapped."
else
  echo "Datadir already initialized."
fi
