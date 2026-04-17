<?php
/**
 * CakePHP 2 core configuration.
 */

Configure::write('debug', 1);

Configure::write('Security.salt', 'f82e80c9d3ef1935d4fcb932f3f4416675c0d711f5d90f7a62a6b9418cd6d9ab');
Configure::write('Security.cipherSeed', '894521634789523654');

Configure::write('App.encoding', 'UTF-8');
Configure::write('App.baseUrl', false);
Configure::write('Routing.prefixes', array());

Configure::write('Error', array(
    'handler' => 'ErrorHandler::handleError',
    'level' => E_ALL & ~E_DEPRECATED,
    'trace' => true,
));

Configure::write('Exception', array(
    'handler' => 'ErrorHandler::handleException',
    'renderer' => 'ExceptionRenderer',
    'log' => true,
));

date_default_timezone_set('UTC');
