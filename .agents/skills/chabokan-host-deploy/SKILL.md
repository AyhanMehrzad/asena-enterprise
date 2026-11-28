---
name: chabokan-host-deploy
description: >-
  Non-destructive runbook for deploying, configuring DNS/SSL, initializing MySQL,
  and verifying outbound IP whitelists for ASENA Enterprise on Chabokan Cloud Hosting
  (with ParsPack and Cloudflare). Use when installing or troubleshooting ASENA on a
  PaaS/cloud host.
---

# Chabokan & Cloud Host Deployment Runbook

> **Non-Destructive Rule:** Never delete or remove existing archives, backups, or files on the host unless explicitly requested by the user.

## 1. Container Paths & Git Sync
- Chabokan File Manager's `Root / app` corresponds to `/var/www/html` inside the container.
- Pull updates safely without deleting untracked backups/archives:
  `cd /var/www/html && git status -s && git pull origin master`

## 2. Environment & Database Initialization
1. Inspect injected PaaS variables (`env | grep -E 'DB_|PHP'`).
2. Update `/var/www/html/.env` (preserving existing gateway/SMS/AI keys) with `DB_HOST`, `DB_PORT` (e.g. `33479`), `DB_NAME`, `DB_USER`, `DB_PASS`, and `BASE_URL="https://asena.company/"`.
3. Verify connectivity and table count via PHP PDO (`mysql:host=...;port=...;dbname=...`).
4. If the target database has `0` tables, import `asena_enterprise_host_ready.sql` (using `mysql` CLI if available, or PHP `mysqli::multi_query` fallback), then trigger self-healing migrations and check health:
   - `php -r '$_SERVER["HTTP_HOST"]="asena.company"; require "/var/www/html/includes/db.php"; echo count($pdo->query("SHOW TABLES")->fetchAll()) . "\n";'`
   - `php /var/www/html/bin/asena status`
   - `php /var/www/html/bin/asena system:health`

## 3. Domain, DNS & SSL Wiring (ParsPack + Cloudflare + Chabokan)
1. **ParsPack**: Confirm nameservers point to Cloudflare (`buck.ns.cloudflare.com`, `sonia.ns.cloudflare.com`), or directly to `ns1.chabokan.net` / `ns2.chabokan.net` if bypassing Cloudflare.
2. **Cloudflare DNS**: Point `@` (`asena.company`) and `www` via **`CNAME`** to `rostam-gate.chabokan.net` (NOT an `A` record to the container outbound IP).
3. Keep `DNS only` (grey cloud) briefly until Chabokan marks the domain active and provisions origin SSL; then enable Cloudflare Proxy (orange cloud) with **SSL/TLS mode = `Full`** (never `Flexible`) and preserve `MX`/`SPF`/`DKIM`/`DMARC` records.

## 4. Outbound IP Whitelist & Webservice Verification
1. Check live outbound IP from inside the container: `curl -s https://api.ipify.org`
2. Verify/whitelist that IP in every IP-gated service panel used in `.env`:
   - **MelliPayamak** (`login.melipayamak.com/?module=ApiSetting` & `console.melipayamak.com` if used)
   - **Zibal** (`panel.zibal.ir` — prevents Error `115 Invalid IP`)
   - **ZarinPal** & **Postex** (`api.postex.ir`)
3. Run live non-destructive gateway diagnostics inside `/var/www/html` (`SmsService::getCredit()`, `PostexShippingService::getAccountInfo()`, and `curl` against `https://asena.company/` and `/var/www/html/error_log`).
