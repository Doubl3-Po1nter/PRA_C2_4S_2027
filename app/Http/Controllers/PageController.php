<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $name = 'Hannes';
        $age = 18;
        $course = 'Software Development';

        $brands = Brand::all()->sortBy('name');

        return view('pages.homepage', compact('name', 'age', 'course', 'brands'));
    }
}
