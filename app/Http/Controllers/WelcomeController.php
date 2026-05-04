<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke($name = null)
    {
        return  $name ? "Welcome, $name!" : "Welcome to the single action controller!";
    }
}
