ALTER TABLE focus_sessions ADD COLUMN paused_at TEXT NULL;
ALTER TABLE focus_sessions ADD COLUMN paused_total_seconds INTEGER NOT NULL DEFAULT 0;
