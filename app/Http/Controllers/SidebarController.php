<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SidebarController extends Controller
{
    public function toggle()
    {

        session(['sidebar_open' => !session('sidebar_open', true)]);

        return back();
    }

}
