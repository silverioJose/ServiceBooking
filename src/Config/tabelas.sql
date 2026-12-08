CREATE DATABASE IF NOT EXISTS `saas`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `saas`;

CREATE TABLE IF NOT EXISTS `servicos` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `descricao` TEXT NOT NULL,
    `duracao_minutos` INT NOT NULL,
    `preco` DECIMAL(10,2) NOT NULL,
    `foto` VARCHAR(255) NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `profissionais` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NULL,
    `telefone` VARCHAR(20) NULL,
    `foto` VARCHAR(255) NULL,
    `ativo` TINYINT DEFAULT 1,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `agendamentos` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `servico_id` INT NOT NULL,
    `profissional_id` INT NOT NULL,
    `data` DATE NOT NULL,
    `hora` TIME NOT NULL,
    `nome_cliente` VARCHAR(100) NOT NULL,
    `telefone_cliente` VARCHAR(20) NOT NULL,
    `status` VARCHAR(20) DEFAULT 'confirmado',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_agendamentos_servico`
        FOREIGN KEY (`servico_id`) REFERENCES `servicos`(`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_agendamentos_profissional`
        FOREIGN KEY (`profissional_id`) REFERENCES `profissionais`(`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;