<?php
define("NOACCESS", TRUE);
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, DELETE, PUT, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: token, Content-Type');
header('Access-Control-Max-Age: 1728000');
define("HOST", $_SERVER['HTTP_HOST']);
switch (HOST) {
	default:
		require_once __DIR__.'/gate/app.php'; 
		break;
}