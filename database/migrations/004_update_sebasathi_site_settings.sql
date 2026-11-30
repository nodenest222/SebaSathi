-- Update only the original seeded demo values; retain any later admin customizations.
UPDATE threat_records
SET explanation = REPLACE(explanation, 'SENTRIX learning demo', 'SebaSathi support demo')
WHERE sample_ip IN ('203.0.113.10', '198.51.100.23', '192.0.2.55')
  AND explanation LIKE '%SENTRIX learning demo%';

UPDATE app_settings SET setting_value = 'সেবাসাথী'
WHERE setting_key = 'site_name' AND setting_value = 'SENTRIX';

UPDATE app_settings SET setting_value = 'Support and cybersecurity guidance for customers in Bangladesh.'
WHERE setting_key = 'welcome_message'
  AND setting_value = 'Learn cybersecurity through safe, syllabus-based demonstrations.';

UPDATE app_settings SET setting_value = 'support@sebasathi.example'
WHERE setting_key = 'support_email' AND setting_value = 'support@sentrix.local';
