-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 12:58 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rengkuhan`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-roster:project:v3:7562fc79401ce5deb5298667978e9815', 'O:26:\"Laravel\\Roster\\ProjectScan\":8:{s:8:\"basePath\";s:25:\"C:\\Users\\Firza\\Rengkuhan\\\";s:3:\"php\";O:35:\"Laravel\\Roster\\Ecosystems\\Ecosystem\":2:{s:9:\"\0*\0byName\";a:116:{s:10:\"brick/math\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"brick/math\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";E:43:\"Laravel\\Roster\\Enums\\PackageSource:Composer\";s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:42:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\brick\\math\";}s:31:\"carbonphp/carbon-doctrine-types\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:31:\"carbonphp/carbon-doctrine-types\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:63:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\carbonphp\\carbon-doctrine-types\";}s:23:\"dflydev/dot-access-data\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"dflydev/dot-access-data\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\dflydev\\dot-access-data\";}s:18:\"doctrine/inflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"doctrine/inflector\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\doctrine\\inflector\";}s:14:\"doctrine/lexer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"doctrine/lexer\";s:10:\"\0*\0version\";s:5:\"3.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\doctrine\\lexer\";}s:29:\"dragonmantank/cron-expression\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"dragonmantank/cron-expression\";s:10:\"\0*\0version\";s:5:\"3.6.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\dragonmantank\\cron-expression\";}s:23:\"egulias/email-validator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"egulias/email-validator\";s:10:\"\0*\0version\";s:5:\"4.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\egulias\\email-validator\";}s:18:\"fruitcake/php-cors\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"fruitcake/php-cors\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\fruitcake\\php-cors\";}s:27:\"graham-campbell/result-type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"graham-campbell/result-type\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\graham-campbell\\result-type\";}s:17:\"guzzlehttp/guzzle\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"guzzlehttp/guzzle\";s:10:\"\0*\0version\";s:5:\"8.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\guzzlehttp\\guzzle\";}s:19:\"guzzlehttp/promises\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"guzzlehttp/promises\";s:10:\"\0*\0version\";s:5:\"3.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\guzzlehttp\\promises\";}s:15:\"guzzlehttp/psr7\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"guzzlehttp/psr7\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\guzzlehttp\\psr7\";}s:23:\"guzzlehttp/uri-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"guzzlehttp/uri-template\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\guzzlehttp\\uri-template\";}s:17:\"laravel/framework\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"laravel/framework\";s:10:\"\0*\0version\";s:7:\"13.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^13.17\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\framework\";}s:15:\"laravel/prompts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"laravel/prompts\";s:10:\"\0*\0version\";s:6:\"0.3.27\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\prompts\";}s:28:\"laravel/serializable-closure\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"laravel/serializable-closure\";s:10:\"\0*\0version\";s:5:\"2.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\serializable-closure\";}s:14:\"laravel/tinker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/tinker\";s:10:\"\0*\0version\";s:5:\"3.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.0\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\tinker\";}s:17:\"league/commonmark\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"league/commonmark\";s:10:\"\0*\0version\";s:6:\"2.10.7\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\commonmark\";}s:13:\"league/config\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"league/config\";s:10:\"\0*\0version\";s:5:\"1.2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\config\";}s:16:\"league/flysystem\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"league/flysystem\";s:10:\"\0*\0version\";s:6:\"3.36.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\flysystem\";}s:22:\"league/flysystem-local\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"league/flysystem-local\";s:10:\"\0*\0version\";s:6:\"3.35.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\flysystem-local\";}s:26:\"league/mime-type-detection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"league/mime-type-detection\";s:10:\"\0*\0version\";s:6:\"1.17.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\mime-type-detection\";}s:10:\"league/uri\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:10:\"league/uri\";s:10:\"\0*\0version\";s:6:\"7.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:42:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\uri\";}s:21:\"league/uri-interfaces\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"league/uri-interfaces\";s:10:\"\0*\0version\";s:6:\"7.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\league\\uri-interfaces\";}s:15:\"monolog/monolog\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"monolog/monolog\";s:10:\"\0*\0version\";s:6:\"3.13.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\monolog\\monolog\";}s:13:\"nesbot/carbon\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"nesbot/carbon\";s:10:\"\0*\0version\";s:6:\"3.15.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\nesbot\\carbon\";}s:12:\"nette/schema\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"nette/schema\";s:10:\"\0*\0version\";s:5:\"1.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:44:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\nette\\schema\";}s:11:\"nette/utils\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"nette/utils\";s:10:\"\0*\0version\";s:5:\"4.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:43:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\nette\\utils\";}s:16:\"nikic/php-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"nikic/php-parser\";s:10:\"\0*\0version\";s:5:\"5.9.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\nikic\\php-parser\";}s:19:\"nunomaduro/termwind\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"nunomaduro/termwind\";s:10:\"\0*\0version\";s:5:\"2.4.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\nunomaduro\\termwind\";}s:19:\"phpoption/phpoption\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpoption/phpoption\";s:10:\"\0*\0version\";s:6:\"1.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpoption\\phpoption\";}s:9:\"psr/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psr/clock\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:41:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\clock\";}s:13:\"psr/container\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"psr/container\";s:10:\"\0*\0version\";s:5:\"2.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\container\";}s:20:\"psr/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"psr/event-dispatcher\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\event-dispatcher\";}s:15:\"psr/http-client\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"psr/http-client\";s:10:\"\0*\0version\";s:5:\"1.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\http-client\";}s:16:\"psr/http-factory\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-factory\";s:10:\"\0*\0version\";s:5:\"1.1.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\http-factory\";}s:16:\"psr/http-message\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/http-message\";s:10:\"\0*\0version\";s:3:\"2.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\http-message\";}s:7:\"psr/log\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:7:\"psr/log\";s:10:\"\0*\0version\";s:5:\"3.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:39:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\log\";}s:16:\"psr/simple-cache\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"psr/simple-cache\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psr\\simple-cache\";}s:9:\"psy/psysh\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:9:\"psy/psysh\";s:10:\"\0*\0version\";s:7:\"0.12.24\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:41:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\psy\\psysh\";}s:17:\"ramsey/collection\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"ramsey/collection\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\ramsey\\collection\";}s:11:\"ramsey/uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"ramsey/uuid\";s:10:\"\0*\0version\";s:6:\"4.10.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:43:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\ramsey\\uuid\";}s:13:\"symfony/clock\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"symfony/clock\";s:10:\"\0*\0version\";s:6:\"7.4.21\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:45:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\clock\";}s:15:\"symfony/console\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/console\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\console\";}s:20:\"symfony/css-selector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"symfony/css-selector\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\css-selector\";}s:29:\"symfony/deprecation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/deprecation-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\deprecation-contracts\";}s:21:\"symfony/error-handler\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/error-handler\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\error-handler\";}s:24:\"symfony/event-dispatcher\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:24:\"symfony/event-dispatcher\";s:10:\"\0*\0version\";s:6:\"7.4.17\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\event-dispatcher\";}s:34:\"symfony/event-dispatcher-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:34:\"symfony/event-dispatcher-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:66:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\event-dispatcher-contracts\";}s:14:\"symfony/finder\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/finder\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\finder\";}s:23:\"symfony/http-foundation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"symfony/http-foundation\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\http-foundation\";}s:19:\"symfony/http-kernel\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/http-kernel\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\http-kernel\";}s:14:\"symfony/mailer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/mailer\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\mailer\";}s:12:\"symfony/mime\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/mime\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:44:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\mime\";}s:22:\"symfony/polyfill-ctype\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-ctype\";s:10:\"\0*\0version\";s:6:\"1.37.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-ctype\";}s:30:\"symfony/polyfill-intl-grapheme\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:30:\"symfony/polyfill-intl-grapheme\";s:10:\"\0*\0version\";s:6:\"1.43.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:62:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-intl-grapheme\";}s:25:\"symfony/polyfill-intl-idn\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-intl-idn\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-intl-idn\";}s:32:\"symfony/polyfill-intl-normalizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:32:\"symfony/polyfill-intl-normalizer\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:64:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-intl-normalizer\";}s:25:\"symfony/polyfill-mbstring\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/polyfill-mbstring\";s:10:\"\0*\0version\";s:6:\"1.43.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-mbstring\";}s:22:\"symfony/polyfill-php80\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php80\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-php80\";}s:22:\"symfony/polyfill-php82\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php82\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-php82\";}s:22:\"symfony/polyfill-php83\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php83\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-php83\";}s:22:\"symfony/polyfill-php84\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php84\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-php84\";}s:22:\"symfony/polyfill-php85\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php85\";s:10:\"\0*\0version\";s:6:\"1.44.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-php85\";}s:22:\"symfony/polyfill-php86\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"symfony/polyfill-php86\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-php86\";}s:21:\"symfony/polyfill-time\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-time\";s:10:\"\0*\0version\";s:6:\"1.42.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-time\";}s:21:\"symfony/polyfill-uuid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"symfony/polyfill-uuid\";s:10:\"\0*\0version\";s:6:\"1.43.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\polyfill-uuid\";}s:15:\"symfony/process\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/process\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\process\";}s:15:\"symfony/routing\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"symfony/routing\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\routing\";}s:25:\"symfony/service-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"symfony/service-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\service-contracts\";}s:14:\"symfony/string\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"symfony/string\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\string\";}s:19:\"symfony/translation\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"symfony/translation\";s:10:\"\0*\0version\";s:6:\"7.4.23\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\translation\";}s:29:\"symfony/translation-contracts\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:29:\"symfony/translation-contracts\";s:10:\"\0*\0version\";s:5:\"3.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:61:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\translation-contracts\";}s:11:\"symfony/uid\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"symfony/uid\";s:10:\"\0*\0version\";s:6:\"7.4.21\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:43:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\uid\";}s:18:\"symfony/var-dumper\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"symfony/var-dumper\";s:10:\"\0*\0version\";s:6:\"7.4.22\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\var-dumper\";}s:33:\"tijsverkoyen/css-to-inline-styles\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:33:\"tijsverkoyen/css-to-inline-styles\";s:10:\"\0*\0version\";s:5:\"2.4.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:65:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\tijsverkoyen\\css-to-inline-styles\";}s:16:\"vlucas/phpdotenv\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"vlucas/phpdotenv\";s:10:\"\0*\0version\";s:5:\"5.8.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\vlucas\\phpdotenv\";}s:19:\"voku/portable-ascii\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"voku/portable-ascii\";s:10:\"\0*\0version\";s:5:\"2.1.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\voku\\portable-ascii\";}s:15:\"composer/semver\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"composer/semver\";s:10:\"\0*\0version\";s:5:\"3.6.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\composer\\semver\";}s:14:\"fakerphp/faker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"fakerphp/faker\";s:10:\"\0*\0version\";s:6:\"1.24.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.23\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\fakerphp\\faker\";}s:11:\"filp/whoops\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"filp/whoops\";s:10:\"\0*\0version\";s:6:\"2.19.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:43:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\filp\\whoops\";}s:21:\"hamcrest/hamcrest-php\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"hamcrest/hamcrest-php\";s:10:\"\0*\0version\";s:5:\"3.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\hamcrest\\hamcrest-php\";}s:22:\"laravel/agent-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"laravel/agent-detector\";s:10:\"\0*\0version\";s:5:\"2.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\agent-detector\";}s:13:\"laravel/boost\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:13:\"laravel/boost\";s:10:\"\0*\0version\";s:6:\"2.10.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:1:\"*\";s:7:\"\0*\0path\";s:45:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\boost\";}s:11:\"laravel/mcp\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/mcp\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:43:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\mcp\";}s:12:\"laravel/pail\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pail\";s:10:\"\0*\0version\";s:5:\"1.3.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.2.5\";s:7:\"\0*\0path\";s:44:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\pail\";}s:11:\"laravel/pao\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"laravel/pao\";s:10:\"\0*\0version\";s:5:\"1.1.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^1.0.6\";s:7:\"\0*\0path\";s:43:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\pao\";}s:12:\"laravel/pint\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"laravel/pint\";s:10:\"\0*\0version\";s:6:\"1.32.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:5:\"^1.27\";s:7:\"\0*\0path\";s:44:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\pint\";}s:14:\"laravel/roster\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"laravel/roster\";s:10:\"\0*\0version\";s:5:\"1.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\laravel\\roster\";}s:15:\"mockery/mockery\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"mockery/mockery\";s:10:\"\0*\0version\";s:6:\"1.6.15\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^1.6\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\mockery\\mockery\";}s:17:\"myclabs/deep-copy\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"myclabs/deep-copy\";s:10:\"\0*\0version\";s:6:\"1.14.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\myclabs\\deep-copy\";}s:20:\"nunomaduro/collision\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"nunomaduro/collision\";s:10:\"\0*\0version\";s:5:\"8.9.6\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^8.6\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\nunomaduro\\collision\";}s:16:\"phar-io/manifest\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:16:\"phar-io/manifest\";s:10:\"\0*\0version\";s:5:\"2.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:48:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phar-io\\manifest\";}s:15:\"phar-io/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phar-io/version\";s:10:\"\0*\0version\";s:5:\"3.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phar-io\\version\";}s:25:\"phpunit/php-code-coverage\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-code-coverage\";s:10:\"\0*\0version\";s:6:\"12.5.8\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpunit\\php-code-coverage\";}s:25:\"phpunit/php-file-iterator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-file-iterator\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpunit\\php-file-iterator\";}s:19:\"phpunit/php-invoker\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"phpunit/php-invoker\";s:10:\"\0*\0version\";s:5:\"6.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:51:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpunit\\php-invoker\";}s:25:\"phpunit/php-text-template\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:25:\"phpunit/php-text-template\";s:10:\"\0*\0version\";s:5:\"5.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpunit\\php-text-template\";}s:17:\"phpunit/php-timer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"phpunit/php-timer\";s:10:\"\0*\0version\";s:5:\"8.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpunit\\php-timer\";}s:15:\"phpunit/phpunit\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:15:\"phpunit/phpunit\";s:10:\"\0*\0version\";s:7:\"12.5.45\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:8:\"^12.5.12\";s:7:\"\0*\0path\";s:47:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\phpunit\\phpunit\";}s:20:\"sebastian/cli-parser\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/cli-parser\";s:10:\"\0*\0version\";s:5:\"4.2.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\cli-parser\";}s:20:\"sebastian/comparator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/comparator\";s:10:\"\0*\0version\";s:5:\"7.1.8\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\comparator\";}s:20:\"sebastian/complexity\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:20:\"sebastian/complexity\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:52:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\complexity\";}s:14:\"sebastian/diff\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/diff\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\diff\";}s:21:\"sebastian/environment\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:21:\"sebastian/environment\";s:10:\"\0*\0version\";s:5:\"8.1.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:53:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\environment\";}s:18:\"sebastian/exporter\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"sebastian/exporter\";s:10:\"\0*\0version\";s:5:\"7.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:50:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\exporter\";}s:22:\"sebastian/global-state\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:22:\"sebastian/global-state\";s:10:\"\0*\0version\";s:5:\"8.0.3\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:54:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\global-state\";}s:23:\"sebastian/lines-of-code\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:23:\"sebastian/lines-of-code\";s:10:\"\0*\0version\";s:5:\"4.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\lines-of-code\";}s:27:\"sebastian/object-enumerator\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/object-enumerator\";s:10:\"\0*\0version\";s:5:\"7.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\object-enumerator\";}s:26:\"sebastian/object-reflector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:26:\"sebastian/object-reflector\";s:10:\"\0*\0version\";s:5:\"5.0.0\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:58:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\object-reflector\";}s:27:\"sebastian/recursion-context\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:27:\"sebastian/recursion-context\";s:10:\"\0*\0version\";s:5:\"7.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:59:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\recursion-context\";}s:14:\"sebastian/type\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:14:\"sebastian/type\";s:10:\"\0*\0version\";s:5:\"6.0.4\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:46:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\type\";}s:17:\"sebastian/version\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"sebastian/version\";s:10:\"\0*\0version\";s:5:\"6.0.2\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\sebastian\\version\";}s:28:\"staabm/side-effects-detector\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:28:\"staabm/side-effects-detector\";s:10:\"\0*\0version\";s:5:\"1.0.5\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:60:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\staabm\\side-effects-detector\";}s:12:\"symfony/yaml\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"symfony/yaml\";s:10:\"\0*\0version\";s:6:\"7.4.25\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:44:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\symfony\\yaml\";}s:17:\"theseer/tokenizer\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"theseer/tokenizer\";s:10:\"\0*\0version\";s:5:\"2.0.1\";s:9:\"\0*\0source\";r:8;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:0;s:13:\"\0*\0constraint\";s:0:\"\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\vendor\\theseer\\tokenizer\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:116:{i:0;r:5;i:1;r:13;i:2;r:21;i:3;r:29;i:4;r:37;i:5;r:45;i:6;r:53;i:7;r:61;i:8;r:69;i:9;r:77;i:10;r:85;i:11;r:93;i:12;r:101;i:13;r:109;i:14;r:117;i:15;r:125;i:16;r:133;i:17;r:141;i:18;r:149;i:19;r:157;i:20;r:165;i:21;r:173;i:22;r:181;i:23;r:189;i:24;r:197;i:25;r:205;i:26;r:213;i:27;r:221;i:28;r:229;i:29;r:237;i:30;r:245;i:31;r:253;i:32;r:261;i:33;r:269;i:34;r:277;i:35;r:285;i:36;r:293;i:37;r:301;i:38;r:309;i:39;r:317;i:40;r:325;i:41;r:333;i:42;r:341;i:43;r:349;i:44;r:357;i:45;r:365;i:46;r:373;i:47;r:381;i:48;r:389;i:49;r:397;i:50;r:405;i:51;r:413;i:52;r:421;i:53;r:429;i:54;r:437;i:55;r:445;i:56;r:453;i:57;r:461;i:58;r:469;i:59;r:477;i:60;r:485;i:61;r:493;i:62;r:501;i:63;r:509;i:64;r:517;i:65;r:525;i:66;r:533;i:67;r:541;i:68;r:549;i:69;r:557;i:70;r:565;i:71;r:573;i:72;r:581;i:73;r:589;i:74;r:597;i:75;r:605;i:76;r:613;i:77;r:621;i:78;r:629;i:79;r:637;i:80;r:645;i:81;r:653;i:82;r:661;i:83;r:669;i:84;r:677;i:85;r:685;i:86;r:693;i:87;r:701;i:88;r:709;i:89;r:717;i:90;r:725;i:91;r:733;i:92;r:741;i:93;r:749;i:94;r:757;i:95;r:765;i:96;r:773;i:97;r:781;i:98;r:789;i:99;r:797;i:100;r:805;i:101;r:813;i:102;r:821;i:103;r:829;i:104;r:837;i:105;r:845;i:106;r:853;i:107;r:861;i:108;r:869;i:109;r:877;i:110;r:885;i:111;r:893;i:112;r:901;i:113;r:909;i:114;r:917;i:115;r:925;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}}s:2:\"js\";O:37:\"Laravel\\Roster\\Ecosystems\\JsEcosystem\":3:{s:9:\"\0*\0byName\";a:6:{s:17:\"@tailwindcss/vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:17:\"@tailwindcss/vite\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";E:38:\"Laravel\\Roster\\Enums\\PackageSource:Npm\";s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^4.0.0\";s:7:\"\0*\0path\";s:55:\"C:\\Users\\Firza\\Rengkuhan\\node_modules\\@tailwindcss\\vite\";}s:12:\"concurrently\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:12:\"concurrently\";s:10:\"\0*\0version\";s:6:\"10.0.3\";s:9:\"\0*\0source\";r:1057;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:7:\"^10.0.3\";s:7:\"\0*\0path\";s:50:\"C:\\Users\\Firza\\Rengkuhan\\node_modules\\concurrently\";}s:19:\"laravel-vite-plugin\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:19:\"laravel-vite-plugin\";s:10:\"\0*\0version\";s:3:\"3.1\";s:9:\"\0*\0source\";r:1057;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:4:\"^3.1\";s:7:\"\0*\0path\";s:57:\"C:\\Users\\Firza\\Rengkuhan\\node_modules\\laravel-vite-plugin\";}s:11:\"tailwindcss\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:11:\"tailwindcss\";s:10:\"\0*\0version\";s:5:\"4.0.0\";s:9:\"\0*\0source\";r:1057;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^4.0.0\";s:7:\"\0*\0path\";s:49:\"C:\\Users\\Firza\\Rengkuhan\\node_modules\\tailwindcss\";}s:4:\"vite\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:4:\"vite\";s:10:\"\0*\0version\";s:5:\"8.0.0\";s:9:\"\0*\0source\";r:1057;s:6:\"\0*\0dev\";b:1;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^8.0.0\";s:7:\"\0*\0path\";s:42:\"C:\\Users\\Firza\\Rengkuhan\\node_modules\\vite\";}s:18:\"@laravel/multiplex\";O:22:\"Laravel\\Roster\\Package\":7:{s:7:\"\0*\0name\";s:18:\"@laravel/multiplex\";s:10:\"\0*\0version\";s:5:\"0.4.1\";s:9:\"\0*\0source\";r:1057;s:6:\"\0*\0dev\";b:0;s:9:\"\0*\0direct\";b:1;s:13:\"\0*\0constraint\";s:6:\"^0.4.1\";s:7:\"\0*\0path\";s:56:\"C:\\Users\\Firza\\Rengkuhan\\node_modules\\@laravel\\multiplex\";}}s:11:\"\0*\0packages\";O:32:\"Laravel\\Roster\\PackageCollection\":2:{s:8:\"\0*\0items\";a:6:{i:0;r:1054;i:1;r:1062;i:2;r:1070;i:3;r:1078;i:4;r:1086;i:5;r:1094;}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}s:17:\"\0*\0packageManager\";N;}s:6:\"stacks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:1:{i:0;E:32:\"Laravel\\Roster\\Enums\\Stack:Blade\";}}s:21:\"browserTestFrameworks\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:9:\"frontends\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}s:6:\"agents\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:2:{i:0;E:37:\"Laravel\\Roster\\Enums\\Agent:ClaudeCode\";i:1;E:32:\"Laravel\\Roster\\Enums\\Agent:Codex\";}}s:7:\"editors\";O:30:\"Laravel\\Roster\\Support\\EnumSet\":1:{s:8:\"\0*\0cases\";a:0:{}}}', 1795893441);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coa`
--

