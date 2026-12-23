<?php

namespace App\Http\Controllers;

use App\Classes\Request\Guzzle;
use Illuminate\Http\Request;
use App\Helpers\Helper;

class HelperController extends Controller
{
    function encrypt(Request $request) {
        $res = Helper::encrypt_url($request->data);
        return $res;
    }

    function decrypt(Request $request) {
        $res =  Helper::decrypt_url($request->data);
        return $res;
    }
}
