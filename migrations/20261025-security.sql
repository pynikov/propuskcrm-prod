-- Idempotent shared login budgets. Apply before deploying the matching PHP source.
-- Existing users/passwords and business records are not modified.
CREATE TABLE IF NOT EXISTS auth_login_throttle (
    bucket_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    window_started BIGINT UNSIGNED NOT NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    blocked_until BIGINT UNSIGNED NOT NULL DEFAULT 0,
    updated_at BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (bucket_key),
    KEY auth_login_throttle_updated_at (updated_at)
) ENGINE=InnoDB;
