<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OnasController extends Controller
{
    /**
     * Show the "About us" page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function onas()
    {
        return view('onas');
    }
}
