# SebaSathi — Customer Support & Digital Safety

SebaSathi is a Bangladesh-focused customer-support website built as a Web Programming coursework project. It demonstrates account/session handling, support workflows, and safe cybersecurity examples through a practical service platform.

## What is included

- Public home, company, digital-safety, and contact pages.
- Three focused support departments: Account & Login, Learning Progress & Course, and Website & Technical Support.
- Customer dashboard with separate request tracking, progress updates, and request reopening when an issue remains unresolved.
- Admin tools for reviewing routed requests and adding customer-visible progress notes.
- Synthetic firewall, proxy, threat-lookup, and data-format examples. These do not control real systems or scan external targets.
- MySQL schema, migrations, CSS/JavaScript assets, and project documentation.

The 15 required Web Programming topics are mapped to project workflows in `docs/phase1_wireframe_and_database_design.md`.

## Current support behavior

- Login is temporarily blocked for 3 minutes after two failed attempts for the same email and IP combination.
- Customers can submit each problem as a separate request, then track every request, status, and latest team update from the dashboard.
- The free course saves progress in the current browser. **Manage progress** lets a customer reset one completed lesson while keeping other completed lessons.
- A customer can reopen a resolved support request if the problem is still happening.

## Run locally with XAMPP

1. Install XAMPP with PHP 8.2+ and the `mbstring`, `PDO`, `pdo_mysql`, and `openssl` extensions.
2. Use the single folder listed in [docs/PROJECT_LINKS.md](docs/PROJECT_LINKS.md) as both your VS Code workspace and XAMPP project.
3. Start Apache and MySQL, create/select the local `sentrix_db` database in phpMyAdmin, then import `database/schema.sql`.
4. If your MySQL settings differ from XAMPP defaults, set `SEBASATHI_DB_HOST`, `SEBASATHI_DB_NAME`, `SEBASATHI_DB_USER`, and `SEBASATHI_DB_PASS` in the server environment.
5. Open the local XAMPP app URL in [docs/PROJECT_LINKS.md](docs/PROJECT_LINKS.md), choose **Create an account**, and register your own account.

To grant administrator access locally, run this from the project folder:

```powershell
C:\xampp\php\php.exe tools\promote-admin.php your-email@example.com
```

Sign out and back in after changing a user's role. VS Code Live Server serves static files only; use Apache or another PHP-capable web server for this project.

Password-reset email is disabled by default. When it is disabled or missing configuration, the recovery form says so and no unusable reset token is stored. To enable delivery, set `SEBASATHI_MAIL_ENABLED=true`, a verified-domain sender in `SEBASATHI_RESET_FROM`, and `SEBASATHI_RESEND_API_KEY` in the host's private environment settings. Keep all three values there, never in GitHub. The app sends through Resend only; it never falls back to an unverified PHP `mail()` sender. Reset tokens are single-use and expire after 60 minutes.

## Hosting and deployment readiness

This repository contains PHP route wrappers under `public/`, a GitHub Actions workflow for PHP syntax and mirrored-asset checks, and support for MySQL credentials supplied at runtime. The workflow validates code; EthioDeploy performs production deployments from the repository's `main` branch. Use [docs/PROJECT_LINKS.md](docs/PROJECT_LINKS.md) for the single project folder, GitHub repository, XAMPP app, live site, and dashboard URLs. Confirm the deployed revision and successful status in the dashboard before sharing the site. The EthioDeploy PHP service uses `public/` as its web root (or an equivalent document-root setup), and deployable assets are mirrored under `public/assets/`. For a new empty hosted MySQL database, apply `database/migrations` in filename order; set `DATABASE_URL` or `SEBASATHI_DB_*` variables only in the host's private environment settings. Never commit local or hosted database passwords. Password-reset email remains disabled until a verified sender and mail-provider key are set in the host's private environment. For local XAMPP, create/select `sentrix_db` and import `database/schema.sql`.

## Data and service notes

- Support requests are stored in the local database. Contact forms do not send email.
- Phone, email, and office contact details are not configured for this demo; contact messages are saved locally and are not emailed.
- The security bulletin is a manually reviewed snapshot with links to official advisories, not a live threat feed.
- Never enter passwords, one-time codes, private keys, or precise home addresses in a request.

The XAMPP setup is for local development and classroom demonstration. Do not expose phpMyAdmin or the local database to the public internet.
