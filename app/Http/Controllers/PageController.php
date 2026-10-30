<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Manual;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $footerName = 'Hannes';
        $age = 18;
        $course = 'Software Development';

        $brands = Brand::all()->sortBy('name');

        // Haal de 10 meest bekeken handleidingen op
        $topManuals = Manual::with('brand')
            ->orderByDesc('view_count')
            ->limit(10)
            ->get();

        return view('pages.homepage', compact('footerName', 'age', 'course', 'brands', 'topManuals',));
    }
}
