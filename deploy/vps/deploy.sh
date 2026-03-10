#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT_DIR"

if [[ ! -f deploy/vps/.env ]]; then
  echo "Missing deploy/vps/.env"
  echo "Run: cp deploy/vps/.env.example deploy/vps/.env"
  echo "Then edit passwords in deploy/vps/.env"
  exit 1
fi

echo "Starting production stack..."
docker compose --env-file deploy/vps/.env -f docker-compose.vps.yml up -d --build

echo "\nRunning containers:"
docker compose --env-file deploy/vps/.env -f docker-compose.vps.yml ps

echo "\nApp is available at: http://$(curl -s ifconfig.me || hostname -I | awk '{print $1}')/"
