USE job_portal;
CREATE TABLE IF NOT EXISTS resumes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 title VARCHAR(150) NOT NULL,
 information TEXT NOT NULL,
 file_path VARCHAR(255) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_resume_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Add saved-job notes and priority when they are not already present.
SET @has_notes = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='saved_jobs' AND COLUMN_NAME='notes');
SET @sql_notes = IF(@has_notes=0, 'ALTER TABLE saved_jobs ADD COLUMN notes TEXT NULL', 'SELECT 1');
PREPARE stmt_notes FROM @sql_notes; EXECUTE stmt_notes; DEALLOCATE PREPARE stmt_notes;
SET @has_priority = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='saved_jobs' AND COLUMN_NAME='priority');
SET @sql_priority = IF(@has_priority=0, "ALTER TABLE saved_jobs ADD COLUMN priority ENUM('Low','Medium','High') NOT NULL DEFAULT 'Medium'", 'SELECT 1');
PREPARE stmt_priority FROM @sql_priority; EXECUTE stmt_priority; DEALLOCATE PREPARE stmt_priority;

-- Add decision date to hiring records when upgrading an existing database.
SET @has_decision_date = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='hiring_decisions' AND COLUMN_NAME='decision_date');
SET @sql_decision_date = IF(@has_decision_date=0, 'ALTER TABLE hiring_decisions ADD COLUMN decision_date DATE NULL AFTER offer_status', 'SELECT 1');
PREPARE stmt_decision_date FROM @sql_decision_date; EXECUTE stmt_decision_date; DEALLOCATE PREPARE stmt_decision_date;

-- Add applicant review status fields when upgrading an existing database.
SET @has_review_status = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='applicant_reviews' AND COLUMN_NAME='review_status');
SET @sql_review_status = IF(@has_review_status=0, "ALTER TABLE applicant_reviews ADD COLUMN review_status VARCHAR(40) DEFAULT 'Pending'", 'SELECT 1');
PREPARE stmt_review_status FROM @sql_review_status; EXECUTE stmt_review_status; DEALLOCATE PREPARE stmt_review_status;
SET @has_shortlist_status = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='applicant_reviews' AND COLUMN_NAME='shortlist_status');
SET @sql_shortlist_status = IF(@has_shortlist_status=0, "ALTER TABLE applicant_reviews ADD COLUMN shortlist_status VARCHAR(40) DEFAULT 'Pending'", 'SELECT 1');
PREPARE stmt_shortlist_status FROM @sql_shortlist_status; EXECUTE stmt_shortlist_status; DEALLOCATE PREPARE stmt_shortlist_status;
