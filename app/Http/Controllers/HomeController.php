<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\NewsItem;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'content' => SiteSetting::allContent(),
            'agendas' => Agenda::query()->latest()->get(),
            'newsItems' => NewsItem::query()->latest()->get(),
        ]);
    }
}
