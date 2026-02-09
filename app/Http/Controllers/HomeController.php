<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class HomeController extends Controller
{
    /**
     * Show the application home page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $featured = Listing::where('status', 'approved')
            ->with('images')
            ->latest()
            ->limit(8)
            ->get();
            
        return view('home', compact('featured'));
    }
}
