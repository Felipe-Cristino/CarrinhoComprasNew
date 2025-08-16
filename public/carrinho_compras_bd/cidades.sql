CREATE TABLE `cidades` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`nome_cidade` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`id_estado` INT(11) UNSIGNED NOT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_cidades_estados` (`id_estado`) USING BTREE,
	CONSTRAINT `FK_cidades_estados` FOREIGN KEY (`id_estado`) REFERENCES `estados` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;