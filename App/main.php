<?php

use \App\Classes\Router;


$router = new Router();


$router -> get('/', 'HomeController');
$router -> get('/about', 'AboutController');
$router -> get('/login', 'LoginController');

$router -> post('/login', 'LoginController');
$router -> post('/Signin', 'SigninController');



$router -> dispatch();