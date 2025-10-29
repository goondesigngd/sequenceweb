<?php

include dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR . 'vendor/autoload.php';

App\Tools\Main::initialize(dirname(dirname(__FILE__)) . DIRECTORY_SEPARATOR);

echo (new Schedulers())->executarFuncaoUsuario($_SERVER['argv'][1]);
