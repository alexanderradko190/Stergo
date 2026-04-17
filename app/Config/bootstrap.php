<?php
/**
 * CakePHP 2 bootstrap.
 */

CakePlugin::loadAll();

Cache::config('_cake_core_', array(
    'engine' => 'File',
    'prefix' => 'myapp_cake_core_',
    'path' => CACHE . 'persistent' . DS,
    'serialize' => true,
    'duration' => '+10 seconds',
));

Cache::config('_cake_model_', array(
    'engine' => 'File',
    'prefix' => 'myapp_cake_model_',
    'path' => CACHE . 'models' . DS,
    'serialize' => true,
    'duration' => '+10 seconds',
));