CREATE TABLE `coa` (
  `ID_Akun` int(10) UNSIGNED NOT NULL,
  `Nama_Akun` varchar(100) NOT NULL,
  `Jenis_Akun` varchar(50) NOT NULL,
  `Posisi` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coa`
--

INSERT INTO `coa` (`ID_Akun`, `Nama_Akun`, `Jenis_Akun`, `Posisi`) VALUES
(1, 'Kas Operasional', 'Aset', 'Kredit'),
(2, 'Bank BCA Rengkuhan', 'Aset Lancar', 'Debit'),
(3, 'Pendapatan Kontribusi Volunteer', 'Pendapatan', 'Kredit'),
(4, 'Pendapatan Donasi', 'Pendapatan', 'Kredit'),
(5, 'Beban Logistik & Konsumsi', 'Beban', 'Debit'),
(6, 'Beban Transportasi & Akomodasi', 'Beban', 'Debit'),
(7, 'Kas Danusan', 'Aset', 'Debit'),
(8, 'Perlengkapan Acara', 'Aset', 'Debit');

-- --------------------------------------------------------

--
-- Table structure for table `detail_rab`
--

CREATE TABLE `detail_rab` (
  `ID_Detail_RAB` int(10) UNSIGNED NOT NULL,
  `ID_RAB` int(10) UNSIGNED NOT NULL,
  `ID_Akun` int(10) UNSIGNED DEFAULT NULL,
  `Nama_Kebutuhan` varchar(150) NOT NULL,
  `Harga_Satuan` decimal(15,2) NOT NULL,
  `Kuantitas` int(10) UNSIGNED NOT NULL,
  `Sub_Total` decimal(17,2) GENERATED ALWAYS AS (`Harga_Satuan` * `Kuantitas`) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_rab`
--

INSERT INTO `detail_rab` (`ID_Detail_RAB`, `ID_RAB`, `ID_Akun`, `Nama_Kebutuhan`, `Harga_Satuan`, `Kuantitas`) VALUES
(1, 1, NULL, 'Paket Modul Belajar Siswa', 25000.00, 50),
(2, 1, NULL, 'Konsumsi & Snack Panitia/Volunteer', 20000.00, 35),
(3, 1, NULL, 'Sewa Kendaraan Operasional', 350000.00, 2),
(4, 3, 5, 'Konsumsi & Snack Volunteer (20 pax)', 25000.00, 20),
(5, 3, 1, 'Paket Modul & Lembar Kerja Siswa', 15000.00, 40),
(6, 3, 1, 'Alat Tulis & Crayon Mewarnai', 12000.00, 20),
(7, 3, 6, 'Sewa Kendaraan & Transport Operasional', 350000.00, 1),
(8, 3, 5, 'Kotak P3K & Sanitasi Kegiatan', 75000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jenis_transaksi_lain`
--

CREATE TABLE `jenis_transaksi_lain` (
  `ID_Jenis_Transaksi_Lain` int(10) UNSIGNED NOT NULL,
  `ID_Mandala` int(10) UNSIGNED NOT NULL,
  `Tipe` varchar(20) NOT NULL,
  `Nama` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_transaksi_lain`
--

INSERT INTO `jenis_transaksi_lain` (`ID_Jenis_Transaksi_Lain`, `ID_Mandala`, `Tipe`, `Nama`, `created_at`, `updated_at`) VALUES
(1, 2, 'pengeluaran', 'Danusan', '2026-12-05 04:11:39', '2026-12-05 04:11:39');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jurnal_umum`
--

CREATE TABLE `jurnal_umum` (
  `ID_Jurnal_Umum` int(10) UNSIGNED NOT NULL,
  `ID_Pembayaran` int(10) UNSIGNED NOT NULL,
  `ID_Akun` int(10) UNSIGNED NOT NULL,
  `Nominal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `ID_Kegiatan` int(10) UNSIGNED NOT NULL,
  `ID_Mandala` int(10) UNSIGNED NOT NULL,
  `Nama_Kegiatan` varchar(150) NOT NULL,
  `Kategori` varchar(50) NOT NULL DEFAULT 'Pendidikan',
  `Tanggal_Kegiatan` date NOT NULL,
  `Lokasi` varchar(100) NOT NULL DEFAULT 'Semarang',
  `Waktu` varchar(50) NOT NULL DEFAULT '09.00 - 12.00 WIB',
  `Penyelenggara` varchar(100) NOT NULL DEFAULT 'Ranah Rengkuh',
  `Kuota` int(10) UNSIGNED NOT NULL,
  `Biaya` decimal(15,2) NOT NULL DEFAULT 50000.00,
  `Deskripsi` text DEFAULT NULL,
  `Tujuan` text DEFAULT NULL,
  `Aktivitas` text DEFAULT NULL,
  `Persyaratan` text DEFAULT NULL,
  `Perlengkapan` text DEFAULT NULL,
  `Foto_Kegiatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`ID_Kegiatan`, `ID_Mandala`, `Nama_Kegiatan`, `Kategori`, `Tanggal_Kegiatan`, `Lokasi`, `Waktu`, `Penyelenggara`, `Kuota`, `Biaya`, `Deskripsi`, `Tujuan`, `Aktivitas`, `Persyaratan`, `Perlengkapan`, `Foto_Kegiatan`) VALUES
(1, 2, 'Rengkuh Desa: Mengajar & Berbagi Inspirasi', 'Pendidikan', '2026-12-07', 'Semarang', '09.00 - 12.00 WIB', 'Ranah Rengkuh', 25, 50000.00, 'Program pengabdian masyarakat di Desa Sukamaju, mencakup sesi mengajar kreatif anak usia SD, workshop literasi digital sederhana, dan pembagian perlengkapan belajar.', NULL, NULL, NULL, NULL, NULL),
(2, 2, 'Peduli Alam: Tanam 500 Mangrove Pesisir', 'Pendidikan', '2026-12-21', 'Semarang', '09.00 - 12.00 WIB', 'Ranah Rengkuh', 40, 50000.00, 'Aksi nyata pelestarian lingkungan pesisir pantai utara dengan penanaman 500 bibit mangrove bersama komunitas pegiat lingkungan dan pemuda setempat.', NULL, NULL, NULL, NULL, NULL),
(3, 1, 'Dapur Sehat Rengkuhan: Nutrisi untuk Lansia', 'Pendidikan', '2027-01-02', 'Semarang', '09.00 - 12.00 WIB', 'Ranah Rengkuh', 20, 50000.00, 'Pendistribusian makanan bergizi dan pemeriksaan kesehatan dasar gratis bagi lansia di perkampungan pinggiran kota.', NULL, NULL, NULL, NULL, NULL),
(4, 2, 'Ruang Rimbun: \"Menanam Bersama, Merawat Kebersamaan\"', 'Pendidikan', '2027-01-01', 'Semarang', '09.00 - 12.00 WIB', 'Ranah Rengkuh', 15, 50000.00, 'Pada kegiatan ini bla bla bla bla\r\n📍 Teras Lembang Agrowisata, Kab. Bandung Barat\r\n🗓️ Sabtu, 01 Januari 2027\r\n⏰ 09.00 WIB – selesai', NULL, NULL, NULL, NULL, 'kegiatan/LsNWTcZhOn0MukMnNuSTb4CO3g1jqwFdm66CF8ij.png'),
(5, 2, 'Anak baik', 'Pendidikan', '2026-12-26', 'Gotham City', '09.00 - 12.00 WIB', 'Ranah Rengkuh', 19, 50000.00, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 2, 'Kegiatan kegiatan', 'Pendidikan', '2026-12-23', 'Bandung', '09.00 - 12.00 WIB', 'Ranah Rengkuh', 1, 50000.00, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mandala`
--

CREATE TABLE `mandala` (
  `ID_Mandala` int(10) UNSIGNED NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Jabatan` varchar(100) DEFAULT NULL,
  `No_Telpon` varchar(20) DEFAULT NULL,
  `Foto_Profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mandala`
--

INSERT INTO `mandala` (`ID_Mandala`, `Nama`, `Email`, `Password`, `Jabatan`, `No_Telpon`, `Foto_Profil`) VALUES
(1, 'Admin Ranah Rengkuh', 'admin@rengkuhan.org', '$2y$12$XvatR2wskR2Q4K9SgxoD4.SAGBdWhJkTnMjT/.jthrirG9Z/boAqu', 'Administrator', '081234567890', NULL),
(2, 'Mandala', 'pengurus@rengkuhan.org', '$2y$12$bHk3lZkShqm/SDTUmJgZs.Tuutlpz74wx2k86BQkwUOEomnp1qSNC', 'Pengurus', '082198765432', 'profil/mandala/EEnndWol24b4EqN8XrHCiknrXWifI5v9xnFKqZeI.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `mandala_invitations`
--

CREATE TABLE `mandala_invitations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code_hash` varchar(64) NOT NULL,
  `created_by_mandala` int(10) UNSIGNED NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `used_by_mandala` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_17_031757_create_mandala_invitations_table', 1),
(5, '2026_11_23_000001_create_rengkuhan_core_tables', 2),
(6, '2026_11_23_000002_add_foto_kegiatan_to_kegiatan_table', 3),
(7, '2026_11_23_000003_add_figma_details_to_kegiatan_and_pendaftaran', 4),
(8, '2026_11_28_000001_add_id_akun_to_detail_rab_table', 5),
(9, '2026_12_02_180651_add_midtrans_columns_to_pembayaran_table', 6),
(10, '2026_12_05_062739_create_transaksi_lain_table', 7),
(11, '2026_12_05_073511_add_foto_profil_and_create_notifikasi_table', 8),
(12, '2026_12_05_105742_add_item_details_and_transaction_types_to_transaksi_lain_table', 9),
(13, '2026_12_05_111546_create_transaksi_lain_items_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `ID_Notifikasi` int(10) UNSIGNED NOT NULL,
  `Penerima_Tipe` varchar(20) NOT NULL,
  `Penerima_ID` int(10) UNSIGNED NOT NULL,
  `Kunci_Unik` varchar(100) NOT NULL,
  `Judul` varchar(150) NOT NULL,
  `Pesan` text NOT NULL,
  `URL` varchar(255) NOT NULL,
  `Dibaca_Pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`ID_Notifikasi`, `Penerima_Tipe`, `Penerima_ID`, `Kunci_Unik`, `Judul`, `Pesan`, `URL`, `Dibaca_Pada`, `created_at`, `updated_at`) VALUES
(1, 'volunteer', 2, 'kegiatan-5', 'Kegiatan baru', 'Anak baik telah ditambahkan.', '/dashboard/volunteer/kegiatan/5', NULL, '2026-12-05 01:20:41', '2026-12-05 01:20:41'),
(2, 'volunteer', 3, 'kegiatan-5', 'Kegiatan baru', 'Anak baik telah ditambahkan.', '/dashboard/volunteer/kegiatan/5', NULL, '2026-12-05 01:20:41', '2026-12-05 01:20:41'),
(3, 'volunteer', 4, 'kegiatan-5', 'Kegiatan baru', 'Anak baik telah ditambahkan.', '/dashboard/volunteer/kegiatan/5', '2026-12-05 01:21:31', '2026-12-05 01:20:41', '2026-12-05 01:21:31'),
(4, 'volunteer', 1, 'kegiatan-5', 'Kegiatan baru', 'Anak baik telah ditambahkan.', '/dashboard/volunteer/kegiatan/5', NULL, '2026-12-05 01:20:41', '2026-12-05 01:20:41'),
(5, 'mandala', 1, 'pembayaran-10', 'Pembayaran volunteer berhasil', 'Raihan Putra telah menyelesaikan pembayaran.', '/dashboard/pengurus/rekap-pembayaran', NULL, '2026-12-05 01:22:15', '2026-12-05 01:22:15'),
(6, 'volunteer', 2, 'kegiatan-6', 'Kegiatan baru', 'Kegiatan kegiatan telah ditambahkan.', '/dashboard/volunteer/kegiatan/6', NULL, '2026-12-05 01:23:38', '2026-12-05 01:23:38'),
(7, 'volunteer', 3, 'kegiatan-6', 'Kegiatan baru', 'Kegiatan kegiatan telah ditambahkan.', '/dashboard/volunteer/kegiatan/6', NULL, '2026-12-05 01:23:38', '2026-12-05 01:23:38'),
(8, 'volunteer', 4, 'kegiatan-6', 'Kegiatan baru', 'Kegiatan kegiatan telah ditambahkan.', '/dashboard/volunteer/kegiatan/6', NULL, '2026-12-05 01:23:38', '2026-12-05 01:23:38'),
(9, 'volunteer', 1, 'kegiatan-6', 'Kegiatan baru', 'Kegiatan kegiatan telah ditambahkan.', '/dashboard/volunteer/kegiatan/6', NULL, '2026-12-05 01:23:38', '2026-12-05 01:23:38'),
(10, 'mandala', 2, 'pembayaran-11', 'Pembayaran volunteer berhasil', 'Raihan Putra telah menyelesaikan pembayaran.', '/dashboard/pengurus/rekap-pembayaran', '2026-12-05 01:33:47', '2026-12-05 01:33:06', '2026-12-05 01:33:47'),
(11, 'mandala', 2, 'pembayaran-9', 'Pembayaran volunteer berhasil', 'Raihan Putra telah menyelesaikan pembayaran.', '/dashboard/pengurus/rekap-pembayaran', NULL, '2026-12-05 02:26:15', '2026-12-05 02:26:15'),
(12, 'mandala', 2, 'pembayaran-3', 'Pembayaran volunteer berhasil', 'Firza Miftahul Ahyar telah menyelesaikan pembayaran.', '/dashboard/pengurus/rekap-pembayaran', NULL, '2026-12-05 04:55:20', '2026-12-05 04:55:20');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `ID_Pembayaran` int(10) UNSIGNED NOT NULL,
  `ID_Pendaftaran` int(10) UNSIGNED NOT NULL,
  `Order_ID` varchar(100) DEFAULT NULL,
  `Snap_Token` varchar(255) DEFAULT NULL,
  `Midtrans_Transaction_ID` varchar(100) DEFAULT NULL,
  `Nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `Metode_Pembayaran` varchar(50) DEFAULT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Menunggu',
  `Waktu_Bayar` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`ID_Pembayaran`, `ID_Pendaftaran`, `Order_ID`, `Snap_Token`, `Midtrans_Transaction_ID`, `Nominal`, `Metode_Pembayaran`, `Status`, `Waktu_Bayar`) VALUES
(1, 1, NULL, NULL, NULL, 50000.00, 'QRIS', 'Lunas', NULL),
(2, 2, NULL, NULL, NULL, 50000.00, 'Transfer Bank BCA', 'Menunggu Verifikasi', NULL),
(3, 3, 'AKSIARA-3-20261205115455-LOI3', '8a7a4fba-d5a5-44d5-ba5e-514ff8af0b4d', 'bb772382-5738-48cb-8978-6e563357a659', 50000.00, 'QRIS', 'Lunas', '2026-12-05 11:55:14'),
(4, 4, NULL, NULL, NULL, 50000.00, 'Virtual Account', 'Lunas', NULL),
(5, 5, NULL, NULL, NULL, 50000.00, 'QRIS', 'Lunas', NULL),
(6, 6, NULL, NULL, NULL, 50000.00, 'QRIS', 'Lunas', NULL),
(7, 7, 'AKSIARA-7-20261202182437-GJUQ', '8d2f04c4-9765-48d5-8a60-c6a1fc661cd8', '4965a8a2-bc0d-4661-98c7-a0127a5dd151', 50000.00, 'QRIS', 'Lunas', '2026-12-02 18:26:29'),
(8, 8, 'AKSIARA-8-20261203011708-HLAA', '3cc0b07b-51ff-4eb9-8b0b-7c6d65e6462a', '05bca052-afcc-4986-b0df-a5115a194226', 50000.00, 'QRIS', 'Lunas', '2026-12-03 01:18:02'),
(9, 9, 'AKSIARA-9-20261205045033-RBU0', 'f44ed4d1-2fe5-40e1-a950-9b969dc4de6b', '6eeb42bd-b234-4bf7-b401-1bd3cc4c8de2', 50000.00, 'QRIS', 'Lunas', '2026-12-05 04:51:21'),
(10, 10, 'AKSIARA-10-20261205082149-CXGP', 'd40bdf43-e780-4e31-82e9-14de8c54f343', 'da0d9a6d-2357-4b6b-8ce2-643097a97185', 50000.00, 'QRIS', 'Lunas', '2026-12-05 08:22:08'),
(11, 11, 'AKSIARA-11-20261205083213-VWTD', 'c11666d3-bbf8-421b-982b-ca96cabd60b0', 'b8e73823-1d00-471f-8a3f-d4c8437bbd26', 50000.00, 'Kredivo', 'Lunas', '2026-12-05 08:32:48');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `ID_Pendaftaran` int(10) UNSIGNED NOT NULL,
  `ID_Volunteer` int(10) UNSIGNED NOT NULL,
  `ID_Kegiatan` int(10) UNSIGNED NOT NULL,
  `Tanggal_Pendaftaran` date NOT NULL,
  `Alamat` text DEFAULT NULL,
  `Motivasi` text DEFAULT NULL,
  `Pengalaman` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`ID_Pendaftaran`, `ID_Volunteer`, `ID_Kegiatan`, `Tanggal_Pendaftaran`, `Alamat`, `Motivasi`, `Pengalaman`) VALUES
(1, 1, 1, '2026-11-21', NULL, NULL, NULL),
(2, 2, 1, '2026-11-22', NULL, NULL, NULL),
(3, 1, 2, '2026-11-23', NULL, NULL, NULL),
(4, 1, 3, '2026-11-23', NULL, NULL, NULL),
(5, 3, 4, '2026-11-23', 'Semarang, Jawa Tengah', 'Saya Febi Ingin berbagi ilmu dan mendampingi adik-adik binaan dengan penuh sukacita.', 'Belum ada pengalaman volunteer / Pernah ikut aksi lingkungan'),
(6, 3, 2, '2026-11-28', 'Semarang, Jawa Tengah', 'Ingin berbagi ilmu dan mendampingi adik-adik binaan dengan penuh sukacita.', 'Belum ada pengalaman volunteer / Pernah ikut aksi lingkungan'),
(7, 1, 4, '2026-12-02', 'Semarang, Jawa Tengah', 'Ingin berbagi ilmu dan mendampingi adik-adik binaan dengan penuh sukacita.', 'Belum ada pengalaman volunteer / Pernah ikut aksi lingkungan'),
(8, 4, 4, '2026-12-03', 'Semarang, Jawa Tengah', 'pengen ikut aja', 'belum'),
(9, 4, 2, '2026-12-05', 'Semarang, Jawa Tengah', 'Ingin berbagi ilmu dan mendampingi adik-adik binaan dengan penuh sukacita.', 'Belum ada pengalaman volunteer / Pernah ikut aksi lingkungan'),
(10, 4, 3, '2026-12-05', 'Semarang, Jawa Tengah', 'Ingin berbagi ilmu dan mendampingi adik-adik binaan dengan penuh sukacita.', 'Belum ada pengalaman volunteer / Pernah ikut aksi lingkungan'),
(11, 4, 5, '2026-12-05', 'Semarang, Jawa Tengah', 'Ingin berbagi ilmu dan mendampingi adik-adik binaan dengan penuh sukacita.', 'Belum ada pengalaman volunteer / Pernah ikut aksi lingkungan');

-- --------------------------------------------------------

--
-- Table structure for table `rab`
--

CREATE TABLE `rab` (
  `ID_RAB` int(10) UNSIGNED NOT NULL,
  `ID_Kegiatan` int(10) UNSIGNED NOT NULL,
  `Tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rab`
--

INSERT INTO `rab` (`ID_RAB`, `ID_Kegiatan`, `Tanggal`) VALUES
(1, 1, '2026-11-23'),
(2, 4, '2026-11-23'),
(3, 3, '2026-12-02'),
(4, 5, '2026-12-05'),
(5, 6, '2026-12-05');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0N6W5hVaR2T2azl2d7sQRiAoQF9yIJTxe75mo8VR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaazM1WlNlWlh4SFlDNXluNUQ3ZEF1T1RwR1R3OVZaeVkzWkFvODZZIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luXC9tYW5kYWxhIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796464446),
('4K6AVg3Q1ZAVCzAKnFUXHp2u0fCZsLkey9syaQt0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJrdGp4RWtLNmU4UkxCR1VrTFZLTUxyR1JOWkk0eUVVNWg2UVlrSUpGIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZFwvcGVuZ3VydXMiLCJyb3V0ZSI6InBlbmd1cnVzLmRhc2hib2FyZCJ9LCJhdXRoX3JvbGUiOiJtYW5kYWxhIiwiYXV0aF9pZCI6MiwiYXV0aF9uYW1lIjoiTWFuZGFsYSIsImF1dGhfZW1haWwiOiJwZW5ndXJ1c0ByZW5na3VoYW4ub3JnIiwiYXV0aF9qYWJhdGFuIjoiUGVuZ3VydXMifQ==', 1796471770),
('oDRQs5PJGTRIH4mU71jEcDxmessRYe0YeAVTkRwz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ6NlRGbGExUWRkTGgyMk1ZWjB4bXBLUk5RU3NlazNiSzQ5djlzMEFzIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luXC9tYW5kYWxhIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796471731),
('pokP9hRPW6AxH0kQDnQESvShGqbRRAh4AgF94Q0p', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJheTRmeldvWXRRTmNMdXNmNTlpb001Yk5LenJSa29EUVRwRTVrMUF4IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luXC9tYW5kYWxhIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796465505),
('UVQ6HwgLvCICuWGlKWvjROwQ3afzlmgcDLoEQNXA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDM1dCNTB0eWlCdFNZU1lLdndJbEtzWG9nUmt5MnhjbVlUNVpERDdEIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luXC92b2x1bnRlZXIiLCJyb3V0ZSI6ImxvZ2luIn19', 1796471674),
('XLVLWtcONbn92tRAHIsEIEqkUR6mNHwxTEClg6Ut', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIwN1lQQjRIcXZ5MUNOYXV5TW1JNm01N1RyZ0pYMjFQQlNmZjQzb0VXIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luXC92b2x1bnRlZXIiLCJyb3V0ZSI6ImxvZ2luIn19', 1796465471);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_lain`
--

CREATE TABLE `transaksi_lain` (
  `ID_Transaksi_Lain` int(10) UNSIGNED NOT NULL,
  `ID_Mandala` int(10) UNSIGNED NOT NULL,
  `ID_Akun` int(10) UNSIGNED NOT NULL,
  `Tanggal` date NOT NULL,
  `Tipe` varchar(20) NOT NULL,
  `Jenis` varchar(50) NOT NULL,
  `Nama_Barang` varchar(150) DEFAULT NULL,
  `Harga_Barang` decimal(15,2) DEFAULT NULL,
  `Qty` int(10) UNSIGNED DEFAULT NULL,
  `Posisi` varchar(20) NOT NULL,
  `Nominal` decimal(15,2) NOT NULL,
  `Deskripsi` text DEFAULT NULL,
  `Bukti_Nota` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_lain`
--

INSERT INTO `transaksi_lain` (`ID_Transaksi_Lain`, `ID_Mandala`, `ID_Akun`, `Tanggal`, `Tipe`, `Jenis`, `Nama_Barang`, `Harga_Barang`, `Qty`, `Posisi`, `Nominal`, `Deskripsi`, `Bukti_Nota`) VALUES
(1, 2, 1, '2026-12-05', 'pemasukan', 'Pendapatan Donasi', NULL, NULL, NULL, 'Debit', 100000.00, 'donasi dari febi ganteng', 'transaksi-lain/9OfqHmpmLwrWTVMzlp20Pefy3HvQmvljbMsRZ5Ap.jpg'),
(2, 2, 4, '2026-12-05', 'pengeluaran', 'Pengeluaran Donasi', NULL, NULL, NULL, 'Kredit', 25000.00, 'pengeluaran, sisanya dikorupsi febi', 'transaksi-lain/rr0CsBMrbYCvKM25t7c3cYaxWfQoCCXfBSUmpjBx.jpg'),
(3, 2, 1, '2026-12-05', 'pemasukan', 'Pendapatan Donasi', NULL, NULL, NULL, 'Debit', 200000.00, NULL, 'transaksi-lain/rlSMK2Pu81ssNNcJFW64JtGl58pVdGZB1ogz1Qvh.jpg'),
(4, 2, 4, '2026-12-05', 'pengeluaran', 'Acara', 'Risol', 7000.00, 26, 'Kredit', 182000.00, 'Pengeluaran Risol', 'transaksi-lain/mk3jhzKuuP3RXk2lGHx9PspWR3ApGLYS1m6zhs29.jpg'),
(5, 2, 4, '2026-12-05', 'pengeluaran', 'Acara', 'Risol', 7000.00, 26, 'Kredit', 202000.00, 'basreng risol', 'transaksi-lain/qFp0kFoDO5yDluhThdUPkukhow63lxVlvqBIDycw.jpg'),
(6, 2, 4, '2026-12-05', 'pengeluaran', 'Acara', 'Risol', 7000.00, 26, 'Kredit', 202000.00, 'basreng risol', 'transaksi-lain/cfI2l60xvf6DDhuTxifIuJesVNoHVzmyi3arCnow.jpg'),
(7, 2, 4, '2026-12-05', 'pengeluaran', 'Acara', 'Risol', 7000.00, 26, 'Kredit', 202000.00, 'Risol Basreng', 'transaksi-lain/ghd6QIFatKcveyTHPJKbFAnTNyHz3XTR77IA9UQ0.jpg'),
(8, 2, 4, '2026-12-05', 'pengeluaran', 'Acara', 'Barang 1', 20000.00, 11, 'Kredit', 310000.00, 'Barang', 'transaksi-lain/zj5NkXT6HsGyPhHyMvnemJaI3ykkidFVqxZcdg6k.jpg'),
(9, 2, 1, '2026-12-05', 'pengeluaran', 'Acara', 'balon', 2000.00, 100, 'Kredit', 200000.00, NULL, 'transaksi-lain/GnmdaKkz59ORvfNkSXVNFOxuLqnfFrh6Eabd3Qus.jpg'),
(10, 2, 7, '2026-12-05', 'pemasukan', 'Pendapatan Donasi', NULL, NULL, NULL, 'Debit', 10000.00, NULL, 'transaksi-lain/BuWeQjPVMigKiqROM91OYFL8wnN350P5xgDAFlFO.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_lain_items`
--

CREATE TABLE `transaksi_lain_items` (
  `ID_Transaksi_Lain_Item` int(10) UNSIGNED NOT NULL,
  `ID_Transaksi_Lain` int(10) UNSIGNED NOT NULL,
  `Nama_Barang` varchar(150) NOT NULL,
  `Harga_Barang` decimal(15,2) NOT NULL,
  `Qty` int(10) UNSIGNED NOT NULL,
  `Total` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_lain_items`
--

INSERT INTO `transaksi_lain_items` (`ID_Transaksi_Lain_Item`, `ID_Transaksi_Lain`, `Nama_Barang`, `Harga_Barang`, `Qty`, `Total`) VALUES
(1, 5, 'Risol', 7000.00, 26, 182000.00),
(2, 5, 'Basreng', 10000.00, 2, 20000.00),
(3, 6, 'Risol', 7000.00, 26, 182000.00),
(4, 6, 'Basreng', 10000.00, 2, 20000.00),
(5, 7, 'Risol', 7000.00, 26, 182000.00),
(6, 7, 'Basreng', 10000.00, 2, 20000.00),
(7, 8, 'Barang 1', 20000.00, 11, 220000.00),
(8, 8, 'Barang 2', 10000.00, 9, 90000.00),
(9, 9, 'balon', 2000.00, 100, 200000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_total_anggaran_rab`
-- (See below for the actual view)
--
CREATE TABLE `view_total_anggaran_rab` (
`ID_RAB` int(10) unsigned
,`ID_Kegiatan` int(10) unsigned
,`Tanggal` date
,`Total_Anggaran` decimal(39,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `volunteer`
--

CREATE TABLE `volunteer` (
  `ID_Volunteer` int(10) UNSIGNED NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `No_Telpon` varchar(20) DEFAULT NULL,
  `Email` varchar(150) NOT NULL,
  `Foto_Profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteer`
--

INSERT INTO `volunteer` (`ID_Volunteer`, `Nama`, `Password`, `No_Telpon`, `Email`, `Foto_Profil`) VALUES
(1, 'Firza Miftahul Ahyar', '$2y$12$qNHjpLhpY4ALZ8lle1iG7eyenIFvZQ6AELGpK6NSgPMdmg4RZ.YGS', '082126136875', 'volunteer@rengkuhan.org', NULL),
(2, 'Anisa Dian', '$2y$12$ZI/.NREEnNjzH3xvvq7a4e8VYj.vtaynfRGaeQlKilRVm4zXrOtVu', '081399887766', 'anisa@gmail.com', NULL),
(3, 'Febi Gustian', '$2y$12$s9vsf/HO3nCvWMYLoLcT/OKsThE5k9TMoadgPUbmSpyqTDO.eklUu', '080012341234', 'febi123@gmail.com', NULL),
(4, 'Raihan Putra', '$2y$12$AiQKPrt/FowqwRUjwH3Xru0XK/CuLofHriNX8lwAQm12eE2w5HMLW', '081285109886', 'raihan@gmail.com', 'profil/volunteer/XX0gg4pF3FC3DSMwMAsz4AWxECLYNpDhkt4js6eT.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `coa`
--
ALTER TABLE `coa`
  ADD PRIMARY KEY (`ID_Akun`);

--
-- Indexes for table `detail_rab`
--
ALTER TABLE `detail_rab`
  ADD PRIMARY KEY (`ID_Detail_RAB`),
  ADD KEY `idx_detail_rab` (`ID_RAB`),
  ADD KEY `detail_rab_id_akun_foreign` (`ID_Akun`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jenis_transaksi_lain`
--
ALTER TABLE `jenis_transaksi_lain`
  ADD PRIMARY KEY (`ID_Jenis_Transaksi_Lain`),
  ADD UNIQUE KEY `jenis_transaksi_lain_id_mandala_tipe_nama_unique` (`ID_Mandala`,`Tipe`,`Nama`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  ADD PRIMARY KEY (`ID_Jurnal_Umum`),
  ADD KEY `idx_jurnal_pembayaran` (`ID_Pembayaran`),
  ADD KEY `idx_jurnal_akun` (`ID_Akun`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`ID_Kegiatan`),
  ADD KEY `idx_kegiatan_mandala` (`ID_Mandala`);

--
-- Indexes for table `mandala`
--
ALTER TABLE `mandala`
  ADD PRIMARY KEY (`ID_Mandala`),
  ADD UNIQUE KEY `uq_mandala_email` (`Email`);

--
-- Indexes for table `mandala_invitations`
--
ALTER TABLE `mandala_invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mandala_invitations_code_hash_unique` (`code_hash`),
  ADD KEY `mandala_invitations_created_by_mandala_foreign` (`created_by_mandala`),
  ADD KEY `mandala_invitations_used_by_mandala_foreign` (`used_by_mandala`),
  ADD KEY `mandala_invitations_expires_at_index` (`expires_at`),
  ADD KEY `mandala_invitations_used_at_index` (`used_at`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`ID_Notifikasi`),
  ADD UNIQUE KEY `notifikasi_penerima_tipe_penerima_id_kunci_unik_unique` (`Penerima_Tipe`,`Penerima_ID`,`Kunci_Unik`),
  ADD KEY `notifikasi_penerima_tipe_penerima_id_created_at_index` (`Penerima_Tipe`,`Penerima_ID`,`created_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`ID_Pembayaran`),
  ADD UNIQUE KEY `pembayaran_order_id_unique` (`Order_ID`),
  ADD KEY `idx_pembayaran_pendaftaran` (`ID_Pendaftaran`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`ID_Pendaftaran`),
  ADD KEY `idx_pendaftaran_volunteer` (`ID_Volunteer`),
  ADD KEY `idx_pendaftaran_kegiatan` (`ID_Kegiatan`);

--
-- Indexes for table `rab`
--
ALTER TABLE `rab`
  ADD PRIMARY KEY (`ID_RAB`),
  ADD UNIQUE KEY `uq_rab_kegiatan` (`ID_Kegiatan`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transaksi_lain`
--
ALTER TABLE `transaksi_lain`
  ADD PRIMARY KEY (`ID_Transaksi_Lain`),
  ADD KEY `transaksi_lain_id_akun_foreign` (`ID_Akun`),
  ADD KEY `transaksi_lain_id_mandala_tanggal_index` (`ID_Mandala`,`Tanggal`);

--
-- Indexes for table `transaksi_lain_items`
--
ALTER TABLE `transaksi_lain_items`
  ADD PRIMARY KEY (`ID_Transaksi_Lain_Item`),
  ADD KEY `transaksi_lain_items_id_transaksi_lain_foreign` (`ID_Transaksi_Lain`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `volunteer`
--
ALTER TABLE `volunteer`
  ADD PRIMARY KEY (`ID_Volunteer`),
  ADD UNIQUE KEY `uq_volunteer_email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `coa`
--
ALTER TABLE `coa`
  MODIFY `ID_Akun` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `detail_rab`
--
ALTER TABLE `detail_rab`
  MODIFY `ID_Detail_RAB` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jenis_transaksi_lain`
--
ALTER TABLE `jenis_transaksi_lain`
  MODIFY `ID_Jenis_Transaksi_Lain` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  MODIFY `ID_Jurnal_Umum` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `ID_Kegiatan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mandala`
--
ALTER TABLE `mandala`
  MODIFY `ID_Mandala` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mandala_invitations`
--
ALTER TABLE `mandala_invitations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `ID_Notifikasi` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `ID_Pembayaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `ID_Pendaftaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `rab`
--
ALTER TABLE `rab`
  MODIFY `ID_RAB` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaksi_lain`
--
ALTER TABLE `transaksi_lain`
  MODIFY `ID_Transaksi_Lain` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transaksi_lain_items`
--
ALTER TABLE `transaksi_lain_items`
  MODIFY `ID_Transaksi_Lain_Item` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `volunteer`
--
ALTER TABLE `volunteer`
  MODIFY `ID_Volunteer` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `view_total_anggaran_rab`
--
DROP TABLE IF EXISTS `view_total_anggaran_rab`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_total_anggaran_rab`  AS SELECT `r`.`ID_RAB` AS `ID_RAB`, `r`.`ID_Kegiatan` AS `ID_Kegiatan`, `r`.`Tanggal` AS `Tanggal`, coalesce(sum(`d`.`Sub_Total`),0.00) AS `Total_Anggaran` FROM (`rab` `r` left join `detail_rab` `d` on(`r`.`ID_RAB` = `d`.`ID_RAB`)) GROUP BY `r`.`ID_RAB`, `r`.`ID_Kegiatan`, `r`.`Tanggal` ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_rab`
--
ALTER TABLE `detail_rab`
  ADD CONSTRAINT `detail_rab_id_akun_foreign` FOREIGN KEY (`ID_Akun`) REFERENCES `coa` (`ID_Akun`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_detail_rab_rab` FOREIGN KEY (`ID_RAB`) REFERENCES `rab` (`ID_RAB`) ON UPDATE CASCADE;

--
-- Constraints for table `jenis_transaksi_lain`
--
ALTER TABLE `jenis_transaksi_lain`
  ADD CONSTRAINT `jenis_transaksi_lain_id_mandala_foreign` FOREIGN KEY (`ID_Mandala`) REFERENCES `mandala` (`ID_Mandala`) ON DELETE CASCADE;

--
-- Constraints for table `jurnal_umum`
--
ALTER TABLE `jurnal_umum`
  ADD CONSTRAINT `fk_jurnal_coa` FOREIGN KEY (`ID_Akun`) REFERENCES `coa` (`ID_Akun`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jurnal_pembayaran` FOREIGN KEY (`ID_Pembayaran`) REFERENCES `pembayaran` (`ID_Pembayaran`) ON UPDATE CASCADE;

--
-- Constraints for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `fk_kegiatan_mandala` FOREIGN KEY (`ID_Mandala`) REFERENCES `mandala` (`ID_Mandala`) ON UPDATE CASCADE;

--
-- Constraints for table `mandala_invitations`
--
ALTER TABLE `mandala_invitations`
  ADD CONSTRAINT `mandala_invitations_created_by_mandala_foreign` FOREIGN KEY (`created_by_mandala`) REFERENCES `mandala` (`ID_Mandala`) ON DELETE CASCADE,
  ADD CONSTRAINT `mandala_invitations_used_by_mandala_foreign` FOREIGN KEY (`used_by_mandala`) REFERENCES `mandala` (`ID_Mandala`) ON DELETE SET NULL;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pendaftaran` FOREIGN KEY (`ID_Pendaftaran`) REFERENCES `pendaftaran` (`ID_Pendaftaran`) ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `fk_pendaftaran_kegiatan` FOREIGN KEY (`ID_Kegiatan`) REFERENCES `kegiatan` (`ID_Kegiatan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pendaftaran_volunteer` FOREIGN KEY (`ID_Volunteer`) REFERENCES `volunteer` (`ID_Volunteer`) ON UPDATE CASCADE;

--
-- Constraints for table `rab`
--
ALTER TABLE `rab`
  ADD CONSTRAINT `fk_rab_kegiatan` FOREIGN KEY (`ID_Kegiatan`) REFERENCES `kegiatan` (`ID_Kegiatan`) ON UPDATE CASCADE;

--
-- Constraints for table `transaksi_lain`
--
ALTER TABLE `transaksi_lain`
  ADD CONSTRAINT `transaksi_lain_id_akun_foreign` FOREIGN KEY (`ID_Akun`) REFERENCES `coa` (`ID_Akun`),
  ADD CONSTRAINT `transaksi_lain_id_mandala_foreign` FOREIGN KEY (`ID_Mandala`) REFERENCES `mandala` (`ID_Mandala`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_lain_items`
--
ALTER TABLE `transaksi_lain_items`
  ADD CONSTRAINT `transaksi_lain_items_id_transaksi_lain_foreign` FOREIGN KEY (`ID_Transaksi_Lain`) REFERENCES `transaksi_lain` (`ID_Transaksi_Lain`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
