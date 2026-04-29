#!/usr/bin/env sh
set -eu

SCRIPT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
PROJECT_ROOT=$(CDPATH= cd -- "$SCRIPT_DIR/.." && pwd)
DOCKER_DATA_PATH="$PROJECT_ROOT/.docker-data"

cd "$PROJECT_ROOT"
docker compose down
rm -rf "$DOCKER_DATA_PATH"
docker compose up -d --build
