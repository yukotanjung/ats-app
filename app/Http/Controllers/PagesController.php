<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    // Quicksearch Result
    public function quickSearch() {
        return view('layout.partials.extras._quick_search_result');
    }

    public function checkFileExists(Request $request){
        $headers    = get_headers($request->url);
        $status     = false;

        if($headers[0] == "HTTP/1.1 200 OK"){
            $status = true;
        }

        return $status;
    }
}
