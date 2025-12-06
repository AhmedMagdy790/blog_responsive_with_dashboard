<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about() {
        return view('page-generl.about',[
            'title' => 'About'
        ]);
    }

    public function contact() {
        return view('page-generl.contact',[
            'title' => 'About'
        ]);
    }

    public function privacy() {
        return view('page-generl.privacy',[
            'title' => 'About'
        ]);
    }
}
