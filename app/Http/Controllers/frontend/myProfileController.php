<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class myProfileController extends Controller
{
   public function myProfile(){
       return view('frontend.userprofile.profile');
   }
}
