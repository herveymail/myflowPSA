#!/usr/bin/env bash
# MyFlow PSA — one-line VPS installer (Ubuntu 22.04).
#   curl -fsSL https://raw.githubusercontent.com/YOUR_ORG/myflow-psa/main/install.sh | sudo bash
set -euo pipefail
REPO="${MYFLOW_REPO:-https://github.com/YOUR_ORG/myflow-psa.git}"
DIR="/opt/myflow-psa"

echo "==> MyFlow PSA installer"
[ "$(id -u)" -eq 0 ] || { echo "Run as root (sudo)."; exit 1; }

command -v docker >/dev/null 2>&1 || { echo "==> Installing Docker"; curl -fsSL https://get.docker.com | sh; }
command -v git >/dev/null 2>&1 || apt-get install -y git

if [ -d "$DIR/.git" ]; then git -C "$DIR" pull; else git clone "$REPO" "$DIR"; fi
cd "$DIR"

if [ ! -f .env ]; then
  read -rp "Domain (e.g. crm.weststarmsp.com): " DOMAIN
  read -rp "Admin email: " ADMIN_EMAIL
  read -rsp "Admin password: " ADMIN_PASSWORD; echo
  DB_PW="$(openssl rand -hex 16)"
  cp .env.example .env
  sed -i "s|__DOMAIN__|$DOMAIN|g" .env
  sed -i "s|__ADMIN_EMAIL__|$ADMIN_EMAIL|g" .env
  sed -i "s|__ADMIN_PASSWORD__|$ADMIN_PASSWORD|g" .env
  sed -i "s|__DB_PASSWORD__|$DB_PW|g" .env
  echo "==> Wrote .env"
fi

docker compose up -d --build
echo ""
echo "✅ MyFlow PSA is up. Visit https://$(grep '^DOMAIN' .env | cut -d= -f2)"
echo "   Sign in with the admin email/password you just set."
echo "   Update anytime:  sudo $DIR/scripts/update.sh"
