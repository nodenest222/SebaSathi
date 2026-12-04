# SebaSathi — Current Project Notes

## Customer support flow

- Requests route to Account & Login Support, Learning Progress & Course Support, or Website & Technical Support.
- Customers can submit multiple requests. Each request has its own ID, priority, status, and latest customer-visible update.
- The dashboard shows all of the customer's requests. Customers can reopen a resolved request if the issue remains.
- Admins see department, support area, priority, reviewer, problem details, and can update the request status and customer-visible note.
- A request is visible only to its owner; admin changes keep the existing CSRF and role checks.
- The quick assistant routes common account, progress, technical, and tracking questions.
- Course progress stays in the browser. Customers can reset one completed lesson at a time while keeping other lessons complete.

## Account recovery and login

- Two failed login attempts for the same email and IP trigger a three-minute block.
- Password recovery uses single-use, time-limited tokens. When outgoing email is disabled or unconfigured, the form says so and no unusable token is stored.
- Database password values are read from server environment variables; they are not stored in the repository.

## Database and deployment

- The app uses PHP 8+ with MySQL/MariaDB. Local XAMPP defaults remain supported.
- For a new database, create/select the managed database and import `database/schema.sql`. For an existing database, apply only missing migrations, in filename order.
- The app accepts an explicit database environment configuration or a managed MySQL `DATABASE_URL`. Keep production database credentials and mail settings in the hosting provider's private environment configuration.
- The repository is configured for a GitHub-connected EthioDeploy build; confirm the linked project, deployed revision, and managed database setup in its dashboard before claiming the live site runs the latest code.

## Sample contact details

Phone, email, and office contact details are not configured for this demo. Contact requests are saved in the local support queue; they are not emailed. Add verified company details before public use.
