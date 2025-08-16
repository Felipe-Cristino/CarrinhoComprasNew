CREATE TABLE `encomendas` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`id_usuario` INT(11) UNSIGNED NOT NULL,
	`data_hora` DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_encomendas_usuarios` (`id_usuario`) USING BTREE,
	CONSTRAINT `FK_encomendas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;