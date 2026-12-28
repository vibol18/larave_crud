<?php

namespace App\Http\Controllers;

class HelloController extends Controller
{
    public function index(): string
    {
        return 'Hello World <br>My name is vibol';
    }
}
