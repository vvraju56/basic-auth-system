#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT_DIR"

if [[ ! -f deploy/aws/.env ]]; then
  echo "Missing deploy/aws/.env"
  echo "Run: cp deploy/aws/.env.example deploy/aws/.env"
  echo "Then edit passwords in deploy/aws/.env"
  exit 1
fi

echo "Deploying auth/profile app to EC2..."
docker compose --env-file deploy/aws/.env -f docker-compose.vps.yml up -d --build

echo "\nContainers status:"
docker compose --env-file deploy/aws/.env -f docker-compose.vps.yml ps

echo "\nPublic URL: http://$(curl -s ifconfig.me || hostname -I | awk '{print $1}')/"