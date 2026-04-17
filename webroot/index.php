<?php
/**
 * Front controller for CakePHP 2.
 */

if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}

define('ROOT', dirname(__DIR__));
define('APP_DIR', 'app');
define('WEBROOT_DIR', 'webroot');
define('WWW_ROOT', __DIR__ . DS);
define('APP', ROOT . DS . APP_DIR . DS);
define('CAKE_CORE_INCLUDE_PATH', ROOT . DS . 'vendor' . DS . 'cakephp' . DS . 'cakephp' . DS . 'lib');

if (!include CAKE_CORE_INCLUDE_PATH . DS . 'Cake' . DS . 'bootstrap.php') {
    $error = "CakePHP core could not be found.\n";
    $error .= "Install dependencies with composer for CakePHP 2.\n";
    trigger_error($error, E_USER_ERROR);
}

App::uses('Dispatcher', 'Routing');
App::uses('CakeRequest', 'Network');
App::uses('CakeResponse', 'Network');

$Dispatcher = new Dispatcher();
$Dispatcher->dispatch(new CakeRequest(), new CakeResponse());
