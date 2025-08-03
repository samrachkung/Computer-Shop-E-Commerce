<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class myOrderController extends Controller
{
   public function myOrder(){
       return view('frontend.myorder.myorder');
   }
}
