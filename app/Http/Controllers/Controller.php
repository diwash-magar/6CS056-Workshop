<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}

public function index()
{
    $data = ['framework' => 'Laravel', 'language' => 'PHP', 'database' => 'MySQL'];
    dd($data);
}