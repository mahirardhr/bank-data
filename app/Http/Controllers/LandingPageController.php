<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    
    public function index()
    {
        $menus = Menu::isActiveMenu()->get();
        $data = compact('menus');
        return view('landing-page.index', $data);
    }

}
