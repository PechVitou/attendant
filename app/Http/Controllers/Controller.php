<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
    {
        // You can pass data to the view if needed
        return view('dashboardStudent.index');
    }
}