# SebaSathi — Final Consistency and Verification Notes

## Current project behavior

- The home page uses a custom green/red cybersecurity shield and network illustration.
- Company, Digital Safety, Contact, support-request, customer-dashboard, and admin pages use SebaSathi language and support-company framing.
- The Digital Safety page gives the public practical prevention advice; it is not presented as a course or learning lab.
- Each service request records the affected device/account/site/network label separately from the problem description.
- Customer tickets show three status stages: request received, team reviewing, and resolved. Admins can add a customer-visible update note.
- A ticket can only be viewed by its owner; admin updates still require the existing CSRF and role checks.
- The security bulletin is a dated snapshot and links to official vendor notices.

## Local setup notes

- The project is designed for XAMPP with Apache, PHP, and MariaDB/MySQL.
- Existing local database name `sentrix_db` is retained so local accounts and demo records stay available.
- `database/migrations/003_add_support_issue_location.sql` adds the affected-area field to existing installations.
- `database/migrations/004_update_sebasathi_site_settings.sql` updates only the original seeded sample values and leaves customized settings alone.

## Sample contact details

The hotline and office address are sample details. `support@sebasathi.example` is a placeholder and does not send email. Replace these with verified company details before public use.
