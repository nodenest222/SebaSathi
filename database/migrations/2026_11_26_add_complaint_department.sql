-- Add the selected support department only when it is not already present.
-- Fresh hosted schemas include this column; older databases need it added.
SET @sebasathi_department_key_sql = IF(
    EXISTS (
        SELECT 1
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = 'contact_messages'
          AND column_name = 'department_key'
    ),
    'SELECT 1',
    CONCAT(
        'ALTER TABLE contact_messages ADD COLUMN department_key VARCHAR(80) NOT NULL DEFAULT ',
        CHAR(39), 'account_login', CHAR(39),
        ' AFTER sender_email'
    )
);
PREPARE sebasathi_department_key_stmt FROM @sebasathi_department_key_sql;
EXECUTE sebasathi_department_key_stmt;
DEALLOCATE PREPARE sebasathi_department_key_stmt;
