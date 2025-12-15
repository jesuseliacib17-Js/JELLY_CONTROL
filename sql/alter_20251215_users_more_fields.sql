USE `jelly_control_db`;
ALTER TABLE `users`
  ADD COLUMN `driver_license_number` VARCHAR(60) NULL AFTER `age`,
  ADD COLUMN `vehicle_plate_text` VARCHAR(20) NULL AFTER `vehicle_id`,
  ADD COLUMN `vehicle_model_text` VARCHAR(80) NULL AFTER `vehicle_plate_text`;
