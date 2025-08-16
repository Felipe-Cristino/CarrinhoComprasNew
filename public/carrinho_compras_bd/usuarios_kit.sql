CREATE TABLE `usuarios_kit` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`gender` CHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`birthdate` DATE NULL DEFAULT NULL,
	`phone` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`id_usuario` INT(11) UNSIGNED NOT NULL,
	`estado` INT(11) NULL DEFAULT NULL,
	`cidade` INT(11) NULL DEFAULT NULL,
	`uk_created_at` DATETIME NULL DEFAULT NULL,
	`uk_updated_at` DATETIME NULL DEFAULT NULL,
	`uk_deleted_at` DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_usuarios_kit_usuarios` (`id_usuario`) USING BTREE,
	CONSTRAINT `FK_usuarios_kit_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;