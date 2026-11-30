# SebaSathi — Website Structure and Web Programming Topic Map

## Website structure

SebaSathi is presented as one customer-support company website. Visitors can read everyday digital-safety guidance, choose a support department, submit a request, and track its review from their account. The course topics support these features behind the service experience instead of appearing as separate assignment pages.

| Public area | Purpose |
| --- | --- |
| Home | Introduce the company, support paths, and digital-safety identity. |
| Company | Explain the three support teams, their responsibilities, and selected safe work examples. |
| Digital Safety | Give the public practical advice about messages, accounts, devices, Wi-Fi, and websites. |
| Contact | Collect a complaint and route it to a department. |
| Support request | Collect the affected service/device, priority, and issue description. |
| Customer dashboard | Show the reported problem, where it happened, the current support stage, and the latest update. |
| Admin | Review requests, set status, and write a customer-visible progress note. |

## The 15 required topics in the project

| # | Web Programming topic | Project use |
| --- | --- | --- |
| 1 | Web Development Process | Planning the pages, implementing the service workflow, responsive styling, and local deployment. |
| 2 | Proxy Server | A synthetic connection-routing demonstration and network support guidance. |
| 3 | Email Working Procedure | Suspicious-message guidance and a local notification workflow example. |
| 4 | Firewall Architecture | Sample allow/block rules shown without changing a real firewall. |
| 5 | AJAX and jQuery AJAX | Updating dependent support-area choices and demonstrating asynchronous status responses. |
| 6 | GET vs POST | Query-based ticket lookup and POST-based support submissions. |
| 7 | Constructor and Destructor | PHP object lifecycle in service/database demonstrations. |
| 8 | Class and Object Programs | Class-based support models such as `ContactMessage` and `FirewallRule`. |
| 9 | Static Methods and Variables | Shared validation, escaping, and security utilities. |
| 10 | Session Handling | Login state, role checks, and session renewal. |
| 11 | JSON and XML | Structured data exchange examples and API responses. |
| 12 | HTML Form with PHP Processing | Contact and support-request forms with server-side validation. |
| 13 | PHP OOP Concepts | The application’s class-based backend organization. |
| 14 | DNS and HTTP/HTTPS | Domain lookup, secure-connection guidance, and network support. |
| 15 | SQL Injection and XSS | Prepared database statements, escaped output, and safe-input demonstrations. |

## Data model notes

- `users` stores customer/admin accounts.
- `demo_submissions` stores service requests, including the affected area, latest update, and review stage.
- `contact_messages` stores contact-form complaints and their department/status.
- `activity_logs`, `reports`, `security_alerts`, and synthetic security-demo tables support account and admin workflows.
- Sample IP addresses use documentation-only ranges; examples do not scan or modify external systems.

The local XAMPP database keeps the legacy internal name `sentrix_db` to preserve existing local accounts and saved examples. The customer-facing project name is SebaSathi.
