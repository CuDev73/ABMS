/*
Navicat MySQL Data Transfer

Source Server         : localhost
Source Server Version : 50505
Source Host           : localhost:3306
Source Database       : colegio

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2026-03-19 14:22:59
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `alumnos`
-- ----------------------------
DROP TABLE IF EXISTS `alumnos`;
CREATE TABLE `alumnos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` text,
  `apellido` text,
  `ci` text,
  `id_especialidad` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of alumnos
-- ----------------------------
INSERT INTO `alumnos` VALUES ('1', 'Jose', 'Perez', '111', '4');
INSERT INTO `alumnos` VALUES ('2', 'Alana', 'Gonzalez', '222', '4');
INSERT INTO `alumnos` VALUES ('3', 'Alfredo', 'Isasi', '333', '4');
INSERT INTO `alumnos` VALUES ('4', 'Jose', 'Vallejos', '444', '4');
INSERT INTO `alumnos` VALUES ('5', 'Juan', 'Vera', '555', '2');
INSERT INTO `alumnos` VALUES ('6', 'Pedro', 'Samudio', '666', '1');
INSERT INTO `alumnos` VALUES ('7', 'Rebeca', 'Meza', '777', '1');
INSERT INTO `alumnos` VALUES ('8', 'Nadia', 'Ortiz', '888', '6');
INSERT INTO `alumnos` VALUES ('9', 'Laura', 'Ruiz', '999', '6');
INSERT INTO `alumnos` VALUES ('10', null, null, null, null);

-- ----------------------------
-- Table structure for `especialidades`
-- ----------------------------
DROP TABLE IF EXISTS `especialidades`;
CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `especialidad` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of especialidades
-- ----------------------------
INSERT INTO `especialidades` VALUES ('1', 'Construcciones Civiles');
INSERT INTO `especialidades` VALUES ('2', 'Electricidad');
INSERT INTO `especialidades` VALUES ('3', 'Electronica');
INSERT INTO `especialidades` VALUES ('4', 'Informatica');
INSERT INTO `especialidades` VALUES ('5', 'Mecanica Automotriz');
INSERT INTO `especialidades` VALUES ('6', 'Mecanica Industrial');

-- ----------------------------
-- Table structure for `materias`
-- ----------------------------
DROP TABLE IF EXISTS `materias`;
CREATE TABLE `materias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `materia` text,
  `id_profesor` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of materias
-- ----------------------------
INSERT INTO `materias` VALUES ('1', 'matematica', '3');
INSERT INTO `materias` VALUES ('2', 'ciencias', '1');
INSERT INTO `materias` VALUES ('3', 'programacion', '2');
INSERT INTO `materias` VALUES ('4', 'castellano', '4');

-- ----------------------------
-- Table structure for `profesores`
-- ----------------------------
DROP TABLE IF EXISTS `profesores`;
CREATE TABLE `profesores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` text,
  `apellido` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of profesores
-- ----------------------------
INSERT INTO `profesores` VALUES ('1', 'Jhoan', 'Ramirez');
INSERT INTO `profesores` VALUES ('2', 'Julian', 'Lopez');
INSERT INTO `profesores` VALUES ('3', 'Victor', 'Lopez');
INSERT INTO `profesores` VALUES ('4', 'Maria', 'Del Bajo');
