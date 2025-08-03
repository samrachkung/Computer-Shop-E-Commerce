<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class checkoutController extends Controller
{
    public function checkout()
    {
        return view('frontend.checkout.checkout');
    }
}
