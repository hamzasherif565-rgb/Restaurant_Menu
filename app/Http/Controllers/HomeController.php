<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $meals = Meal::with('category')->get();
        return view('home', compact('meals'));
    }
}
