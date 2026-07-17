# MyFlow PSA

A self-hosted, Perfex-style CRM + Billing + Helpdesk for MSPs. PHP 8 + MySQL,
runs on any VPS with Docker, updates from GitHub, and uses Google Workspace for
helpdesk email and invoice delivery.

## Modules (this foundation drop)
- **Dashboard** — open tickets, pipeline, unpaid, MRR, live ticket queue.
- **Leads** — pipeline grouped by status (Perfex-style).
- **Clients** — accounts + Client-360 record (contacts, assets, contracts, tickets, invoices in one place).
- **Helpdesk** — ticket list + conversation view with staff replies (Gmail wiring stubbed).
- **Invoices** — list + invoice detail with line items and totals.
- Full **MySQL schema** also covers proposals, estimates, payments, expenses,
  projects, tasks, contracts, SLA policies, canned responses, time entries, assets, and KB —
  ready to build UIs onto next.

## Install (fresh Ubuntu 22.04 VPS)
```bash
curl -fsSL https://raw.githubusercontent.com/YOUR_ORG/myflow-psa/main/install.sh | sudo bash
```
Point your domain's DNS A record at the VPS first — Caddy provisions HTTPS automatically.
The installer prompts for domain + admin login and brings up MySQL, the PHP app, and Caddy.

## Update
```bash
sudo /opt/myflow-psa/scripts/update.sh
```

## Local run
```bash
cp .env.example .env   # fill DOMAIN=localhost, admin creds, a DB_PASSWORD
docker compose up --build
# open http://localhost
```

## Stack
PHP 8.3 (Apache) · MySQL 8 · Caddy (auto-HTTPS) · Docker Compose.
No framework — a small PDO + front-controller core so it stays easy to read and extend.

## Next modules
Proposals/estimates UI → invoice builder + Stripe → projects/tasks → KB → customer
portal → Google Workspace email piping (inbound tickets + outbound replies/invoices).

See `ARCHITECTURE.md`.
