-- ============================================================================
-- Loja de Informática – Script SQL de criação da base de dados (instalação limpa)
-- Compatível com MariaDB 10.11+ e MySQL 8.0+ (importável via DBeaver)
-- Projeto Final – UC00623 (Programar com Sistemas de Inteligência Artificial)
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS `loja_informatica`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `loja_informatica`;

-- ----------------------------------------------------------------------------
-- Tabela: produto
-- Armazena os produtos do catálogo da loja e respetivo stock.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produto` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(150) NOT NULL,
  `marca` VARCHAR(50) NOT NULL,
  `categoria` VARCHAR(50) DEFAULT NULL,
  `descricao` TEXT DEFAULT NULL,
  `preco` DECIMAL(8,2) NOT NULL,
  `stock` INT(11) NOT NULL DEFAULT 0,
  `imagem` VARCHAR(255) DEFAULT NULL,
  `data_criacao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produto_nome` (`nome`),
  KEY `idx_produto_categoria` (`categoria`),
  KEY `idx_produto_stock` (`stock`),
  CONSTRAINT `chk_produto_preco` CHECK (`preco` > 0),
  CONSTRAINT `chk_produto_stock` CHECK (`stock` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabela: utilizador
-- Armazena contas de clientes (permit = 0) e administradores (permit = 1),
-- bem como os tokens temporários (hash SHA-256) de recuperação de password.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `utilizador` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `username` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `permit` TINYINT(1) NOT NULL DEFAULT 0,
  `data_registo` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `token_recuperacao` VARCHAR(255) DEFAULT NULL,
  `token_expira` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_utilizador_username` (`username`),
  UNIQUE KEY `uq_utilizador_email` (`email`),
  KEY `idx_utilizador_token` (`token_recuperacao`),
  CONSTRAINT `chk_utilizador_permit` CHECK (`permit` IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dados fictícios de demonstração (catálogo inicial mínimo)
-- Inclui produtos disponíveis, com stock baixo (<= 5) e esgotado (0) para
-- validar paginação (8 produtos/página), carrinho e alertas no backoffice.
-- ----------------------------------------------------------------------------
INSERT INTO `produto` (`nome`, `marca`, `categoria`, `descricao`, `preco`, `stock`, `imagem`) VALUES
  ('Processador Ryzen 5 7600 6-Core', 'AMD', 'Processadores', 'Processador AM5 de 6 núcleos e 12 threads, frequência base de 3.8 GHz e boost até 5.1 GHz.', 219.90, 12, NULL),
  ('Placa Gráfica GeForce RTX 4060 8GB', 'ASUS', 'Placas gráficas', 'Placa gráfica dedicada com 8 GB GDDR6, suporte DLSS 3 e refrigeração de dupla ventoinha.', 329.90, 4, NULL),
  ('Memória RAM DDR5 32GB (2x16GB) 5600MHz', 'Corsair', 'Memórias RAM', 'Kit dual-channel DDR5 de 32 GB otimizado para plataformas modernas Intel e AMD.', 109.90, 15, NULL),
  ('SSD NVMe M.2 1TB PCIe 4.0', 'Kingston', 'SSD e discos', 'Unidade SSD M.2 2280 NVMe PCIe Gen4 com elevada velocidade de leitura e escrita.', 69.90, 20, NULL),
  ('Motherboard B650M Micro-ATX', 'MSI', 'Motherboards', 'Motherboard socket AM5 com suporte DDR5, ranhuras M.2 PCIe 4.0 e rede 2.5G.', 154.90, 5, NULL),
  ('Fonte de Alimentação 650W 80+ Bronze', 'Seasonic', 'Fontes de alimentação', 'Fonte de 650W com certificação 80 PLUS Bronze e proteções elétricas integradas.', 64.90, 9, NULL),
  ('Caixa Mid-Tower Vidro Temperado ATX', 'NZXT', 'Caixas', 'Caixa ATX compacta com painel lateral em vidro temperado e boa circulação de ar.', 79.90, 7, NULL),
  ('Portátil 15.6" Full HD 16GB 512GB SSD', 'Lenovo', 'Portáteis', 'Portátil equilibrado para produtividade e estudo com ecrã IPS Full HD e SSD NVMe.', 649.00, 3, NULL),
  ('Monitor 24" IPS Full HD 100Hz', 'Dell', 'Monitores', 'Monitor profissional de 24 polegadas com painel IPS, 100 Hz e entradas HDMI/DisplayPort.', 139.90, 11, NULL),
  ('Impressora Multifunções Wi-Fi', 'HP', 'Impressoras', 'Impressora multifunções a cores com digitalização, cópia e ligação sem fios.', 89.90, 0, NULL);

-- ----------------------------------------------------------------------------
-- Criação segura de contas de demonstração (sem palavras-passe no SQL)
-- ----------------------------------------------------------------------------
-- Por motivos de segurança, este script NÃO inclui contas nem palavras-passe
-- predefinidas. Para criar utilizadores numa instalação limpa:
--
-- 1. Conta de cliente (permit = 0):
--    Aceder a http://localhost/loja/registo.php e preencher o formulário de
--    registo. A palavra-passe escolhida é encriptada automaticamente em PHP
--    com password_hash().
--
-- 2. Conta de administrador (permit = 1):
--    Depois de criar uma conta através de registo.php, executar no DBeaver o
--    comando abaixo substituindo pelo nome de utilizador registado:
--
--    UPDATE `utilizador` SET `permit` = 1 WHERE `username` = 'NOME_DO_UTILIZADOR';
-- ============================================================================
