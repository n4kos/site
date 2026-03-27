<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeoController extends Controller
{
    /**
     * Show the "About us" page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function geo()
    {
        return view('geo');
    }
}
