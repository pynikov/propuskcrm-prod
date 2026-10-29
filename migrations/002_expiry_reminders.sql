CREATE TABLE IF NOT EXISTS pass_expiry_reminders (
  pass_id INT NOT NULL,
  user_id INT NOT NULL,
  expiry_date DATE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (pass_id,user_id,expiry_date),
  CONSTRAINT expiry_reminder_pass_fk FOREIGN KEY (pass_id) REFERENCES passes(id) ON DELETE CASCADE,
  CONSTRAINT expiry_reminder_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
