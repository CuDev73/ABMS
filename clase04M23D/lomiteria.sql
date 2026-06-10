/*
Navicat MySQL Data Transfer

Source Server         : localhost
Source Server Version : 50505
Source Host           : localhost:3306
Source Database       : lomiteria

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2026-04-23 12:17:47
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `clientes`
-- ----------------------------
DROP TABLE IF EXISTS `clientes`;
CREATE TABLE `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` text,
  `apellido` text,
  `ruc` text,
  `direccion` text,
  `telefono` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of clientes
-- ----------------------------
INSERT INTO `clientes` VALUES ('2', 'Jonas', 'Curry', '131234-3', 'Presidente Hayes', '0982345123');
INSERT INTO `clientes` VALUES ('3', 'Lolito', 'Fernandez', '123123-4', 'Asuncion', '0991345234');
INSERT INTO `clientes` VALUES ('4', 'Matias', 'Ruiz', '123443-4', 'Nueva Italia', '0983433433');
