-- SebaSathi Web Programming project database.
-- The sentrix_db identifier is retained for existing XAMPP installations and data.
-- Import this file into XAMPP/phpMyAdmin. All security sample data is synthetic.
CREATE DATABASE IF NOT EXISTS sentrix_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sentrix_db;

CREATE TABLE IF NOT EXISTS login_attempts (
  attempt_key CHAR(64) NOT NULL,
  attempt_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  window_started_at DATETIME NOT NULL,
  blocked_until DATETIME NULL,
  PRIMARY KEY (attempt_key),
  KEY idx_login_blocked_until (blocked_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  user_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  account_status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id), UNIQUE KEY uq_users_email (email),
  KEY idx_users_role_status (role,account_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
  reset_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (reset_id),
  UNIQUE KEY uq_password_reset_token_hash (token_hash),
  KEY idx_password_reset_user_created (user_id,created_at),
  CONSTRAINT fk_password_reset_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_logs (
  activity_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  action_type VARCHAR(60) NOT NULL,
  description VARCHAR(500) NOT NULL,
  entity_type VARCHAR(60) NULL,
  entity_id BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (activity_id), KEY idx_activity_user_time (user_id,created_at),
  KEY idx_activity_type_time (action_type,created_at),
  CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS threat_records (
  threat_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sample_ip VARCHAR(45) NOT NULL,
  risk_level ENUM('low','medium','high') NOT NULL,
  category VARCHAR(80) NOT NULL,
  explanation VARCHAR(500) NOT NULL,
  is_sample TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (threat_id), UNIQUE KEY uq_threat_sample_ip (sample_ip),
  KEY idx_threat_level (risk_level),
  CONSTRAINT fk_threat_creator FOREIGN KEY (created_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS firewall_rules (
  rule_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  rule_name VARCHAR(120) NOT NULL,
  direction ENUM('inbound','outbound') NOT NULL DEFAULT 'inbound',
  protocol ENUM('TCP','UDP','ICMP','ANY') NOT NULL DEFAULT 'TCP',
  port_number SMALLINT UNSIGNED NULL,
  decision ENUM('allow','block') NOT NULL,
  explanation VARCHAR(500) NOT NULL,
  is_enabled TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (rule_id), UNIQUE KEY uq_firewall_rule_name (rule_name),
  KEY idx_firewall_port_decision (port_number,decision,is_enabled),
  CONSTRAINT fk_firewall_creator FOREIGN KEY (created_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS security_alerts (
  alert_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  source_activity_id BIGINT UNSIGNED NULL,
  title VARCHAR(150) NOT NULL,
  message VARCHAR(500) NOT NULL,
  severity ENUM('info','warning','high') NOT NULL DEFAULT 'info',
  read_at TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (alert_id), KEY idx_alert_user_read_time (user_id,read_at,created_at),
  CONSTRAINT fk_alert_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_alert_activity FOREIGN KEY (source_activity_id) REFERENCES activity_logs(activity_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS demo_submissions (
  submission_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  module_key ENUM('threat_lookup','firewall_demo','proxy_demo','email_procedure','json_xml','sql_xss_lab','incident_report') NOT NULL,
  input_summary VARCHAR(500) NOT NULL,
  issue_location VARCHAR(160) NOT NULL DEFAULT '',
  result_summary VARCHAR(700) NOT NULL,
  review_status ENUM('new','reviewed','closed') NOT NULL DEFAULT 'new',
  reviewed_by BIGINT UNSIGNED NULL,
  reviewed_at TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (submission_id), KEY idx_submission_status_time (review_status,created_at),
  KEY idx_submission_user_time (user_id,created_at),
  CONSTRAINT fk_submission_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_submission_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS email_notifications (
  notification_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  recipient_email VARCHAR(190) NOT NULL,
  subject VARCHAR(160) NOT NULL,
  message_body VARCHAR(700) NOT NULL,
  delivery_status ENUM('queued_local','sent','failed') NOT NULL DEFAULT 'queued_local',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (notification_id), KEY idx_email_user_time (user_id,created_at),
  CONSTRAINT fk_email_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reports (
  report_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(160) NOT NULL,
  report_type ENUM('threat_demo','firewall_demo','activity_summary') NOT NULL,
  summary TEXT NOT NULL,
  report_status ENUM('draft','ready') NOT NULL DEFAULT 'ready',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (report_id), KEY idx_reports_user_created (user_id,created_at),
  CONSTRAINT fk_report_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
  message_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  sender_name VARCHAR(120) NOT NULL,
  sender_email VARCHAR(190) NOT NULL,
  department_key VARCHAR(80) NOT NULL DEFAULT 'account_login',
  subject VARCHAR(160) NOT NULL,
  message_body TEXT NOT NULL,
  message_status ENUM('new','reviewed','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  reviewed_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (message_id), KEY idx_contact_status_time (message_status,created_at),
  CONSTRAINT fk_contact_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS app_settings (
  setting_key VARCHAR(80) NOT NULL,
  setting_value VARCHAR(500) NOT NULL,
  updated_by BIGINT UNSIGNED NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key),
  CONSTRAINT fk_setting_user FOREIGN KEY (updated_by) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO threat_records (sample_ip,risk_level,category,explanation,is_sample) VALUES
 ('203.0.113.10','low','Documentation example','Synthetic low-risk documentation address for the SebaSathi support demo.',1),
 ('198.51.100.23','medium','Documentation example','Synthetic medium-risk documentation address for the SebaSathi support demo.',1),
 ('192.0.2.55','high','Documentation example','Synthetic high-risk documentation address for the SebaSathi support demo.',1)
ON DUPLICATE KEY UPDATE risk_level=VALUES(risk_level),category=VALUES(category),explanation=VALUES(explanation),is_sample=1;

INSERT INTO firewall_rules (rule_name,direction,protocol,port_number,decision,explanation,is_enabled) VALUES
 ('Allow demo web traffic','inbound','TCP',80,'allow','Sample rule showing how a web-service port can be allowed in a rule-based demonstration.',1),
 ('Allow demo secure web traffic','inbound','TCP',443,'allow','Sample rule for secure web traffic in this educational simulation.',1),
 ('Block demo remote shell port','inbound','TCP',23,'block','Sample rule showing a blocked legacy remote-shell port. No real firewall is changed.',1),
 ('Block unlisted demo port','inbound','ANY',NULL,'block','Fallback demonstration rule for ports without a specific allow rule.',1)
ON DUPLICATE KEY UPDATE decision=VALUES(decision),explanation=VALUES(explanation),is_enabled=1;

INSERT INTO app_settings (setting_key,setting_value) VALUES
 ('site_name','সেবাসাথী'),
 ('welcome_message','Support and cybersecurity guidance for customers in Bangladesh.'),
 ('support_email','support@sebasathi.example')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
