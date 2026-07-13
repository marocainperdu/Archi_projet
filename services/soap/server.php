<?php

require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/TokenGuard.php';
require __DIR__ . '/UserServiceHandler.php';

use App\Soap\UserServiceHandler;

$server = new SoapServer(__DIR__ . '/UserService.wsdl', ['cache_wsdl' => WSDL_CACHE_NONE]);
$server->setObject(new UserServiceHandler());
$server->handle();
