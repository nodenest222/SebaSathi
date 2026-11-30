-- Run once on an existing local project database to enable support incident tickets.
ALTER TABLE demo_submissions
  MODIFY module_key ENUM(
    'threat_lookup',
    'firewall_demo',
    'proxy_demo',
    'email_procedure',
    'json_xml',
    'sql_xss_lab',
    'incident_report'
  ) NOT NULL;
