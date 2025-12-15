USE `jelly_control_db`;

ALTER TABLE `users`
  ADD COLUMN `username` VARCHAR(100) NULL UNIQUE AFTER `email`;

SET @pwd := '$2y$10$nrPGz04XJxzqCyaHEeqMeelTCfrQJzlnzIIhPG3VNKS3BVa6zLzFq';
SET @role_conductor := (SELECT `id` FROM `roles` WHERE `name`='Conductor' LIMIT 1);
SET @role_admin := (SELECT `id` FROM `roles` WHERE `name`='Administrador' LIMIT 1);

INSERT INTO `users` (`role_id`,`email`,`username`,`password_hash`,`full_name`,`age`,`assigned_route_id`,`vehicle_id`,`phone`,`profile_photo_path`,`is_active`,`created_at`,`updated_at`)
VALUES
(@role_admin,'admin@tc.local','Administrador','$2y$10$nrPGz04XJxzqCyaHEeqMeelTCfrQJzlnzIIhPG3VNKS3BVa6zLzFq','Administrador General',NULL,NULL,NULL,'',NULL,1,NOW(),NOW()),
(@role_conductor,'juan.perez@tc.local','Juan Perez',@pwd,'Juan Perez',35,NULL,NULL,'555-0001',NULL,1,NOW(),NOW()),
(@role_conductor,'maria.lopez@tc.local','Maria Lopez',@pwd,'Maria Lopez',32,NULL,NULL,'555-0002',NULL,1,NOW(),NOW()),
(@role_conductor,'carlos.garcia@tc.local','Carlos Garcia',@pwd,'Carlos Garcia',40,NULL,NULL,'555-0003',NULL,1,NOW(),NOW());

