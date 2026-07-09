<?php

use App\Router;

require_once __DIR__ . '/vendor/autoload.php';

define('WEBROOT', ''); // ou '/lavosmart/phpWeb' si le projet n'est pas a la racine du serveur web

Router::run();