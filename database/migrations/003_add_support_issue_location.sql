-- Run once on an existing SebaSathi database.
-- Stores the affected service/device label, not a person's physical address.
ALTER TABLE demo_submissions
    ADD COLUMN issue_location VARCHAR(160) NOT NULL DEFAULT '' AFTER input_summary;
