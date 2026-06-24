-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema proyetocuba
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema proyetocuba
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `proyetocuba` DEFAULT CHARACTER SET utf8 ;
USE `proyetocuba` ;

-- -----------------------------------------------------
-- Table `proyetocuba`.`usuario`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `proyetocuba`.`usuario` (
  `CI` INT NOT NULL,
  `nombre` VARCHAR(45) NULL,
  `direccion` VARCHAR(45) NULL,
  `celular` VARCHAR(45) NULL,
  `rol` VARCHAR(45) NULL,
  `estado` VARCHAR(45) NULL,
  PRIMARY KEY (`CI`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `proyetocuba`.`productos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `proyetocuba`.`productos` (
  `codigo` INT NOT NULL,
  `nombre` VARCHAR(45) NULL,
  `precio` INT NULL,
  `descripcion` VARCHAR(45) NULL,
  `stock` INT NULL,
  `costo` INT NULL,
  PRIMARY KEY (`codigo`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `proyetocuba`.`pedidos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `proyetocuba`.`pedidos` (
  `id` INT NOT NULL,
  `nombre` VARCHAR(45) NULL,
  `fecha` INT NULL,
  `estado` VARCHAR(45) NULL,
  `nombre_vendedor` VARCHAR(45) NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
