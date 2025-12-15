USE `jelly_control_db`;
ALTER TABLE `incidents` ADD COLUMN `workshop_name_text` VARCHAR(120) NULL AFTER `workshop_id`;
ALTER TABLE `incidents` ADD COLUMN `other_vehicle_insurer_name` VARCHAR(120) NULL AFTER `other_vehicle_insurer_id`;
