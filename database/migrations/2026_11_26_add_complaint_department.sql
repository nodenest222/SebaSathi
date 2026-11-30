-- Add the selected support department to complaint/contact records.
-- Existing records are assigned to the default Cybersecurity & Incident Support department.
ALTER TABLE contact_messages
    ADD COLUMN department_key VARCHAR(80) NOT NULL DEFAULT 'cybersecurity' AFTER sender_email;
