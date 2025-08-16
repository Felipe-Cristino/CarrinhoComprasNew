CREATE TABLE `estados` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`nome_estado` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`sigla_estado` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`capital` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`DDD` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	PRIMARY KEY (`id`) USING BTREE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;