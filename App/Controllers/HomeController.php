<?php

namespace App\Controllers;


use App\Interfaces\Controller;

class HomeController implements Controller {
    public function index ()
    {
        echo "Hello from HomeController";
        require __DIR__ . '/../Views/home.view.php';
    }
}