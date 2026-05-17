-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 18/05/2026 às 00:10
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `golden_commerce`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `quantidade` int(11) DEFAULT 0,
  `fornecedor` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `preco`, `categoria`, `imagem`, `descricao`, `quantidade`, `fornecedor`) VALUES
(10, 'Teclado mecânico Gamer', 79.90, 'perifericos', '../img/tecladomecha.png', NULL, 0, NULL),
(11, 'Mouse Gamer', 44.90, 'perifericos', '../img/mousegamer.webp', NULL, 0, NULL),
(12, 'Headset Gamer Sem Fio PRO', 99.90, 'perifericos', '../img/headsetgamer.webp', NULL, 0, NULL),
(13, 'Monitor Full HD LCD monitor 24E1N1100D/75 ', 449.49, 'perifericos', '../img/monitor.webp', NULL, 0, NULL),
(14, 'Mouse pad RGB LED', 27.90, 'perifericos', '../img/mousepad.jpg', NULL, 0, NULL),
(15, 'Webcam Standard VGA 480p', 99.90, 'perifericos', '../img/webcam.webp', NULL, 0, NULL),
(16, 'Programador Web - Guia', 99.90, 'livros', 'programadorweb.jpg', NULL, 0, NULL),
(18, 'Use a cabeça! Java', 99.90, 'livros', 'javabook.jpg', NULL, 0, NULL),
(21, 'Use a cabeça! Python', 99.90, 'livros', 'pythonbook.webp', NULL, 0, NULL),
(24, '6 Broches Personalizados (Entrar em contato)', 11.90, 'acessorios', 'broches.jpg', NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES
(2, 'Cassiano Agra Brandão Santos', 'zthefhastz@gmail.com', '$2y$10$HIuH8NUEA0vvln2/lWpR/.37efnvqdP2BAVex6dXCddKlCX48cPJC'),
(3, 'Michele', 'michele@gmail.com', '$2y$10$VRd8UWDnMyhxOoG8fPDc5uYfH.0tZvRN56WqAl5Fg011oN/KDk2P6'),
(4, 'oi', 'oi@gmail.com', '$2y$10$fU5ne96L.j.UEPooyOdXaey.Er4ZSQ7Trh5QB/uVSr.rMRWrkyW6a'),
(5, 'olaa', '121@gma.com', '$2y$10$QkU.lTsuSPt4boRAtlqNsOf9aBXFGcVCzZv0Ob2olydaCWamZH8WC'),
(6, 'Silvio Santo', 'silvio@gmail.com', '$2y$10$djMY1FFSy.8WfUpgBYcMtOSGSIOGPJsdTocKJ/meFFN0M9sYOnLqy'),
(7, 'ola amigo', '123@gmail.com', '$2y$10$/Ub2.QBmUJQDRdem3/JlEu509SZ9eNVRI1KAdqSDFSD6O9CxZpOfi');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
