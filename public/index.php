<?php


define('BASE_PATH', dirname(__DIR__));
define('BASE_URL',  '/mvc/public/index.php');   

date_default_timezone_set('America/Mexico_City');


require BASE_PATH . '/config/database.php';
require BASE_PATH . '/core/Database.php';
require BASE_PATH . '/core/Model.php';
require BASE_PATH . '/core/Controller.php';
require BASE_PATH . '/core/Router.php';


foreach (glob(BASE_PATH . '/app/models/*.php') as $model) {
    require_once $model;
}


Router::dispatch();
