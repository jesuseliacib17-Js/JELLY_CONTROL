USE `jelly_control_db`;
ALTER TABLE `users` ADD COLUMN `vehicle_label_text` VARCHAR(50) NULL AFTER `vehicle_id`;
