-- Set the department default for contact messages on existing installations.
-- Existing department keys remain readable through the legacy mapping in bootstrap.php.
ALTER TABLE contact_messages
    ALTER COLUMN department_key SET DEFAULT 'account_login';
