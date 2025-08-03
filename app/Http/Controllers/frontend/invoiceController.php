<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class invoiceController extends Controller
{
    public function invoice()
    {

        return view('frontend.invoice.invoice'); // Ensure this view exists
    }
}
