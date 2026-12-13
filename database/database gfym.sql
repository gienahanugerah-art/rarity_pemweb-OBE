ALTER TABLE bookings
  ADD COLUMN reminder_sent TINYINT(1) NOT NULL DEFAULT 0 AFTER catatan,
  ADD COLUMN reminder_sent_at TIMESTAMP NULL DEFAULT NULL AFTER reminder_sent;