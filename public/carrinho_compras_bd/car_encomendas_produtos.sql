CREATE TABLE `car_encomendas_produtos` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`id_produto` INT(11) UNSIGNED NOT NULL,
	`quantidade` INT(11) NULL DEFAULT NULL,
	`id_usuario` INT(11) UNSIGNED NOT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_car_encomendas_produtos_usuarios` (`id_usuario`) USING BTREE,
	INDEX `FK_car_encomendas_produtos_produtos` (`id_produto`) USING BTREE,
	CONSTRAINT `FK_car_encomendas_produtos_produtos` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE,
	CONSTRAINT `FK_car_encomendas_produtos_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;
