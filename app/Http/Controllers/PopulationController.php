<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class PopulationController extends Controller
{
    public function index(): View
    {
        $content = SiteSetting::allContent();

        return view('population-detail', [
            'population' => $content['population'],
            'footer' => $content['footer'],
        ]);
    }
}
