<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'covers' => [
                'cups' => 'coffee.jpg',
                'vases' => 'moon.jpg',
                'plates' => 'linen.jpg',
            ],
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
