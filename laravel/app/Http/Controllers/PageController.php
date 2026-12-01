<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function nosotros(): View
    {
        return view('storefront.nosotros');
    }

    public function contacto(): View
    {
        return view('storefront.contacto');
    }

    public function reclamaciones(): View
    {
        return view('storefront.reclamaciones');
    }
}
