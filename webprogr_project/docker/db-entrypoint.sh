#!/bin/bash
set -euo pipefail

if [ ! -d /var/lib/mysql/mysql ]; then
    cp -a /seed/mysql/. /var/lib/mysql/
    chown -R mysql:mysql /var/lib/mysql
fi

exec docker-entrypoint.sh mysqld
