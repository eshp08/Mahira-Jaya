USE mahira_jaya;

ALTER TABLE users
 ADD COLUMN profile_photo_url VARCHAR(1000) NULL AFTER email;

ALTER TABLE buyer_accounts
 ADD COLUMN profile_photo_url VARCHAR(1000) NULL AFTER email;
