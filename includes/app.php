<?php

// 1. Cargar el Autoload de Composer PRIMERO para tener acceso a Dotenv
require __DIR__ . '/../vendor/autoload.php';

// 2. Inicializar Dotenv de forma segura para rellenar la superglobal $_ENV
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad();

// 3. Cargar las funciones y la base de datos (que ya podrá leer $_ENV sin problemas)
require 'funciones.php';
require 'database.php';

// Conectarnos a la base de datos en el modelo principal
use Model\ActiveRecord;
ActiveRecord::setDB($db);
