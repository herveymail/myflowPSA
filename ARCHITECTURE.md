# MyFlow PSA — Architecture

Perfex-style PSA for MSPs, rebuilt on the LAMP stack so it's cheap to host and easy to hire for.

## Stack
| Layer | Choice |
|-------|--------|
| Language | PHP 8.3 (Apache, mod_rewrite) |
| Database | MySQL 8 (PDO) |
| Structure | No framework — front controller (`public/index.php`), PDO data layer, plain PHP views |
| Auth | Staff login, bcrypt (`password_hash`), sessions |
| TLS/proxy | Caddy (automatic HTTPS) |
| Deploy | Docker Compose on a VPS; updates via `git pull` |
| Email | Google Workspace (Gmail API) for helpdesk in/out + invoice delivery |
| Payments | Stripe / ACH payment links on invoices |

## Layout
```
myflow-psa/
├── install.sh              one-line VPS installer
├── docker-compose.yml      mysql + php-apache + caddy
├── Caddyfile               auto-HTTPS
├── .env.example
├── scripts/update.sh
├── db/
│   ├── schema.sql          24 tables — all modules
│   └── seed.sql            demo data
└── app/
    ├── Dockerfile          php:8.3-apache
    ├── public/index.php    router / front controller
    ├── public/assets/app.css
    └── src/
        ├── Database.php     PDO helpers
        ├── Auth.php         session auth
        ├── bootstrap.php    auto-creates first admin from env
        ├── helpers.php      view(), money(), badge()
        ├── Controllers/     Dashboard, Clients, Leads, Tickets, Invoices, Auth
        └── Views/           layout + one file per screen
```

## Data model (schema.sql)
Staff/roles · customers/contacts · leads (+statuses) · proposals · estimates ·
invoices/items/payments · expenses · projects/tasks · contracts · tickets/replies ·
SLA policies · canned responses · time entries · assets · KB · settings.

## Google Workspace plan
Helpdesk mailbox (helpdesk@) via a service account with domain-wide delegation
(`gmail.readonly` + `gmail.send` + `gmail.modify`). A cron poller turns inbound mail
into tickets (threaded by `References`); staff replies and invoices go out through the
Gmail API as the helpdesk/billing addresses. Configured in Settings once built.

## Deploy & update
`install.sh`: installs Docker, clones from GitHub to `/opt/myflow-psa`, writes `.env`
(prompts for domain + admin), `docker compose up -d`. MySQL loads `schema.sql` + `seed.sql`
on first boot; the app auto-creates the admin from env. Updates: `scripts/update.sh`
(`git pull` + rebuild). For schema changes post-launch, add numbered migration files.

## Roadmap
1. This drop: schema, deploy kit, app skeleton (dashboard, leads, clients, helpdesk, invoices).
2. Create/edit forms + validation across modules.
3. Invoice builder + Stripe + recurring generation.
4. Proposals/estimates → convert to invoice; projects/tasks; expenses.
5. Google Workspace email piping (inbound tickets + outbound).
6. Customer portal + knowledge base + roles/permissions UI.
