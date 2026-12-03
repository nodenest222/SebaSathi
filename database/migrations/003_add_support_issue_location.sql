-- Add issue_location only when it is not already present.
-- Fresh hosted schemas include this column; older databases need it added.
SET @sebasathi_issue_location_sql = IF(
    EXISTS (
        SELECT 1
        FROM information_schema.columns
        WHERE table_schema = DATABASE()
          AND table_name = 'demo_submissions'
          AND column_name = 'issue_location'
    ),
    'SELECT 1',
    CONCAT(
        'ALTER TABLE demo_submissions ADD COLUMN issue_location VARCHAR(160) NOT NULL DEFAULT ',
        CHAR(39), CHAR(39),
        ' AFTER input_summary'
    )
);
PREPARE sebasathi_issue_location_stmt FROM @sebasathi_issue_location_sql;
EXECUTE sebasathi_issue_location_stmt;
DEALLOCATE PREPARE sebasathi_issue_location_stmt;
