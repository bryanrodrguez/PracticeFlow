#!/bin/sh
# Levanta una demo local con su propia base SQLite. No toca la base configurada en .env.
set -e
cd "$(dirname "$0")"
PHP="${PHP:-$(command -v php || echo "$HOME/dev-tools/php/php")}"

export DB_CONNECTION=sqlite DB_DATABASE="$PWD/database/demo.sqlite" DB_URL= SESSION_DRIVER=file CACHE_STORE=file QUEUE_CONNECTION=sync MAIL_MAILER=log APP_URL="http://127.0.0.1:${PORT:=8010}"

"$PHP" artisan config:clear >/dev/null
if [ "$("$PHP" artisan config:show database.default | grep -c sqlite)" = "0" ]; then
    echo "Abortado: la demo no quedó apuntando a SQLite."; exit 1
fi

if [ ! -f "$DB_DATABASE" ] || [ "$1" = "--reset" ]; then
    : > "$DB_DATABASE"
    "$PHP" artisan migrate --force
    "$PHP" artisan db:seed --class=DemoSeeder --force
fi

echo "Usuarios (clave demo1234): admin, jefe, tutor, nuevo, solicitud, curso, revision, correccion, aprobado  @demo.test"
exec "$PHP" artisan serve --no-reload --port="$PORT"
