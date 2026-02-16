<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function addLog(){
        LogActivities::addToLog("Testing...");
        

    }

     public function LogList(){
        
    }
}

