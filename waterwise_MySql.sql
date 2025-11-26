-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11-Maio-2023 às 13:50
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `waterwise`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `amoutwater`
--

CREATE TABLE `amoutwater` (
  `id_aw` int(11) NOT NULL,
  `Amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `amoutwater`
--

INSERT INTO `amoutwater` (`id_aw`, `Amount`) VALUES
(1, 920),
(2, 1782),
(3, 27),
(4, 214),
(5, 109),
(6, 822),
(7, 790),
(8, 15415),
(9, 74),
(10, 11397),
(11, 2854),
(12, 1188),
(13, 2107),
(14, 1608),
(15, 5553),
(16, 273),
(17, 3178),
(18, 4325),
(19, 17196),
(20, 132),
(21, 2495),
(22, 353),
(23, 2277),
(24, 196),
(25, 5521),
(26, 2782),
(27, 17093),
(28, 237),
(29, 1222),
(30, 1800),
(31, 255),
(32, 4745),
(33, 3015),
(34, 560),
(35, 1849),
(36, 910),
(37, 1259),
(38, 5988),
(39, 287),
(40, 2497),
(41, 2412);

-- --------------------------------------------------------

--
-- Estrutura da tabela `categories`
--

CREATE TABLE `categories` (
  `id_cat` int(11) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `categories`
--

INSERT INTO `categories` (`id_cat`, `category`) VALUES
(1, 'Vegetables'),
(2, 'Fruit'),
(3, 'Pulses'),
(4, 'Meat'),
(5, 'Dairy'),
(6, 'Fish'),
(7, 'Biofuel'),
(8, 'Drinks'),
(9, 'Sweets'),
(10, 'Food'),
(11, 'Others');

-- --------------------------------------------------------

--
-- Estrutura da tabela `id`
--

CREATE TABLE `id` (
  `id_category` int(11) NOT NULL,
  `id_amountwater` int(11) NOT NULL,
  `id_measure` int(11) NOT NULL,
  `Product` varchar(50) NOT NULL,
  `Image` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `id`
--

INSERT INTO `id` (`id_category`, `id_amountwater`, `id_measure`, `Product`, `Image`) VALUES
(9, 1, 1, 'Sugar Beet', 0x6265657473756761722e6a7067),
(9, 2, 1, 'Sugar Cane', 0x737567617263616e652e6a7067),
(8, 3, 2, 'Tea', 0x7465612e6a7067),
(2, 4, 1, 'Tomato', 0x746f6d61746f2e6a7067),
(8, 5, 3, 'Wine', 0x77696e652e6a7067),
(2, 6, 1, 'Apple', 0x6170706c652e6a7067),
(2, 7, 1, 'Banana', 0x62616e6e612e6a7067),
(4, 8, 1, 'Beef', 0x626565662e6a7067),
(8, 9, 2, 'Beer From Barley', 0x6261726c6579626565722e6a7067),
(7, 10, 4, 'BioDiesel From Soybean', 0x62696f64696573656c5f736f796265616e2e6a7067),
(7, 11, 4, 'BioEthanol From Maize', 0x62696f657468616e6f6c5f6d61697a652e6a7067),
(7, 12, 4, 'BioEthanol From Sugar Beet', 0x62696f657468616e6f6c5f5f7375676172626565742e6a7067),
(7, 13, 4, 'BioEthanol From Sugar Cane', 0x62696f657468616e6f6c5f5f737567617263616e652e6a7067),
(10, 14, 1, 'Bread FromWheat', 0x62726561642e6a7067),
(5, 15, 1, 'Butter', 0x6275747465722e6a7067),
(1, 16, 1, 'Cabbage', 0x636162626167652e6a7067),
(5, 17, 1, 'Cheese', 0x4368656573652e6a7067),
(4, 18, 1, 'Chicken Meat ', 0x436869636b656e204d6561742e6a7067),
(9, 19, 1, 'Chocolate', 0x63686f636f6c6174652e6a7067),
(8, 20, 3, 'Coffee', 0x436f666665652e6a7067),
(11, 21, 5, 'Cotton', 0x436f74746f6e2e6a7067),
(1, 22, 1, 'Pumpkin', 0x437563756d626572206f722050756d706b696e2e6a7067),
(2, 23, 1, 'Dates', 0x44617465732e6a7067),
(10, 24, 6, 'Eggs', 0x456767732e6a7067),
(4, 25, 1, 'Goat Meat', 0x476f6174204d6561742e6a7067),
(3, 26, 1, 'Groundnuts In Shell', 0x47726f756e646e7574732028696e207368656c6c292e6a7067),
(11, 27, 1, 'Leather Bovine', 0x4c6561746865722028626f76696e65292e6a7067),
(1, 28, 1, 'Lettuce', 0x4c6574747563652e6a7067),
(1, 29, 1, 'Maize', 0x4d61697a652e6a7067),
(2, 30, 1, 'Mango', 0x4d616e676f206f722047756176612e6a7067),
(5, 31, 2, 'Milk', 0x4d696c6b2e6a7067),
(5, 33, 1, 'Milk Powder', 0x4f6c697665732e6a7067),
(2, 33, 1, 'Olives', 0x4f6c697665732e6a7067),
(2, 34, 1, 'Orange', 0x4f72616e67652e6a7067),
(10, 36, 1, 'Pasta Dry', 0x5065616368206f72204e6563746172696e652e6a7067),
(2, 36, 1, 'Peach', 0x5065616368206f72204e6563746172696e652e6a7067),
(10, 37, 7, 'Pizza Margherita', 0x50697a7a61204d6172676865726974612e6a7067),
(4, 38, 1, 'Pork', 0x506f726b2e6a7067),
(1, 39, 1, 'Potato', 0x506f7461746f2e6a7067),
(10, 40, 1, 'Rice', 0x526963652e6a7067),
(4, 41, 1, 'Sheep Meat', 0x5368656570204d6561742e6a7067);

-- --------------------------------------------------------

--
-- Estrutura da tabela `measures`
--

CREATE TABLE `measures` (
  `id_ms` int(11) NOT NULL,
  `measure` varchar(30) NOT NULL,
  `QuantityPerMeasure` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `measures`
--

INSERT INTO `measures` (`id_ms`, `measure`, `QuantityPerMeasure`) VALUES
(1, 'kg', 1),
(2, 'ml', 250),
(3, 'ml', 125),
(4, 'L', 1),
(5, 'gr', 250),
(6, 'gr', 60),
(7, 'units', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `amoutwater`
--
ALTER TABLE `amoutwater`
  ADD PRIMARY KEY (`id_aw`);

--
-- Índices para tabela `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_cat`);

--
-- Índices para tabela `id`
--
ALTER TABLE `id`
  ADD KEY `id_measure` (`id_measure`),
  ADD KEY `id_category` (`id_category`),
  ADD KEY `id_amountwater` (`id_amountwater`);

--
-- Índices para tabela `measures`
--
ALTER TABLE `measures`
  ADD PRIMARY KEY (`id_ms`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `amoutwater`
--
ALTER TABLE `amoutwater`
  MODIFY `id_aw` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de tabela `categories`
--
ALTER TABLE `categories`
  MODIFY `id_cat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `measures`
--
ALTER TABLE `measures`
  MODIFY `id_ms` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `id`
--
ALTER TABLE `id`
  ADD CONSTRAINT `id_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_cat`),
  ADD CONSTRAINT `id_ibfk_2` FOREIGN KEY (`id_amountwater`) REFERENCES `amoutwater` (`id_aw`),
  ADD CONSTRAINT `id_ibfk_3` FOREIGN KEY (`id_measure`) REFERENCES `measures` (`id_ms`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
