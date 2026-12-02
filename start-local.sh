#!/bin/sh
set -eu
ROOT=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
PHP=${PORTFOLIO_PHP:-/Applications/XAMPP/bin/php}
MYSQL_BIN=${PORTFOLIO_MYSQL_BIN:-/Applications/XAMPP/xamppfiles/bin}
MARIADB_SERVER=${PORTFOLIO_MARIADB_SERVER:-/Applications/XAMPP/xamppfiles/sbin/mariadbd}
DATA_DIR=${PORTFOLIO_DATA_DIR:-/private/tmp/net-aegis-mariadb}
PORT=${PORTFOLIO_DB_PORT:-3307}
if [ ! -x "$PHP" ]; then echo "XAMPP PHP was not found at $PHP. Set PORTFOLIO_PHP to your php executable." >&2; exit 1; fi
if [ ! -x "$MARIADB_SERVER" ] || [ ! -x "$MYSQL_BIN/mysql" ]; then echo "XAMPP MariaDB tools were not found under $MYSQL_BIN." >&2; exit 1; fi
if ! "$MYSQL_BIN/mysqladmin" -h127.0.0.1 -P"$PORT" -uroot ping >/dev/null 2>&1; then
  if [ ! -d "$DATA_DIR/mysql" ]; then
    mkdir -p "$DATA_DIR"
    "$MYSQL_BIN/mariadb-install-db" --no-defaults --datadir="$DATA_DIR" --user="$(id -un)" --auth-root-authentication-method=normal --skip-test-db
  fi
  nohup "$MARIADB_SERVER" --no-defaults --datadir="$DATA_DIR" --socket="$DATA_DIR/mysql.sock" --pid-file="$DATA_DIR/mysql.pid" --port="$PORT" --bind-address=127.0.0.1 --skip-log-error >"$DATA_DIR/server.log" 2>&1 </dev/null &
  ready=0
  tries=0
  while [ "$tries" -lt 30 ]; do
    if "$MYSQL_BIN/mysqladmin" -h127.0.0.1 -P"$PORT" -uroot ping >/dev/null 2>&1; then ready=1; break; fi
    tries=$((tries + 1)); sleep 1
  done
  if [ "$ready" -ne 1 ]; then echo "MariaDB did not start. Review $DATA_DIR/server.log" >&2; exit 1; fi
fi
if ! "$MYSQL_BIN/mysql" -h127.0.0.1 -P"$PORT" -uroot -Nse "SHOW DATABASES LIKE 'portfolio'" | grep -qx portfolio; then
  "$MYSQL_BIN/mysql" -h127.0.0.1 -P"$PORT" -uroot < "$ROOT/database/portfolio.sql"
fi
printf 'Portfolio is ready at http://127.0.0.1:8000\nPress Ctrl+C to stop PHP. MariaDB listens on port %s.\n' "$PORT"
cd "$ROOT"
exec "$PHP" -S 127.0.0.1:8000 -t "$ROOT"
