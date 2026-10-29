<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Manual;

class ManualController extends Controller
{
    public function show($brand_id, $brand_slug, $manual_id )
    {
        $manual = Manual::where('brand_id', $brand_id)
            ->findOrFail($manual_id);

        // Verhoog de teller met 1
        $manual->increment('view_count');

        // Open de handleiding
        return redirect()->away($manual->url);
    }
}
