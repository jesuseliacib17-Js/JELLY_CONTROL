USE `jelly_control_db`;
ALTER TABLE `incidents`
  ADD COLUMN `conductor_license_text` VARCHAR(60) NULL AFTER `reporter_user_id`,
  ADD COLUMN `other_vehicle_model` VARCHAR(80) NULL AFTER `other_vehicle_driver_name`,
  ADD COLUMN `clinic_transfer_name` VARCHAR(120) NULL AFTER `injured_details`,
  ADD COLUMN `dispatched_vehicle_text` VARCHAR(80) NULL AFTER `clinic_transfer_name`,
  ADD COLUMN `quoted_at_text` VARCHAR(120) NULL AFTER `dispatched_vehicle_text`,
  ADD COLUMN `vehicle_responsible_name` VARCHAR(150) NULL AFTER `quoted_at_text`;
