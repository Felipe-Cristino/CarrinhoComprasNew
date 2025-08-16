CREATE TABLE `produtos` (
	`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
	`nome_produto` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`preco` FLOAT NULL DEFAULT NULL,
	`categoria` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`quantidade_disponivel` INT(11) NULL DEFAULT NULL,
	`id_vendedor` INT(11) UNSIGNED NOT NULL,
	`complemento` VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`endereco_imagem` VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb4_general_ci',
	`p_created_at` DATETIME NULL DEFAULT NULL,
	`p_updated_at` DATETIME NULL DEFAULT NULL,
	`p_deleted_at` DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `FK_produtos_usuarios` (`id_vendedor`) USING BTREE,
	CONSTRAINT `FK_produtos_usuarios` FOREIGN KEY (`id_vendedor`) REFERENCES `usuarios` (`id`) ON UPDATE NO ACTION ON DELETE CASCADE
)
COLLATE='utf8mb4_general_ci'
ENGINE=InnoDB
;