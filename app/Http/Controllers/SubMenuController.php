<?php

namespace App\Http\Controllers;

use App\Models\SubMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubMenuController extends Controller
{
    

    public function getSubMenuFile(SubMenu $submenu)
    {
        return Storage::response("public/submenu/".$submenu->file);
    }

    public function getSubMenuImage(SubMenu $submenu)
    {
        return Storage::response("public/submenu/".$submenu->image);
    }

}
