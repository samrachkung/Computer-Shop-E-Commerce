<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class whishlistController extends Controller
{
    public function whishlist()
    {
        return view('frontend.whishlist.whishlist');
    }
}
