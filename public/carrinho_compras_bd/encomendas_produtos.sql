CREATE TABLE `encomendas_produtos` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`id_encomenda` INT(11) UNSIGNED NOT NULL,
	`id_produto` INT(11) UNSIGNED NOT NULL,
	`preco_pago` FLOAT NULL DEFAULT NULL,
	`quantidade` INT(11) NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_encomendas_produtos_produtos` (`id_produto`) USING BTREE,
	INDEX `FK_encomendas_produtos_encomendas` (`id_encomenda`) USING BTREE,
	CONSTRAINT `FK_encomendas_produtos_encomendas` FOREIGN KEY (`id_encomenda`) REFERENCES `encomendas` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE,
	CONSTRAINT `FK_encomendas_produtos_produtos` FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;