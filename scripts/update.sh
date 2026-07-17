#!/usr/bin/env bash
set -euo pipefail
DIR="/opt/myflow-psa"; cd "$DIR"
echo "==> Pulling latest from GitHub"; git pull
echo "==> Rebuilding"; docker compose up -d --build
echo "✅ Updated to $(git rev-parse --short HEAD)"
echo "Note: schema.sql runs only on a fresh DB. For live schema changes, add migration files."
