<?php
/**
 * CakePHP 2 routes.
 */

Router::connect('/', array('controller' => 'statistics', 'action' => 'utm_list'));
Router::connect('/statistics/utm/list', array('controller' => 'statistics', 'action' => 'utm_list'));

Router::parseExtensions();
require CAKE . 'Config' . DS . 'routes.php';
