USE mahira_jaya;

ALTER TABLE users
 ADD COLUMN email VARCHAR(190) NULL UNIQUE AFTER username;

CREATE TABLE password_reset_tokens (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 account_type ENUM('buyer','staff') NOT NULL,
 account_id BIGINT UNSIGNED NOT NULL,
 email VARCHAR(190) NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expires_at DATETIME NOT NULL,
 used_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_password_reset_account(account_type,account_id,used_at),
 INDEX idx_password_reset_expiry(expires_at)
) ENGINE=InnoDB;

CREATE TABLE password_reset_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 ip_address VARCHAR(45) NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_password_reset_request_ip(ip_address,created_at)
) ENGINE=InnoDB;
