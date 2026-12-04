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

1. Install XAMPP with PHP 8+ and MySQL/MariaDB.
2. Copy the `project 01` folder into `C:\xampp\htdocs\project 01`.
3. Start Apache and MySQL, create/select the local `sentrix_db` database in phpMyAdmin, then import `database/schema.sql`.
4. If your MySQL settings differ from XAMPP defaults, set `SEBASATHI_DB_HOST`, `SEBASATHI_DB_NAME`, `SEBASATHI_DB_USER`, and `SEBASATHI_DB_PASS` in the server environment.
5. Open `http://localhost/project%2001/`, choose **Create an account**, and register your own account.

To grant administrator access locally, run this from the project folder:

```powershell
C:\xampp\php\php.exe tools\promote-admin.php your-email@example.com
```

Sign out and back in after changing a user's role. VS Code Live Server serves static files only; use Apache or another PHP-capable web server for this project.

Password recovery can use the Resend Email API by setting `SEBASATHI_RESEND_API_KEY` and a verified-domain sender in `SEBASATHI_RESET_FROM`. Keep both values in the host's private environment settings, never in GitHub. If no Resend key is set, the app falls back to PHP `mail()`, which still requires a working server mail transport. Reset tokens are single-use and expire after 60 minutes. Email delivery is unavailable until one of these transports is configured.

## Hosting setup

For the free GitHub-connected deployment, EthioDeploy supports PHP and managed MySQL. On a **new empty MySQL database**, set the host migration folder to `database/migrations` and run the pending SQL files in path order; `000_initial_schema.sql` creates the baseline tables and the later files apply the follow-up changes. For local XAMPP, create/select `sentrix_db` and import `database/schema.sql`. The EthioDeploy PHP service uses `public/` as its web root; public route wrappers expose authentication, dashboard, admin, and learning handlers without placing application internals in that web root, and deployable styles/scripts are mirrored under `public/assets/`. The app reads the hosted `DATABASE_URL`; database passwords stay in the host's private environment settings and must never be committed. The free tier sleeps after 30 minutes without traffic and provides a free subdomain rather than a custom domain, so this setup suits a demo. For password-reset emails, configure a verified sender and the `SEBASATHI_RESEND_API_KEY` in EthioDeploy's private environment; do not commit credentials. The app supports PHP `mail()` only when the host provides a working mail transport.

## Data and service notes

- Support requests are stored in the local database. Contact forms do not send email.
- The hotline and office address are sample company details.
- The security bulletin is a manually reviewed snapshot with links to official advisories, not a live threat feed.
- Never enter passwords, one-time codes, private keys, or precise home addresses in a request.

The XAMPP setup is for local development and classroom demonstration. Do not expose phpMyAdmin or the local database to the public internet.
