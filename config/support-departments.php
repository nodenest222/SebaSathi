<?php
declare(strict_types=1);

return [
    'cybersecurity' => [
        'name' => 'Cybersecurity & Incident Support',
        'summary' => 'Help with phishing, suspicious logins, malware warnings, and safer websites.',
        'areas' => [
            'email_procedure' => ['curriculum_topic' => 'Email Working Procedure', 'service' => 'Phishing or suspicious email', 'description' => 'Report an impersonation attempt, unsafe attachment, or message asking for a password or payment.'],
            'session_handling' => ['curriculum_topic' => 'Session Handling', 'service' => 'Account lockout or suspicious login', 'description' => 'Get guidance after an unexpected sign-in, repeated logout, or account-access problem.'],
            'sql_xss' => ['curriculum_topic' => 'SQL Injection and XSS', 'service' => 'Suspicious website or unsafe form', 'description' => 'Report a suspicious page or ask about safe form handling on a site you own or are authorized to discuss.'],
            'malware_alert' => ['curriculum_topic' => null, 'service' => 'Malware warning or infected-device concern', 'description' => 'Get safe next-step guidance for unexpected security warnings or suspected malware.'],
            'account_compromise' => ['curriculum_topic' => null, 'service' => 'Possible account compromise', 'description' => 'Report changes you did not make, missing recovery access, or suspected misuse of an account.'],
        ],
    ],
    'domain_network' => [
        'name' => 'Domain & Network Support',
        'summary' => 'Resolve Wi-Fi, routing, DNS, domain, and secure-connection problems.',
        'areas' => [
            'proxy_server' => ['curriculum_topic' => 'Proxy Server', 'service' => 'Proxy or routed-connection problem', 'description' => 'Get help with authorized proxy settings, blocked routing, or connection-path issues.'],
            'ajax_jquery' => ['curriculum_topic' => 'AJAX and jQuery AJAX', 'service' => 'Connection drops or live status not updating', 'description' => 'Report a service connection that drops or a page that does not refresh its latest status.'],
            'get_post' => ['curriculum_topic' => 'GET vs POST', 'service' => 'Website request or upload fails', 'description' => 'Get help when a website request, support form, or authorized file upload does not complete.'],
            'dns_http' => ['curriculum_topic' => 'DNS and HTTP/HTTPS', 'service' => 'Domain, DNS, or HTTPS warning', 'description' => 'Report a domain that will not resolve, a site that will not open, or a browser certificate warning.'],
            'wifi_router' => ['curriculum_topic' => null, 'service' => 'Wi-Fi or router connectivity issue', 'description' => 'Get guidance for unreliable Wi-Fi, router access, or a home/office connection problem.'],
            'network_outage' => ['curriculum_topic' => null, 'service' => 'Intermittent network or service outage', 'description' => 'Describe when a network or online service becomes unavailable or unusually slow.'],
        ],
    ],
    'firewall_web' => [
        'name' => 'Firewall & Web Application Support',
        'summary' => 'Help with firewall blocks, website errors, forms, configuration, and app data.',
        'areas' => [
            'web_development' => ['curriculum_topic' => 'Web Development Process', 'service' => 'Website outage or authorized update', 'description' => 'Report a site outage or plan a change to a website you own or are authorized to manage.'],
            'firewall_architecture' => ['curriculum_topic' => 'Firewall Architecture', 'service' => 'Firewall blocks a legitimate service', 'description' => 'Describe an authorized website or application blocked by a network access rule.'],
            'constructor_destructor' => ['curriculum_topic' => 'Constructor and Destructor', 'service' => 'Website error, crash, or slow response', 'description' => 'Get help describing an application that stops, fails to load, or responds slowly.'],
            'class_object' => ['curriculum_topic' => 'Class and Object Programs', 'service' => 'Application feature or data display issue', 'description' => 'Report a feature that shows missing or incorrect information in your application.'],
            'static_methods' => ['curriculum_topic' => 'Static Methods and Variables', 'service' => 'Website configuration problem', 'description' => 'Get help with a shared setting or configuration issue on an authorized website.'],
            'json_xml' => ['curriculum_topic' => 'JSON and XML', 'service' => 'API integration or data exchange error', 'description' => 'Report data that fails to move between your website and an authorized service.'],
            'php_form' => ['curriculum_topic' => 'HTML Form with PHP Processing', 'service' => 'Contact or service form fails', 'description' => 'Get help when a website form rejects valid details or does not submit.'],
            'php_oop' => ['curriculum_topic' => 'PHP OOP Concepts', 'service' => 'PHP website or backend error', 'description' => 'Describe a server-side website error for review by the application support team.'],
        ],
    ],
];
