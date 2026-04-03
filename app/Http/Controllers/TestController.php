<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TestController extends Controller
{
    public function create()
    {
        return Inertia::render('Test/Create');
    }
}
