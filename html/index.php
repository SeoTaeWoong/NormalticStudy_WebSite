<?php

require_once ('./core/JsonWebTokens.php');
require_once('./app/routingTable/Routing.php');
require_once('./app/controllers/MainController.php');
require_once('./app/controllers/UserInfoController.php');
require_once('./app/controllers/BoardController.php');

header("Pragma: no-cache");
header("Cache-Control: no-cache, must-revalidate");

$page = $_REQUEST['page'];

if(session_id() == ''){
    session_start();
}

$router = new Routing();
$ret = $router->resolve($page);
$obj = $ret['controller'];
$func = $ret['action'];

$controller = new $obj();
$controller->$func();

?>
